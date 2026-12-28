<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Tenant;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailAuthFlowTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $plan = Plan::create([
            'name' => 'Trial',
            'slug' => 'trial',
            'price' => 0,
            'max_transactions_monthly' => 100,
            'max_users' => 2,
        ]);

        $this->tenant = Tenant::create([
            'name' => 'Kucira Test Laundry',
            'slug' => 'kucira-test-laundry',
            'status' => 'trial',
            'trial_ends_at' => Carbon::now()->addDays(14),
        ]);

        $this->tenant->subscriptions()->create([
            'plan_id' => $plan->id,
            'status' => 'trial',
            'starts_at' => Carbon::now(),
            'expires_at' => Carbon::now()->addDays(14),
        ]);

        $this->user = User::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Budi Owner',
            'email' => 'budi@example.com',
            'password' => Hash::make('oldpassword123'),
            'role' => 'admin',
            'email_verified_at' => null,
        ]);
    }

    public function test_unverified_user_is_redirected_to_verification_notice_from_dashboard(): void
    {
        $response = $this->actingAs($this->user)->get(route('dashboard'));
        $response->assertRedirect(route('verification.notice'));

        $notice = $this->actingAs($this->user)->get(route('verification.notice'));
        $notice->assertStatus(200)
            ->assertSee('budi@example.com')
            ->assertSee('KIRIM ULANG EMAIL KONFIRMASI');
    }

    public function test_user_can_verify_email_with_valid_signed_url_and_access_dashboard(): void
    {
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(60),
            [
                'id' => $this->user->getKey(),
                'hash' => sha1($this->user->getEmailForVerification()),
            ]
        );

        $response = $this->actingAs($this->user)->get($verificationUrl);
        $response->assertRedirect(route('dashboard'));

        $this->assertTrue($this->user->fresh()->hasVerifiedEmail());

        $dashboard = $this->actingAs($this->user->fresh())->get(route('dashboard'));
        $dashboard->assertStatus(200);
    }

    public function test_invalid_verification_signature_returns_403(): void
    {
        $badUrl = route('verification.verify', [
            'id' => $this->user->getKey(),
            'hash' => sha1($this->user->getEmailForVerification()),
            'signature' => 'invalid-signature',
        ]);

        $this->actingAs($this->user)->get($badUrl)->assertStatus(403);
        $this->assertFalse($this->user->fresh()->hasVerifiedEmail());
    }

    public function test_user_can_resend_verification_email(): void
    {
        Notification::fake();

        $response = $this->actingAs($this->user)
            ->post(route('verification.send'));

        $response->assertRedirect();
        $response->assertSessionHas('status');

        Notification::assertSentTo($this->user, VerifyEmailNotification::class);
    }

    public function test_forgot_password_sends_reset_notification_and_hides_unknown_email_status(): void
    {
        Notification::fake();

        $this->get(route('password.request'))
            ->assertStatus(200)
            ->assertSee('Lupa Password?');

        $knownResponse = $this->post(route('password.email'), [
            'email' => $this->user->email,
        ]);
        $knownResponse->assertRedirect()->assertSessionHas('status');
        Notification::assertSentTo($this->user, ResetPasswordNotification::class);

        $unknownResponse = $this->post(route('password.email'), [
            'email' => 'tidak-terdaftar@example.com',
        ]);
        $unknownResponse->assertRedirect()->assertSessionHas('status');
        $this->assertEquals(
            $knownResponse->getSession()->get('status'),
            $unknownResponse->getSession()->get('status')
        );
    }

    public function test_user_can_reset_password_with_valid_token_and_login_with_new_password(): void
    {
        $token = Password::broker()->createToken($this->user);

        $this->get(route('password.reset', ['token' => $token, 'email' => $this->user->email]))
            ->assertStatus(200)
            ->assertSee('Buat Password Baru');

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $this->user->email,
            'password' => 'newsecurepass123',
            'password_confirmation' => 'newsecurepass123',
        ]);

        $response->assertRedirect(route('login'))->assertSessionHas('status');
        $this->assertTrue(Hash::check('newsecurepass123', $this->user->fresh()->password));

        // Ensure login works with the new password
        $login = $this->post(route('login.post'), [
            'email' => $this->user->email,
            'password' => 'newsecurepass123',
        ]);
        $login->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->user);

        // Token reuse must fail
        auth()->logout();
        $reuse = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $this->user->email,
            'password' => 'anotherpass123',
            'password_confirmation' => 'anotherpass123',
        ]);
        $reuse->assertSessionHasErrors('email');
    }

    public function test_email_templates_render_cleanly_with_kucira_branding(): void
    {
        $verifyHtml = view('emails.verify-email', [
            'user' => $this->user,
            'tenant' => $this->tenant,
            'verificationUrl' => 'https://kucira.edukasikodenusantara.biz.id/email/verify/1/abc',
            'expireMinutes' => 60,
        ])->render();

        $this->assertStringContainsString('Kucira', $verifyHtml);
        $this->assertStringContainsString('Konfirmasi Email &amp; Aktifkan Akun', $verifyHtml);
        $this->assertStringContainsString('Kucira Test Laundry', $verifyHtml);
        $this->assertStringContainsString('085261722232', $verifyHtml);

        $resetHtml = view('emails.reset-password', [
            'user' => $this->user,
            'resetUrl' => 'https://kucira.edukasikodenusantara.biz.id/reset-password/sample-token',
            'expireMinutes' => 60,
        ])->render();

        $this->assertStringContainsString('Kucira', $resetHtml);
        $this->assertStringContainsString('Atur Ulang Password', $resetHtml);
        $this->assertStringContainsString('Peringatan Keamanan', $resetHtml);
        $this->assertStringContainsString('085261722232', $resetHtml);
    }
}
