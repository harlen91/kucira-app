<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Plan;
use App\Models\Service;
use App\Models\Tenant;
use App\Models\Transaction;
use App\Models\User;
use App\Tenant\TenantContext;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiTenancyTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenantA;
    protected Tenant $tenantB;
    protected User $userA;
    protected User $userB;

    protected function setUp(): void
    {
        parent::setUp();

        // Buat Plan
        $plan = Plan::create([
            'name' => 'Basic',
            'slug' => 'basic',
            'price' => 49000,
            'max_transactions_monthly' => 500,
            'max_users' => 3,
        ]);

        // Tenant A
        $this->tenantA = Tenant::create([
            'name' => 'Laundry Berkah A',
            'slug' => 'laundry-berkah-a',
            'status' => 'active',
        ]);
        $this->tenantA->subscriptions()->create([
            'plan_id' => $plan->id,
            'status' => 'active',
            'expires_at' => Carbon::now()->addMonth(),
        ]);
        $this->userA = User::create([
            'tenant_id' => $this->tenantA->id,
            'name' => 'Owner A',
            'email' => 'ownerA@gmail.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Tenant B
        $this->tenantB = Tenant::create([
            'name' => 'Laundry Bersih B',
            'slug' => 'laundry-bersih-b',
            'status' => 'active',
        ]);
        $this->tenantB->subscriptions()->create([
            'plan_id' => $plan->id,
            'status' => 'active',
            'expires_at' => Carbon::now()->addMonth(),
        ]);
        $this->userB = User::create([
            'tenant_id' => $this->tenantB->id,
            'name' => 'Owner B',
            'email' => 'ownerB@gmail.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
    }

    public function test_tenant_data_is_isolated_between_tenants()
    {
        // Setup Data Tenant A
        TenantContext::set($this->tenantA);
        $customerA = Customer::create(['name' => 'Pelanggan Rahasia A', 'phone' => '081111']);
        $serviceA = Service::create(['name' => 'Cuci Premium A', 'unit' => 'kg', 'price' => 10000]);
        TenantContext::clear();

        // Setup Data Tenant B
        TenantContext::set($this->tenantB);
        $customerB = Customer::create(['name' => 'Pelanggan Rahasia B', 'phone' => '082222']);
        $serviceB = Service::create(['name' => 'Cuci Kilat B', 'unit' => 'kg', 'price' => 12000]);
        TenantContext::clear();

        // Login sebagai User Tenant A
        $responseA = $this->actingAs($this->userA)->get(route('customers.index'));
        $responseA->assertStatus(200);
        $responseA->assertSee('kucira-theme.css', false);
        $responseA->assertSee('assets/img/kucira-icon.png', false);
        $responseA->assertDontSee('assets/img/app-icon.jpg', false);
        $responseA->assertSee('Pelanggan Rahasia A');
        $responseA->assertDontSee('Pelanggan Rahasia B');

        // Login sebagai User Tenant B
        $responseB = $this->actingAs($this->userB)->get(route('customers.index'));
        $responseB->assertStatus(200);
        $responseB->assertSee('Pelanggan Rahasia B');
        $responseB->assertDontSee('Pelanggan Rahasia A');
    }
}
