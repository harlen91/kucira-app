<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Plan;
use App\Models\SaasInvoice;
use App\Models\Service;
use App\Models\Shift;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\Transaction;
use App\Models\User;
use App\Tenant\TenantContext;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionReadinessTest extends TestCase
{
    use RefreshDatabase;

    protected Plan $basicPlan;
    protected Plan $proPlan;
    protected Tenant $tenantA;
    protected Tenant $tenantB;
    protected User $ownerA;
    protected User $kasirA;
    protected User $ownerB;
    protected User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.midtrans.server_key' => 'test-midtrans-server-key',
            'services.midtrans.client_key' => 'test-midtrans-client-key',
            'services.midtrans.is_production' => false,
        ]);

        $this->basicPlan = Plan::create([
            'name' => 'Basic UMKM',
            'slug' => 'basic',
            'price' => 49000,
            'max_transactions_monthly' => 500,
            'max_users' => 3,
        ]);

        $this->proPlan = Plan::create([
            'name' => 'Pro Business',
            'slug' => 'pro',
            'price' => 99000,
            'max_transactions_monthly' => 0,
            'max_users' => 5,
        ]);

        $this->tenantA = Tenant::create([
            'name' => 'Laundry Alpha',
            'slug' => 'laundry-alpha',
            'status' => 'active',
        ]);
        $this->tenantA->subscriptions()->create([
            'plan_id' => $this->basicPlan->id,
            'status' => 'active',
            'starts_at' => Carbon::now(),
            'expires_at' => Carbon::now()->addDays(10),
        ]);
        $this->ownerA = User::create([
            'tenant_id' => $this->tenantA->id,
            'name' => 'Owner Alpha',
            'email' => 'owner.a@example.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
        $this->kasirA = User::create([
            'tenant_id' => $this->tenantA->id,
            'name' => 'Kasir Alpha',
            'email' => 'kasir.a@example.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'kasir',
        ]);

        $this->tenantB = Tenant::create([
            'name' => 'Laundry Beta',
            'slug' => 'laundry-beta',
            'status' => 'active',
        ]);
        $this->tenantB->subscriptions()->create([
            'plan_id' => $this->basicPlan->id,
            'status' => 'active',
            'starts_at' => Carbon::now(),
            'expires_at' => Carbon::now()->addDays(10),
        ]);
        $this->ownerB = User::create([
            'tenant_id' => $this->tenantB->id,
            'name' => 'Owner Beta',
            'email' => 'owner.b@example.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'superadmin',
            'tenant_id' => null,
        ]);
    }

    public function test_midtrans_webhook_rejects_invalid_signature(): void
    {
        $invoice = SaasInvoice::create([
            'invoice_no' => 'INV-SEC-001',
            'tenant_id' => $this->tenantA->id,
            'plan_id' => $this->proPlan->id,
            'amount' => 99000,
            'payment_status' => 'pending',
        ]);

        $response = $this->postJson(route('subscription.webhook'), [
            'order_id' => $invoice->invoice_no,
            'status_code' => '200',
            'gross_amount' => '99000.00',
            'transaction_status' => 'settlement',
            'signature_key' => 'forged-signature',
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseHas('saas_invoices', [
            'id' => $invoice->id,
            'payment_status' => 'pending',
        ]);
    }

    public function test_midtrans_webhook_activates_subscription_and_is_idempotent(): void
    {
        $invoice = SaasInvoice::create([
            'invoice_no' => 'INV-SEC-002',
            'tenant_id' => $this->tenantA->id,
            'plan_id' => $this->proPlan->id,
            'amount' => 99000,
            'payment_status' => 'pending',
        ]);

        $statusCode = '200';
        $grossAmount = '99000.00';
        $signature = hash('sha512', $invoice->invoice_no . $statusCode . $grossAmount . config('services.midtrans.server_key'));

        $payload = [
            'order_id' => $invoice->invoice_no,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'payment_type' => 'qris',
            'transaction_id' => 'MID-TRX-001',
            'signature_key' => $signature,
        ];

        $first = $this->postJson(route('subscription.webhook'), $payload);
        $first->assertStatus(200)->assertJson(['status' => 'success']);

        $this->assertDatabaseHas('saas_invoices', [
            'id' => $invoice->id,
            'payment_status' => 'paid',
            'payment_gateway_ref' => 'MID-TRX-001',
        ]);

        // Only 1 active subscription should exist for tenant A (old basic plan expired)
        $activeSubs = Subscription::where('tenant_id', $this->tenantA->id)
            ->where('status', 'active')
            ->get();
        $this->assertCount(1, $activeSubs);
        $this->assertEquals($this->proPlan->id, $activeSubs->first()->plan_id);
        $firstExpiry = $activeSubs->first()->expires_at->toDateTimeString();

        // Retry same webhook -> idempotent, must not extend expires_at again
        $second = $this->postJson(route('subscription.webhook'), $payload);
        $second->assertStatus(200)->assertJson(['status' => 'already_processed']);

        $afterExpiry = Subscription::where('tenant_id', $this->tenantA->id)
            ->where('status', 'active')
            ->first()
            ->expires_at
            ->toDateTimeString();

        $this->assertEquals($firstExpiry, $afterExpiry);
    }

    public function test_simulate_payment_is_blocked_when_midtrans_production_enabled(): void
    {
        config(['services.midtrans.is_production' => true]);

        $invoice = SaasInvoice::create([
            'invoice_no' => 'INV-SEC-003',
            'tenant_id' => $this->tenantA->id,
            'plan_id' => $this->proPlan->id,
            'amount' => 99000,
            'payment_status' => 'pending',
        ]);

        $response = $this->actingAs($this->ownerA)->post(route('subscription.simulate', $invoice->id));
        $response->assertStatus(403);

        $this->assertDatabaseHas('saas_invoices', [
            'id' => $invoice->id,
            'payment_status' => 'pending',
        ]);
    }

    public function test_simulate_payment_blocks_cross_tenant_idor(): void
    {
        $invoiceB = SaasInvoice::create([
            'invoice_no' => 'INV-SEC-004',
            'tenant_id' => $this->tenantB->id,
            'plan_id' => $this->proPlan->id,
            'amount' => 99000,
            'payment_status' => 'pending',
        ]);

        $response = $this->actingAs($this->ownerA)->post(route('subscription.simulate', $invoiceB->id));
        $response->assertStatus(403);

        $this->assertDatabaseHas('saas_invoices', [
            'id' => $invoiceB->id,
            'payment_status' => 'pending',
        ]);
    }

    public function test_kasir_cannot_access_subscription_checkout(): void
    {
        $this->actingAs($this->kasirA)
            ->get(route('subscription.index'))
            ->assertStatus(403);

        $this->actingAs($this->kasirA)
            ->post(route('subscription.checkout'), ['plan_id' => $this->proPlan->id])
            ->assertStatus(403);
    }

    public function test_cross_tenant_mass_assignment_cannot_inject_data_into_other_tenant(): void
    {
        $response = $this->actingAs($this->ownerA)->post(route('customers.store'), [
            'tenant_id' => $this->tenantB->id,
            'name' => 'Pelanggan Injeksi',
            'phone' => '081200001111',
            'address' => 'Jl. Aman No. 1',
            'points' => 999,
        ]);

        $response->assertRedirect(route('customers.index'));

        $customer = Customer::where('name', 'Pelanggan Injeksi')->first();
        $this->assertNotNull($customer);
        $this->assertEquals($this->tenantA->id, $customer->tenant_id);
        $this->assertEquals(0, (int) $customer->points);
    }

    public function test_pos_checkout_ignores_client_manipulated_price_and_uses_db_price(): void
    {
        TenantContext::set($this->tenantA);
        $customer = Customer::create([
            'name' => 'Pelanggan POS',
            'phone' => '081299990000',
            'points' => 0,
        ]);
        $service = Service::create([
            'name' => 'Cuci Premium',
            'unit' => 'kg',
            'price' => 10000,
        ]);
        Shift::create([
            'user_id' => $this->ownerA->id,
            'start_balance' => 100000,
            'status' => 'Open',
            'opened_at' => Carbon::now()->subHour(),
        ]);
        TenantContext::clear();

        $response = $this->actingAs($this->ownerA)->postJson(route('pos.checkout'), [
            'customer_id' => $customer->id,
            'paid_amount' => 50000,
            'use_promo' => false,
            'items' => [
                [
                    'service_id' => $service->id,
                    'price' => 0, // Manipulated by client
                    'qty' => 2,
                    'is_promo' => false,
                ],
            ],
        ]);

        $response->assertStatus(200)->assertJson(['success' => true]);

        $trx = Transaction::findOrFail($response->json('transaction_id'));
        $this->assertEquals(20000, (float) $trx->total_price);
        $this->assertEquals(30000, (float) $trx->change_amount);
        $this->assertEquals('Lunas', $trx->payment_status);
    }

    public function test_shift_close_calculates_net_cash_accurately(): void
    {
        TenantContext::set($this->tenantA);
        $customer = Customer::create([
            'name' => 'Pelanggan Shift',
            'phone' => '081277778888',
        ]);
        $shift = Shift::create([
            'user_id' => $this->ownerA->id,
            'start_balance' => 100000,
            'status' => 'Open',
            'opened_at' => Carbon::now()->subMinutes(30),
        ]);
        Transaction::create([
            'invoice_no' => 'INV-SHIFT-001',
            'customer_id' => $customer->id,
            'user_id' => $this->ownerA->id,
            'total_price' => 35000,
            'paid_amount' => 50000,
            'change_amount' => 15000,
            'down_payment' => 0,
            'status' => 'Antrean',
            'payment_status' => 'Lunas',
        ]);
        TenantContext::clear();

        $response = $this->actingAs($this->ownerA)->post(route('shifts.close'), [
            'end_balance_actual' => 135000,
        ]);

        $response->assertRedirect(route('dashboard'));
        $shift->refresh();
        $this->assertEquals('Closed', $shift->status);
        $this->assertEquals(135000, (float) $shift->end_balance_system);
    }

    public function test_superadmin_impersonate_rejects_get_request(): void
    {
        $response = $this->actingAs($this->superAdmin)->get('/superadmin/tenants/' . $this->tenantA->id . '/impersonate');
        $response->assertStatus(405);
    }
}
