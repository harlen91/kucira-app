<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Services\TenantProvisioningService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LandingPageController extends Controller
{
    /**
     * Tampilkan Public Landing Page SaaS.
     */
    public function index()
    {
        // Jika user sudah login, langsung arahkan ke dashboard yang sesuai
        if (Auth::check()) {
            if (Auth::user()->isSuperAdmin()) {
                return redirect()->route('superadmin.dashboard');
            }
            return redirect()->route('dashboard');
        }

        $plans = Plan::where('is_active', true)
            ->where('slug', '!=', 'trial')
            ->orderBy('price')
            ->get();
        $trialPlan = Plan::where('slug', 'trial')->first();

        // Fallback read-only dari definisi resmi PlanSeeder bila tabel plans belum di-seed
        if ($plans->isEmpty() || $trialPlan === null) {
            $defaults = collect(\Database\Seeders\PlanSeeder::defaultPlans())
                ->map(fn (array $data) => (new Plan())->forceFill($data));

            if ($trialPlan === null) {
                $trialPlan = $defaults->firstWhere('slug', 'trial');
            }

            if ($plans->isEmpty()) {
                $plans = $defaults
                    ->where('slug', '!=', 'trial')
                    ->where('is_active', true)
                    ->sortBy('price')
                    ->values();
            }
        }

        return view('saas.landing', compact('plans', 'trialPlan'));
    }

    /**
     * Tampilkan Halaman Registrasi Mandiri (Onboarding).
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('saas.register');
    }

    /**
     * Proses Pendaftaran Tenant Laundry Baru (Self-Service Provisioning).
     */
    public function register(Request $request, TenantProvisioningService $provisioningService)
    {
        $request->validate([
            'laundry_name' => 'required|string|max:100',
            'owner_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email|unique:tenants,email|max:150',
            'phone' => 'required|string|max:25',
            'password' => 'required|string|min:6|confirmed',
            'city' => 'nullable|string|max:100',
        ]);

        DB::beginTransaction();
        try {
            $provisioned = $provisioningService->provision([
                'laundry_name' => $request->laundry_name,
                'owner_name' => $request->owner_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => $request->password,
                'address' => $request->city ? 'Kota ' . $request->city : null,
                'plan' => Plan::where('slug', 'trial')->first(),
                'days' => 14,
                'mark_email_verified' => false,
                'record_invoice' => false,
            ]);

            $user = $provisioned['owner'];

            DB::commit();

            // Auto-login user yang baru terdaftar
            Auth::login($user);

            // Kirim email konfirmasi pendaftaran secara sinkron
            try {
                $user->sendEmailVerificationNotification();
                $flashType = 'status';
                $flashMessage = 'Akun berhasil dibuat! Kami telah mengirim tautan konfirmasi ke ' . $user->email . '. Silakan cek Inbox atau folder Spam.';
            } catch (\Throwable $e) {
                Log::error('Initial verification email failed', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'error' => $e->getMessage(),
                ]);
                $flashType = 'error';
                $flashMessage = 'Akun berhasil dibuat, namun email konfirmasi gagal terkirim sementara. Silakan klik tombol Kirim Ulang Email Konfirmasi di bawah.';
            }

            return redirect()->route('verification.notice')
                ->with($flashType, $flashMessage);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Tenant registration failed', [
                'email' => $request->email,
                'error' => $e->getMessage(),
            ]);
            return back()->withInput()->with('error', 'Gagal melakukan pendaftaran. Silakan coba lagi.');
        }
    }

    /**
     * Tampilkan Sitemap XML publik untuk optimasi SEO.
     */
    public function sitemap()
    {
        $urls = [
            ['loc' => url('/'), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('register.show'), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('status-checker.index'), 'changefreq' => 'weekly', 'priority' => '0.7'],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
            $xml .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $u['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
