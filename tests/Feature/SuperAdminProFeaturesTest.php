<?php

namespace Tests\Feature;

use App\Models\AdminAuditLog;
use App\Models\Announcement;
use App\Models\Plan;
use App\Models\SaasInvoice;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminProFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected Plan $trialPlan;
    protected Plan $basicPlan;
    protected Plan $proPlan;
    protected Tenant $tenant;
    protected User $owner;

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

        $this->basicPlan = Plan::create([
            'name' => 'Basic UMKM',
            'slug' => 'basic',
            'price' => 49000,
            'interval' => 'monthly',
            'max_outlets' => 1,
            'max_users' => 3,
            'max_transactions_monthly' => 500,
            'features' => ['500 Trx'],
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
            'features' => ['Unlimited Trx'],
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

        $this->tenant = Tenant::create([
            'name' => 'Laundry Sejahtera',
            'slug' => 'laundry-sejahtera',
            'email' => 'owner@sejahtera.test',
            'phone' => '081234567890',
            'status' => 'active',
        ]);

        $this->tenant->subscriptions()->create([
            'plan_id' => $this->basicPlan->id,
            'status' => 'active',
            'starts_at' => Carbon::now()->subDays(25),
            'expires_at' => Carbon::now()->addDays(5),
        ]);

        $this->owner = User::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Owner Sejahtera',
            'email' => 'owner@sejahtera.test',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
    }

    public function test_dashboard_renders_analytics_kpis_charts_and_expiring_queue(): void
    {
        SaasInvoice::create([
            'invoice_no' => 'INV-TEST-001',
            'tenant_id' => $this->tenant->id,
            'plan_id' => $this->basicPlan->id,
            'amount' => 49000,
            'payment_status' => 'paid',
            'paid_at' => Carbon::now(),
        ]);

        $response = $this->actingAs($this->superAdmin)->get(route('superadmin.dashboard'));

        $response->assertStatus(200)
            ->assertSee('ARR:')
            ->assertSee('Rp 588.000') // MRR 49.000 * 12
            ->assertSee('saasRevenueChart', false)
            ->assertSee('planDistributionChart', false)
            ->assertSee('Antrean Jatuh Tempo')
            ->assertSee('Laundry Sejahtera')
            ->assertSee('https://wa.me/6281234567890', false);
    }

    public function test_superadmin_can_create_tenant_manually_and_update_crm_notes(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(route('superadmin.tenants.store'), [
            'laundry_name' => 'Berkah Express',
            'owner_name' => 'Budi Santoso',
            'email' => 'budi@berkah.test',
            'phone' => '085200011122',
            'password' => 'secret123',
            'address' => 'Jl. Merdeka 10',
            'plan_id' => $this->proPlan->id,
            'days' => 30,
            'mark_email_verified' => 1,
            'record_invoice' => 1,
            'invoice_amount' => 90000,
            'payment_method' => 'manual_transfer',
            'payment_notes' => 'Transfer BCA',
            'admin_notes' => 'Lead dari Instagram',
        ]);

        $createdTenant = Tenant::where('email', 'budi@berkah.test')->firstOrFail();
        $response->assertRedirect(route('superadmin.tenants.show', $createdTenant->id));

        $this->assertEquals('active', $createdTenant->status);
        $this->assertEquals('Lead dari Instagram', $createdTenant->admin_notes);
        $this->assertDatabaseHas('users', ['tenant_id' => $createdTenant->id, 'email' => 'budi@berkah.test']);
        $this->assertNotNull(User::where('email', 'budi@berkah.test')->first()->email_verified_at);
        $this->assertEquals(4, $createdTenant->services()->withoutGlobalScope('tenant')->count());
        $this->assertDatabaseHas('saas_invoices', [
            'tenant_id' => $createdTenant->id,
            'amount' => 90000,
            'payment_status' => 'paid',
        ]);
        $this->assertDatabaseHas('admin_audit_logs', [
            'action' => 'tenant.created',
            'tenant_id' => $createdTenant->id,
        ]);

        $updateResponse = $this->actingAs($this->superAdmin)->put(route('superadmin.tenants.update', $createdTenant->id), [
            'name' => 'Berkah Express Pusat',
            'email' => 'budi@berkah.test',
            'phone' => '085200011199',
            'address' => 'Jl. Merdeka 12',
            'admin_notes' => 'Sudah upgrade ke Pro',
        ]);
        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('tenants', [
            'id' => $createdTenant->id,
            'name' => 'Berkah Express Pusat',
            'admin_notes' => 'Sudah upgrade ke Pro',
        ]);
    }

    public function test_tenant_360_manual_email_verification_and_accurate_unsuspend(): void
    {
        $unverified = User::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Kasir Baru',
            'email' => 'kasir@sejahtera.test',
            'email_verified_at' => null,
            'password' => bcrypt('password'),
            'role' => 'kasir',
        ]);

        $detail = $this->actingAs($this->superAdmin)->get(route('superadmin.tenants.show', $this->tenant->id));
        $detail->assertStatus(200)
            ->assertSee('Pemakaian Kuota Paket')
            ->assertSee('kasir@sejahtera.test');

        $verify = $this->actingAs($this->superAdmin)->post(route('superadmin.tenants.users.verify', [$this->tenant->id, $unverified->id]));
        $verify->assertRedirect();
        $this->assertNotNull($unverified->fresh()->email_verified_at);
        $this->assertDatabaseHas('admin_audit_logs', ['action' => 'tenant.owner_verified']);

        // Suspend lalu unsuspend tenant yang expired harus kembali expired (bukan active)
        $expiredTenant = Tenant::create([
            'name' => 'Laundry Lama',
            'slug' => 'laundry-lama',
            'status' => 'expired',
        ]);
        $this->actingAs($this->superAdmin)->post(route('superadmin.toggle-suspend', $expiredTenant->id));
        $this->assertEquals('suspended', $expiredTenant->fresh()->status);

        $this->actingAs($this->superAdmin)->post(route('superadmin.toggle-suspend', $expiredTenant->id));
        $this->assertEquals('expired', $expiredTenant->fresh()->status);

        // Tenant yang masih punya langganan active kembali active
        $this->actingAs($this->superAdmin)->post(route('superadmin.toggle-suspend', $this->tenant->id));
        $this->assertEquals('suspended', $this->tenant->fresh()->status);
        $this->actingAs($this->superAdmin)->post(route('superadmin.toggle-suspend', $this->tenant->id));
        $this->assertEquals('active', $this->tenant->fresh()->status);
    }

    public function test_extend_subscription_with_and_without_manual_invoice(): void
    {
        // Tanpa centang record_invoice -> tidak membuat invoice baru
        $this->actingAs($this->superAdmin)->post(route('superadmin.extend', $this->tenant->id), [
            'plan_id' => $this->proPlan->id,
            'days' => 15,
        ])->assertRedirect();

        $this->assertEquals(0, SaasInvoice::where('tenant_id', $this->tenant->id)->count());

        // Dengan centang record_invoice + nominal custom
        $this->actingAs($this->superAdmin)->post(route('superadmin.extend', $this->tenant->id), [
            'plan_id' => $this->proPlan->id,
            'days' => 30,
            'record_invoice' => 1,
            'invoice_amount' => 85000,
            'payment_method' => 'manual_transfer',
            'payment_notes' => 'Diskon promo BCA',
        ])->assertRedirect();

        $this->assertDatabaseHas('saas_invoices', [
            'tenant_id' => $this->tenant->id,
            'plan_id' => $this->proPlan->id,
            'amount' => 85000,
            'payment_status' => 'paid',
            'payment_method' => 'manual_transfer',
            'notes' => 'Diskon promo BCA',
        ]);
        $this->assertDatabaseHas('admin_audit_logs', ['action' => 'tenant.extended']);
    }

    public function test_plans_crud_and_trial_protection(): void
    {
        $this->actingAs($this->superAdmin)->get(route('superadmin.plans.index'))
            ->assertStatus(200)
            ->assertSee('Basic UMKM');

        $this->actingAs($this->superAdmin)->post(route('superadmin.plans.store'), [
            'name' => 'Paket Hemat',
            'slug' => 'hemat',
            'price' => 29000,
            'interval' => 'monthly',
            'max_outlets' => 1,
            'max_users' => 2,
            'max_transactions_monthly' => 250,
            'features_text' => "Fitur A\nFitur B\n\nFitur C",
            'is_active' => 1,
        ])->assertRedirect(route('superadmin.plans.index'));

        $hemat = Plan::where('slug', 'hemat')->firstOrFail();
        $this->assertEquals(['Fitur A', 'Fitur B', 'Fitur C'], $hemat->features);

        $this->actingAs($this->superAdmin)->put(route('superadmin.plans.update', $hemat->id), [
            'name' => 'Paket Hemat Plus',
            'slug' => 'hemat',
            'price' => 35000,
            'interval' => 'monthly',
            'max_outlets' => 1,
            'max_users' => 3,
            'max_transactions_monthly' => 300,
            'features_text' => "Fitur Baru",
            'is_active' => 1,
        ])->assertRedirect(route('superadmin.plans.index'));

        $this->assertEquals(35000, (int) $hemat->fresh()->price);

        // Nonaktifkan paket biasa berhasil
        $this->actingAs($this->superAdmin)->post(route('superadmin.plans.toggle-active', $hemat->id));
        $this->assertFalse($hemat->fresh()->is_active);

        // Paket trial tidak boleh dinonaktifkan
        $this->actingAs($this->superAdmin)->post(route('superadmin.plans.toggle-active', $this->trialPlan->id));
        $this->assertTrue($this->trialPlan->fresh()->is_active);
    }

    public function test_invoices_pro_filter_csv_export_mark_paid_idempotent_and_mark_failed(): void
    {
        $pending = SaasInvoice::create([
            'invoice_no' => 'INV-PEND-01',
            'tenant_id' => $this->tenant->id,
            'plan_id' => $this->proPlan->id,
            'amount' => 99000,
            'payment_status' => 'pending',
        ]);

        $pendingFail = SaasInvoice::create([
            'invoice_no' => 'INV-FAIL-01',
            'tenant_id' => $this->tenant->id,
            'plan_id' => $this->basicPlan->id,
            'amount' => 49000,
            'payment_status' => 'pending',
        ]);

        // Filter hanya pending
        $list = $this->actingAs($this->superAdmin)->get(route('superadmin.invoices', ['search' => 'INV-PEND-01']));
        $list->assertStatus(200)
            ->assertSee('INV-PEND-01')
            ->assertDontSee('INV-FAIL-01');

        // Export CSV
        $csv = $this->actingAs($this->superAdmin)->get(route('superadmin.invoices.export'));
        $csv->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('Content-Type'));
        $this->assertStringContainsString('INV-PEND-01', $csv->streamedContent());

        // Export CSV Tenants
        $tenantsCsv = $this->actingAs($this->superAdmin)->get(route('superadmin.tenants.export'));
        $tenantsCsv->assertStatus(200);
        $this->assertStringContainsString('Laundry Sejahtera', $tenantsCsv->streamedContent());

        // Mark paid + cek idempotency
        $this->actingAs($this->superAdmin)->post(route('superadmin.invoices.mark-paid', $pending->id), [
            'payment_method' => 'manual_transfer',
            'days' => 30,
            'notes' => 'Transfer verified',
        ])->assertRedirect();

        $this->assertEquals('paid', $pending->fresh()->payment_status);
        $expiresAfterFirst = $this->tenant->fresh()->activeSubscription->expires_at->toDateTimeString();

        // Panggilan kedua harus idempotent (tidak menambah hari lagi)
        $this->actingAs($this->superAdmin)->post(route('superadmin.invoices.mark-paid', $pending->id))
            ->assertRedirect()
            ->assertSessionHas('info');
        $this->assertEquals($expiresAfterFirst, $this->tenant->fresh()->activeSubscription->expires_at->toDateTimeString());

        // Mark failed
        $this->actingAs($this->superAdmin)->post(route('superadmin.invoices.mark-failed', $pendingFail->id), [
            'notes' => 'Kadaluarsa transfer',
        ])->assertRedirect();
        $this->assertEquals('failed', $pendingFail->fresh()->payment_status);
    }

    public function test_announcements_target_tenant_and_persist_dismissal(): void
    {
        $otherUser = User::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Kasir Kedua',
            'email' => 'kasir2@sejahtera.test',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'kasir',
        ]);

        // Broadcast untuk active tenant
        $this->actingAs($this->superAdmin)->post(route('superadmin.announcements.store'), [
            'title' => 'Info Maintenance',
            'message' => 'Sistem akan backup pukul 02.00 WIB.',
            'type' => 'warning',
            'target_audience' => 'active',
            'is_active' => 1,
            'is_dismissible' => 1,
        ])->assertRedirect();

        // Broadcast khusus trial (tidak boleh tampil di tenant active)
        $this->actingAs($this->superAdmin)->post(route('superadmin.announcements.store'), [
            'title' => 'Promo Trial Only',
            'message' => 'Diskon khusus trial.',
            'type' => 'info',
            'target_audience' => 'trial',
            'is_active' => 1,
            'is_dismissible' => 1,
        ])->assertRedirect();

        $activeAnn = Announcement::where('title', 'Info Maintenance')->firstOrFail();

        $this->flushSession();

        $this->actingAs($this->owner)->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Info Maintenance')
            ->assertDontSee('Promo Trial Only');

        // Dismiss oleh owner
        $this->actingAs($this->owner)->post(route('announcements.dismiss', $activeAnn->id))->assertRedirect();

        $this->actingAs($this->owner)->get(route('dashboard'))
            ->assertStatus(200)
            ->assertDontSee('Info Maintenance');

        // User lain tetap melihat pengumuman tersebut
        $this->actingAs($otherUser)->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Info Maintenance');
    }

    public function test_audit_log_viewer_and_authorization_for_non_superadmin(): void
    {
        $this->actingAs($this->superAdmin)->post(route('superadmin.toggle-suspend', $this->tenant->id));
        $this->assertTrue(AdminAuditLog::where('action', 'tenant.suspended')->exists());

        $this->actingAs($this->superAdmin)->get(route('superadmin.audit-logs.index'))
            ->assertStatus(200)
            ->assertSee('tenant.suspended');

        // Owner biasa harus ditolak 403 di seluruh modul baru
        $this->actingAs($this->owner)->get(route('superadmin.tenants.show', $this->tenant->id))->assertStatus(403);
        $this->actingAs($this->owner)->get(route('superadmin.tenants.export'))->assertStatus(403);
        $this->actingAs($this->owner)->get(route('superadmin.plans.index'))->assertStatus(403);
        $this->actingAs($this->owner)->get(route('superadmin.invoices.export'))->assertStatus(403);
        $this->actingAs($this->owner)->get(route('superadmin.announcements.index'))->assertStatus(403);
        $this->actingAs($this->owner)->get(route('superadmin.audit-logs.index'))->assertStatus(403);
    }
}
