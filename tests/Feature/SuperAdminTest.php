<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $regularOwner;
    protected Tenant $tenant;
    protected Plan $plan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->plan = Plan::create([
            'name' => 'Basic',
            'slug' => 'basic',
            'price' => 49000,
        ]);

        $this->superAdmin = User::create([
            'name' => 'Superadmin Platform',
            'email' => 'superadmin@kucira.edukasikodenusantara.biz.id',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'superadmin',
            'tenant_id' => null,
        ]);

        $this->tenant = Tenant::create([
            'name' => 'Laundry Pelanggan X',
            'slug' => 'laundry-pelanggan-x',
            'status' => 'active',
        ]);

        $this->regularOwner = User::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Owner X',
            'email' => 'ownerX@laundry.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
    }

    public function test_superadmin_can_access_dashboard()
    {
        $response = $this->actingAs($this->superAdmin)->get(route('superadmin.dashboard'));
        $response->assertStatus(200)
            ->assertSee('SuperAdmin SaaS Platform Analytics')
            ->assertSee('kucira-theme.css', false)
            ->assertSee('kucira-superadmin-sidebar', false)
            ->assertSee('assets/img/kucira-icon.png', false)
            ->assertDontSee('assets/img/app-icon.jpg', false);
    }

    public function test_regular_owner_cannot_access_superadmin()
    {
        $response = $this->actingAs($this->regularOwner)->get(route('superadmin.dashboard'));
        $response->assertStatus(403);
    }

    public function test_superadmin_can_extend_tenant_subscription()
    {
        $response = $this->actingAs($this->superAdmin)->post(route('superadmin.extend', $this->tenant->id), [
            'plan_id' => $this->plan->id,
            'days' => 60,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('subscriptions', [
            'tenant_id' => $this->tenant->id,
            'plan_id' => $this->plan->id,
            'status' => 'active',
        ]);
    }

    public function test_superadmin_can_impersonate_tenant_and_stop()
    {
        $response = $this->actingAs($this->superAdmin)->post(route('superadmin.impersonate', $this->tenant->id));

        $response->assertRedirect(route('dashboard'));
        $this->assertEquals(auth()->id(), $this->regularOwner->id);
        $this->assertEquals(session('impersonator_id'), $this->superAdmin->id);

        // Stop impersonate
        $stopResponse = $this->post(route('superadmin.stop-impersonate'));
        $stopResponse->assertRedirect(route('superadmin.dashboard'));
        $this->assertEquals(auth()->id(), $this->superAdmin->id);
    }
}
