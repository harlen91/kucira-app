<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Tenant;
use App\Models\User;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class OnboardingSaaSTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Plan::create([
            'name' => 'Starter Trial',
            'slug' => 'trial',
            'price' => 0,
            'max_transactions_monthly' => 100,
            'max_users' => 2,
        ]);
    }

    public function test_can_view_saas_landing_page()
    {
        $response = $this->get(route('landing'));
        $response->assertStatus(200);
        $response->assertSee('Kucira');
        $response->assertSee('Coba Gratis 14 Hari');
    }

    public function test_can_register_new_tenant_self_service()
    {
        Notification::fake();

        $payload = [
            'laundry_name' => 'Fresh Laundry Express',
            'owner_name' => 'Budi Santoso',
            'email' => 'budi@freshlaundry.com',
            'phone' => '081299988877',
            'city' => 'Bandung',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ];

        $response = $this->post(route('register.post'), $payload);

        $response->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'budi@freshlaundry.com')->first();
        $this->assertNotNull($user);
        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, VerifyEmailNotification::class);

        // Cek Tenant berhasil dibuat
        $this->assertDatabaseHas('tenants', [
            'name' => 'Fresh Laundry Express',
            'slug' => 'fresh-laundry-express',
            'status' => 'trial',
        ]);

        // Cek User Owner berhasil dibuat
        $this->assertDatabaseHas('users', [
            'email' => 'budi@freshlaundry.com',
            'role' => 'admin',
        ]);

        $tenant = Tenant::where('slug', 'fresh-laundry-express')->first();
        $this->assertNotNull($tenant);

        // Cek Subscription Trial dibuat
        $this->assertDatabaseHas('subscriptions', [
            'tenant_id' => $tenant->id,
            'status' => 'trial',
        ]);

        // Cek Starter Services ter-seed
        $this->assertDatabaseHas('services', [
            'tenant_id' => $tenant->id,
            'name' => 'Cuci Komplit (Cuci + Kering + Setrika)',
        ]);
    }
}
