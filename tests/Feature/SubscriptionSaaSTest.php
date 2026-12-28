<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\SaasInvoice;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionSaaSTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;
    protected User $user;
    protected Plan $proPlan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->proPlan = Plan::create([
            'name' => 'Pro Business',
            'slug' => 'pro',
            'price' => 99000,
            'max_transactions_monthly' => 0,
            'max_users' => 5,
        ]);

        $this->tenant = Tenant::create([
            'name' => 'Laundry Makmur',
            'slug' => 'laundry-makmur',
            'status' => 'active',
        ]);

        $this->tenant->subscriptions()->create([
            'plan_id' => $this->proPlan->id,
            'status' => 'active',
            'expires_at' => Carbon::now()->addMonth(),
        ]);

        $this->user = User::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Owner Makmur',
            'email' => 'makmur@laundry.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
    }

    public function test_can_checkout_and_generate_invoice()
    {
        $response = $this->actingAs($this->user)->post(route('subscription.checkout'), [
            'plan_id' => $this->proPlan->id,
        ]);

        $this->assertDatabaseHas('saas_invoices', [
            'tenant_id' => $this->tenant->id,
            'plan_id' => $this->proPlan->id,
            'amount' => 99000,
            'payment_status' => 'pending',
        ]);
    }

    public function test_simulate_payment_activates_subscription()
    {
        $invoice = SaasInvoice::create([
            'invoice_no' => 'INV-TEST-001',
            'tenant_id' => $this->tenant->id,
            'plan_id' => $this->proPlan->id,
            'amount' => 99000,
            'payment_status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)->post(route('subscription.simulate', $invoice->id));

        $response->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('saas_invoices', [
            'id' => $invoice->id,
            'payment_status' => 'paid',
        ]);

        $this->assertDatabaseHas('subscriptions', [
            'tenant_id' => $this->tenant->id,
            'plan_id' => $this->proPlan->id,
            'status' => 'active',
        ]);
    }

    public function test_expired_tenant_is_redirected_to_renew_page()
    {
        // Set tenant status to expired
        $this->tenant->update([
            'status' => 'expired',
            'trial_ends_at' => Carbon::now()->subDays(5),
        ]);
        $this->tenant->activeSubscription()->update([
            'status' => 'expired',
            'expires_at' => Carbon::now()->subDays(5),
        ]);

        // Coba akses halaman dashboard kasir
        $response = $this->actingAs($this->user)->get(route('dashboard'));

        // Harus diarahkan ke halaman renewal
        $response->assertRedirect(route('subscription.renew'));
    }
}
