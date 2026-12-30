<?php

namespace Tests\Feature;

use App\Mail\LeadOfferMail;
use App\Models\Lead;
use App\Models\LeadOutreachLog;
use App\Models\Plan;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SuperAdminLeadCrmTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $tenantOwner;
    protected Plan $trialPlan;
    protected Plan $proPlan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->trialPlan = Plan::create([
            'name' => 'Starter Trial',
            'slug' => 'trial',
            'price' => 0,
            'interval' => 'monthly',
            'max_outlets' => 1,
            'max_users' => 2,
            'max_transactions_monthly' => 100,
            'features' => ['Trial 14 Hari'],
            'is_active' => true,
        ]);

        $this->proPlan = Plan::create([
            'name' => 'Pro Business',
            'slug' => 'pro',
            'price' => 99000,
            'interval' => 'monthly',
            'max_outlets' => 2,
            'max_users' => 5,
            'max_transactions_monthly' => 0,
            'features' => ['Unlimited Transaksi'],
            'is_active' => true,
        ]);

        $this->superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'sa@kucira.test',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'superadmin',
            'tenant_id' => null,
        ]);

        $existingTenant = Tenant::create([
            'name' => 'Tenant Lama',
            'slug' => 'tenant-lama',
            'status' => 'active',
        ]);

        $this->tenantOwner = User::create([
            'tenant_id' => $existingTenant->id,
            'name' => 'Owner Biasa',
            'email' => 'owner@lama.test',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
    }

    public function test_superadmin_can_crud_leads_filter_and_export_csv(): void
    {
        $storeResponse = $this->actingAs($this->superAdmin)->post(route('superadmin.leads.store'), [
            'laundry_name' => 'Laundry Wangi Nusantara',
            'contact_name' => 'Bu Rina',
            'email' => 'rina@wanginusantara.test',
            'phone' => '081234567899',
            'city' => 'Medan',
            'source' => 'instagram',
            'status' => 'new',
            'recommended_plan_id' => $this->proPlan->id,
            'next_follow_up_at' => Carbon::today()->toDateString(),
            'notes' => 'Tertarik fitur cetak 58mm.',
        ]);

        $lead = Lead::where('laundry_name', 'Laundry Wangi Nusantara')->firstOrFail();
        $storeResponse->assertRedirect(route('superadmin.leads.show', $lead->id));
        $this->assertDatabaseHas('admin_audit_logs', ['action' => 'lead.created']);

        // List & filter follow_up_due
        $this->actingAs($this->superAdmin)->get(route('superadmin.leads.index', ['follow_up_due' => 1]))
            ->assertStatus(200)
            ->assertSee('Laundry Wangi Nusantara')
            ->assertSee('Bu Rina');

        // Export CSV
        $csv = $this->actingAs($this->superAdmin)->get(route('superadmin.leads.export'));
        $csv->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('Content-Type'));
        $this->assertStringContainsString('Laundry Wangi Nusantara', $csv->streamedContent());

        // Update
        $this->actingAs($this->superAdmin)->put(route('superadmin.leads.update', $lead->id), [
            'laundry_name' => 'Laundry Wangi Pusat',
            'contact_name' => 'Bu Rina',
            'email' => 'rina@wanginusantara.test',
            'phone' => '081234567899',
            'city' => 'Medan',
            'source' => 'instagram',
            'status' => 'interested',
            'recommended_plan_id' => $this->proPlan->id,
            'notes' => 'Minta demo besok.',
        ])->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'id' => $lead->id,
            'laundry_name' => 'Laundry Wangi Pusat',
            'status' => 'interested',
        ]);

        // Delete
        $this->actingAs($this->superAdmin)->delete(route('superadmin.leads.destroy', $lead->id))
            ->assertRedirect(route('superadmin.leads.index'));
        $this->assertDatabaseMissing('leads', ['id' => $lead->id]);
    }

    public function test_superadmin_can_send_offer_email_and_logs_outreach(): void
    {
        Mail::fake();

        $lead = Lead::create([
            'laundry_name' => 'Laundry Bersih Jaya',
            'contact_name' => 'Pak Hendra',
            'email' => 'hendra@bersihjaya.test',
            'phone' => '085211122233',
            'source' => 'google_maps',
            'status' => 'new',
            'recommended_plan_id' => $this->proPlan->id,
        ]);

        $response = $this->actingAs($this->superAdmin)->post(route('superadmin.leads.send-email', $lead->id), [
            'subject' => 'Penawaran Kucira Spesial',
            'message' => 'Halo Pak Hendra, silakan coba Kucira gratis 14 hari.',
            'plan_id' => $this->proPlan->id,
            'include_trial_cta' => 1,
        ]);

        $response->assertRedirect()->assertSessionHas('success');

        Mail::assertSent(LeadOfferMail::class, function (LeadOfferMail $mail) {
            return $mail->hasTo('hendra@bersihjaya.test')
                && $mail->offerSubject === 'Penawaran Kucira Spesial'
                && $mail->plan?->slug === 'pro';
        });

        // Render template to ensure no errors and contains branding
        $rendered = (new LeadOfferMail($lead, 'Penawaran Kucira Spesial', 'Halo Pak Hendra', $this->proPlan, true))->render();
        $this->assertStringContainsString('Pro Business', $rendered);
        $this->assertStringContainsString('Coba Gratis 14 Hari Sekarang', $rendered);
        $this->assertStringNotContainsString('—', $rendered);

        $this->assertEquals('contacted', $lead->fresh()->status);
        $this->assertNotNull($lead->fresh()->last_contacted_at);
        $this->assertDatabaseHas('lead_outreach_logs', [
            'lead_id' => $lead->id,
            'channel' => 'email',
            'status' => 'sent',
            'recipient' => 'hendra@bersihjaya.test',
        ]);
        $this->assertDatabaseHas('admin_audit_logs', ['action' => 'lead.email_sent']);

        // Lead tanpa email ditolak secara halus
        $noEmailLead = Lead::create([
            'laundry_name' => 'Tanpa Email',
            'contact_name' => 'Adi',
            'source' => 'manual',
            'status' => 'new',
        ]);
        $this->actingAs($this->superAdmin)->post(route('superadmin.leads.send-email', $noEmailLead->id), [
            'subject' => 'Tes',
            'message' => 'Halo',
        ])->assertRedirect()->assertSessionHas('error');
    }

    public function test_superadmin_can_send_whatsapp_offer_without_api_and_logs_outreach(): void
    {
        $lead = Lead::create([
            'laundry_name' => 'Kilat Laundry',
            'contact_name' => 'Mbak Sari',
            'phone' => '0813-9988-7766',
            'source' => 'whatsapp',
            'status' => 'new',
            'recommended_plan_id' => $this->proPlan->id,
        ]);

        // JSON mode (used by JS fetch to open new tab)
        $jsonResp = $this->actingAs($this->superAdmin)->postJson(route('superadmin.leads.send-whatsapp', $lead->id), [
            'message' => 'Halo Mbak Sari, coba Kucira gratis!',
            'plan_id' => $this->proPlan->id,
        ]);

        $jsonResp->assertStatus(200)
            ->assertJson([
                'success' => true,
                'lead_status' => 'contacted',
            ]);

        $waUrl = $jsonResp->json('wa_url');
        $this->assertStringStartsWith('https://wa.me/6281399887766?text=', $waUrl);
        $this->assertStringContainsString(rawurlencode('Halo Mbak Sari, coba Kucira gratis!'), $waUrl);

        $this->assertDatabaseHas('lead_outreach_logs', [
            'lead_id' => $lead->id,
            'channel' => 'whatsapp',
            'status' => 'opened_wa',
            'recipient' => '6281399887766',
        ]);
        $this->assertDatabaseHas('admin_audit_logs', ['action' => 'lead.whatsapp_opened']);

        // Standard POST fallback sets wa_open_url in session
        $this->actingAs($this->superAdmin)->post(route('superadmin.leads.send-whatsapp', $lead->id), [
            'message' => 'Follow-up Mbak Sari',
        ])->assertRedirect()->assertSessionHas('wa_open_url');

        // Lead tanpa nomor HP mengembalikan 422 JSON
        $noPhoneLead = Lead::create([
            'laundry_name' => 'Tanpa HP',
            'contact_name' => 'Bima',
            'source' => 'manual',
            'status' => 'new',
        ]);
        $this->actingAs($this->superAdmin)->postJson(route('superadmin.leads.send-whatsapp', $noPhoneLead->id), [
            'message' => 'Halo',
        ])->assertStatus(422);
    }

    public function test_lead_can_be_converted_to_tenant_and_links_record(): void
    {
        $lead = Lead::create([
            'laundry_name' => 'Mutiara Laundry',
            'contact_name' => 'Dina',
            'email' => 'dina@mutiara.test',
            'phone' => '081200099988',
            'city' => 'Bandung',
            'source' => 'referral',
            'status' => 'negotiation',
            'recommended_plan_id' => $this->proPlan->id,
            'notes' => 'Siap aktif bulan ini',
        ]);

        $response = $this->actingAs($this->superAdmin)->post(route('superadmin.leads.convert', $lead->id), [
            'email' => 'dina@mutiara.test',
            'phone' => '081200099988',
            'password' => 'secret123',
            'plan_id' => $this->proPlan->id,
            'days' => 30,
            'mark_email_verified' => 1,
            'record_invoice' => 1,
            'invoice_amount' => 99000,
            'payment_method' => 'manual_transfer',
        ]);

        $tenant = Tenant::where('email', 'dina@mutiara.test')->firstOrFail();
        $response->assertRedirect(route('superadmin.tenants.show', $tenant->id));

        $lead->refresh();
        $this->assertEquals('converted', $lead->status);
        $this->assertEquals($tenant->id, $lead->converted_tenant_id);
        $this->assertDatabaseHas('saas_invoices', [
            'tenant_id' => $tenant->id,
            'amount' => 99000,
            'payment_status' => 'paid',
        ]);
        $this->assertDatabaseHas('admin_audit_logs', ['action' => 'lead.converted', 'tenant_id' => $tenant->id]);

        // Konversi ulang tidak membuat tenant duplikat
        $this->actingAs($this->superAdmin)->post(route('superadmin.leads.convert', $lead->id), [
            'email' => 'baru@mutiara.test',
            'phone' => '081200099988',
            'password' => 'secret123',
            'days' => 30,
        ])->assertRedirect(route('superadmin.tenants.show', $tenant->id))->assertSessionHas('info');
    }

    public function test_non_superadmin_is_forbidden_from_lead_routes(): void
    {
        $lead = Lead::create([
            'laundry_name' => 'Rahasia',
            'contact_name' => 'Anon',
            'source' => 'manual',
            'status' => 'new',
        ]);

        $this->actingAs($this->tenantOwner)->get(route('superadmin.leads.index'))->assertStatus(403);
        $this->actingAs($this->tenantOwner)->get(route('superadmin.leads.export'))->assertStatus(403);
        $this->actingAs($this->tenantOwner)->get(route('superadmin.leads.show', $lead->id))->assertStatus(403);
        $this->actingAs($this->tenantOwner)->post(route('superadmin.leads.send-email', $lead->id))->assertStatus(403);
        $this->actingAs($this->tenantOwner)->post(route('superadmin.leads.send-whatsapp', $lead->id))->assertStatus(403);
        $this->actingAs($this->tenantOwner)->post(route('superadmin.leads.convert', $lead->id))->assertStatus(403);
    }
}
