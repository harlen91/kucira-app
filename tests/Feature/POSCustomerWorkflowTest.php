<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Plan;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Shift;
use App\Models\Tenant;
use App\Models\Transaction;
use App\Models\User;
use App\Tenant\TenantContext;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class POSCustomerWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenantA;
    protected Tenant $tenantB;
    protected User $kasirA;
    protected Service $serviceA;

    protected function setUp(): void
    {
        parent::setUp();

        $plan = Plan::create([
            'name' => 'Basic UMKM',
            'slug' => 'basic',
            'price' => 49000,
            'max_transactions_monthly' => 500,
            'max_users' => 3,
        ]);

        $this->tenantA = Tenant::create([
            'name' => 'Kucira Alpha',
            'slug' => 'kucira-alpha',
            'status' => 'active',
        ]);
        $this->tenantA->subscriptions()->create([
            'plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => Carbon::now(),
            'expires_at' => Carbon::now()->addMonth(),
        ]);

        $this->kasirA = User::create([
            'tenant_id' => $this->tenantA->id,
            'name' => 'Kasir Alpha',
            'email' => 'kasir.alpha@example.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'kasir',
        ]);

        TenantContext::set($this->tenantA);
        $this->serviceA = Service::create([
            'name' => 'Cuci Komplit',
            'unit' => 'kg',
            'price' => 8000,
        ]);
        Setting::create(['key' => 'promo_required_points', 'value' => '5']);
        Setting::create(['key' => 'promo_service_id', 'value' => (string) $this->serviceA->id]);
        Shift::create([
            'user_id' => $this->kasirA->id,
            'start_balance' => 100000,
            'status' => 'Open',
            'opened_at' => Carbon::now()->subHour(),
        ]);
        TenantContext::clear();

        $this->tenantB = Tenant::create([
            'name' => 'Kucira Beta',
            'slug' => 'kucira-beta',
            'status' => 'active',
        ]);
        $this->tenantB->subscriptions()->create([
            'plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => Carbon::now(),
            'expires_at' => Carbon::now()->addMonth(),
        ]);
    }

    public function test_kasir_can_search_registered_customers_by_name_and_normalized_phone(): void
    {
        TenantContext::set($this->tenantA);
        Customer::create([
            'name' => 'Budi Santoso',
            'phone' => '0852-6172-2232',
            'points' => 6,
        ]);
        Customer::create([
            'name' => 'Pelanggan Umum',
            'phone' => null,
            'points' => 0,
        ]);
        TenantContext::clear();

        TenantContext::set($this->tenantB);
        Customer::create([
            'name' => 'Budi Rahasia Tenant B',
            'phone' => '085261729999',
            'points' => 2,
        ]);
        TenantContext::clear();

        // Match by name, isolated from tenant B and walk-in
        $byName = $this->actingAs($this->kasirA)
            ->getJson(route('pos.customers.search', ['q' => 'Budi']));
        $byName->assertStatus(200)->assertJsonCount(1, 'customers');
        $this->assertEquals('Budi Santoso', $byName->json('customers.0.name'));
        $this->assertEquals(6, $byName->json('customers.0.points'));
        $this->assertTrue($byName->json('customers.0.can_claim_promo'));

        // Match by stripped digits
        $byDigits = $this->actingAs($this->kasirA)
            ->getJson(route('pos.customers.search', ['q' => '08526172']));
        $byDigits->assertStatus(200)->assertJsonCount(1, 'customers');
        $this->assertEquals('Budi Santoso', $byDigits->json('customers.0.name'));

        // Match by 62 prefix
        $byIntl = $this->actingAs($this->kasirA)
            ->getJson(route('pos.customers.search', ['q' => '628526172']));
        $byIntl->assertStatus(200)->assertJsonCount(1, 'customers');
        $this->assertEquals('Budi Santoso', $byIntl->json('customers.0.name'));

        // Empty query excludes walk-in record
        $recent = $this->actingAs($this->kasirA)
            ->getJson(route('pos.customers.search'));
        $recent->assertStatus(200)->assertJsonCount(1, 'customers');
    }

    public function test_kasir_can_quick_add_new_customer_from_pos_and_checkout(): void
    {
        $createRes = $this->actingAs($this->kasirA)
            ->postJson(route('pos.customers.quick-store'), [
                'name' => 'Siti Aminah',
                'phone' => '081344556677',
                'address' => 'Jl. Melati No. 8',
            ]);

        $createRes->assertStatus(201)->assertJson([
            'success' => true,
            'customer' => [
                'name' => 'Siti Aminah',
                'phone' => '081344556677',
                'points' => 0,
            ],
        ]);

        $customerId = $createRes->json('customer.id');

        $checkoutRes = $this->actingAs($this->kasirA)
            ->postJson(route('pos.checkout'), [
                'customer_id' => $customerId,
                'is_walk_in' => false,
                'paid_amount' => 20000,
                'items' => [
                    [
                        'service_id' => $this->serviceA->id,
                        'qty' => 2,
                        'is_promo' => false,
                    ],
                ],
            ]);

        $checkoutRes->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNotNull($checkoutRes->json('whatsapp_url'));
        $this->assertEquals(1, (int) Customer::findOrFail($customerId)->points);
    }

    public function test_quick_add_detects_duplicate_phone_across_formats(): void
    {
        TenantContext::set($this->tenantA);
        $existing = Customer::create([
            'name' => 'Rina Wijaya',
            'phone' => '0812-3456-7890',
            'points' => 4,
        ]);
        TenantContext::clear();

        $res = $this->actingAs($this->kasirA)
            ->postJson(route('pos.customers.quick-store'), [
                'name' => 'Rina Duplikat',
                'phone' => '+62 812 3456 7890',
            ]);

        $res->assertStatus(409)->assertJson([
            'success' => false,
            'duplicate' => true,
            'existing_customer' => [
                'id' => $existing->id,
                'name' => 'Rina Wijaya',
                'points' => 4,
            ],
        ]);

        $this->assertEquals(1, Customer::where('tenant_id', $this->tenantA->id)->count());
    }

    public function test_quick_add_blocks_cross_tenant_and_points_mass_assignment(): void
    {
        $res = $this->actingAs($this->kasirA)
            ->postJson(route('pos.customers.quick-store'), [
                'tenant_id' => $this->tenantB->id,
                'name' => 'Andi Aman',
                'phone' => '089911223344',
                'points' => 999,
            ]);

        $res->assertStatus(201);
        $customer = Customer::findOrFail($res->json('customer.id'));
        $this->assertEquals($this->tenantA->id, $customer->tenant_id);
        $this->assertEquals(0, (int) $customer->points);
    }

    public function test_pos_checkout_supports_walk_in_customer_without_points_or_whatsapp(): void
    {
        $res1 = $this->actingAs($this->kasirA)
            ->postJson(route('pos.checkout'), [
                'is_walk_in' => true,
                'paid_amount' => 16000,
                'use_promo' => true,
                'items' => [
                    [
                        'service_id' => $this->serviceA->id,
                        'qty' => 2,
                        'is_promo' => true,
                    ],
                ],
            ]);

        $res1->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNull($res1->json('whatsapp_url'));

        $trx1 = Transaction::findOrFail($res1->json('transaction_id'));
        $this->assertEquals(16000, (float) $trx1->total_price);

        $walkIn = Customer::findOrFail($trx1->customer_id);
        $this->assertEquals(Customer::WALK_IN_NAME, $walkIn->name);
        $this->assertNull($walkIn->phone);
        $this->assertEquals(0, (int) $walkIn->points);

        // Second walk-in checkout reuses the exact same per-tenant walk-in customer
        $res2 = $this->actingAs($this->kasirA)
            ->postJson(route('pos.checkout'), [
                'is_walk_in' => true,
                'paid_amount' => 8000,
                'items' => [
                    [
                        'service_id' => $this->serviceA->id,
                        'qty' => 1,
                        'is_promo' => false,
                    ],
                ],
            ]);

        $res2->assertStatus(200);
        $trx2 = Transaction::findOrFail($res2->json('transaction_id'));
        $this->assertEquals($walkIn->id, $trx2->customer_id);
        $this->assertEquals(0, (int) $walkIn->fresh()->points);
    }

    public function test_pos_page_renders_smart_customer_selector_with_recent_customers(): void
    {
        TenantContext::set($this->tenantA);
        Customer::create([
            'name' => 'Dina Terbaru',
            'phone' => '081122334455',
            'points' => 2,
        ]);
        TenantContext::clear();

        $res = $this->actingAs($this->kasirA)->get(route('pos.index'));
        $res->assertStatus(200)
            ->assertSee('customer-search-input', false)
            ->assertSee('quick-add-customer-box', false)
            ->assertSee('btn-select-walk-in', false)
            ->assertSee('Dina Terbaru');
    }
}
