<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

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
    public function register(Request $request)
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
            // 1. Buat Slug Tenant yang Unik
            $baseSlug = Str::slug($request->laundry_name);
            $slug = $baseSlug;
            $counter = 1;
            while (Tenant::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            // 2. Buat Record Tenant
            $tenant = Tenant::create([
                'name' => $request->laundry_name,
                'slug' => $slug,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->city ? 'Kota ' . $request->city : null,
                'status' => 'trial',
                'trial_ends_at' => Carbon::now()->addDays(14),
            ]);

            // 3. Assign Starter Trial Subscription (14 Hari)
            $trialPlan = Plan::where('slug', 'trial')->first();
            if ($trialPlan) {
                Subscription::create([
                    'tenant_id' => $tenant->id,
                    'plan_id' => $trialPlan->id,
                    'status' => 'trial',
                    'starts_at' => Carbon::now(),
                    'expires_at' => Carbon::now()->addDays(14),
                    'payment_method' => 'free_trial',
                ]);
            }

            // 4. Buat Akun Owner (Role: admin)
            $user = User::create([
                'tenant_id' => $tenant->id,
                'name' => $request->owner_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'admin',
            ]);

            // 5. Seed Starter Services untuk Tenant Baru
            $starterServices = [
                ['name' => 'Cuci Komplit (Cuci + Kering + Setrika)', 'unit' => 'kg', 'price' => 7000],
                ['name' => 'Cuci Kering Lipat', 'unit' => 'kg', 'price' => 5000],
                ['name' => 'Setrika Saja (Express)', 'unit' => 'kg', 'price' => 4000],
                ['name' => 'Bed Cover Besar (Satuan)', 'unit' => 'pcs', 'price' => 25000],
            ];

            $firstServiceId = null;
            foreach ($starterServices as $svc) {
                $createdService = \App\Models\Service::create([
                    'tenant_id' => $tenant->id,
                    'name' => $svc['name'],
                    'unit' => $svc['unit'],
                    'price' => $svc['price'],
                ]);

                if ($firstServiceId === null) {
                    $firstServiceId = $createdService->id;
                }
            }

            // 6. Seed Default Settings Struk untuk Tenant Baru
            $defaultSettings = [
                'store_name' => strtoupper($tenant->name),
                'store_tagline' => 'Cepat, Bersih, Wangi & Rapi',
                'store_address' => $tenant->address ?? 'Alamat Outlet Anda',
                'store_phone' => $tenant->phone,
                'receipt_footer_notes' => "1. Pengambilan cucian wajib membawa nota ini.\n2. Komplain maksimal 1x24 jam setelah cucian diambil.\n3. Cucian yang tidak diambil lebih dari 30 hari di luar tanggung jawab kami.",
                'receipt_footer_thanks' => 'Terima kasih atas kepercayaan Anda!',
                'default_paper_size' => '58mm',
                'show_cashier_name' => '1',
                'show_shelf_location' => '1',
                'show_qr_status' => '1',
                'show_customer_points' => '1',
                'receipt_bottom_feed' => '3',
                'promo_required_points' => '5',
                'promo_service_id' => (string) ($firstServiceId ?? ''),
            ];

            foreach ($defaultSettings as $key => $val) {
                \App\Models\Setting::create([
                    'tenant_id' => $tenant->id,
                    'key' => $key,
                    'value' => $val,
                ]);
            }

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
}
