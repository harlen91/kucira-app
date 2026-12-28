<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed SaaS Plans (selalu aman dijalankan di production)
        $this->call(PlanSeeder::class);

        // Data demo & akun default HANYA di non-production
        if (app()->isProduction()) {
            return;
        }

        // 2. Superadmin Platform SaaS (Pemilik SaaS - demo only)
        User::updateOrCreate(
            ['email' => 'superadmin@kucira.edukasikodenusantara.biz.id'],
            [
                'name' => 'Super Administrator SaaS',
                'password' => bcrypt('password'),
                'role' => 'superadmin',
                'tenant_id' => null,
                'email_verified_at' => now(),
            ]
        );

        // 3. Sample Tenant Laundry (Contoh Laundry Pertama)
        $tenant = Tenant::updateOrCreate(
            ['slug' => 'kucira-laundry-pusat'],
            [
                'name' => 'Kucira Laundry Pusat',
                'email' => 'owner@laundry.com',
                'phone' => '0812-3456-7890',
                'address' => 'Jl. Pemuda No. 123, Jakarta',
                'status' => 'trial',
                'trial_ends_at' => Carbon::now()->addDays(14),
            ]
        );

        // Assign Trial Subscription ke Tenant Pertama
        $trialPlan = Plan::where('slug', 'trial')->first();
        Subscription::updateOrCreate(
            ['tenant_id' => $tenant->id, 'plan_id' => $trialPlan->id],
            [
                'status' => 'trial',
                'starts_at' => Carbon::now(),
                'expires_at' => Carbon::now()->addDays(14),
                'payment_method' => 'free_trial',
            ]
        );

        // 4. User Owner & Kasir Tenant
        User::updateOrCreate(
            ['email' => 'admin@laundry.com'],
            [
                'name' => 'Bpk. Harlen (Owner)',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'tenant_id' => $tenant->id,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@laundry.com'],
            [
                'name' => 'Siti Kasir',
                'password' => bcrypt('password'),
                'role' => 'kasir',
                'tenant_id' => $tenant->id,
                'email_verified_at' => now(),
            ]
        );

        // 5. Sample Services Tenant
        $services = [
            ['name' => 'Cuci Komplit (Cuci + Kering + Setrika)', 'unit' => 'kg', 'price' => 7000],
            ['name' => 'Cuci Kering Lipat', 'unit' => 'kg', 'price' => 5000],
            ['name' => 'Setrika Saja (Express)', 'unit' => 'kg', 'price' => 4000],
            ['name' => 'Bed Cover Besar (Satuan)', 'unit' => 'pcs', 'price' => 25000],
            ['name' => 'Jas / Blazer Formal', 'unit' => 'pcs', 'price' => 20000],
        ];

        foreach ($services as $svc) {
            \App\Models\Service::updateOrCreate(
                ['tenant_id' => $tenant->id, 'name' => $svc['name']],
                ['unit' => $svc['unit'], 'price' => $svc['price']]
            );
        }

        // 6. Sample Customer Tenant
        \App\Models\Customer::updateOrCreate(
            ['tenant_id' => $tenant->id, 'phone' => '08123456789'],
            [
                'name' => 'Bpk. Rahmat Pelanggan',
                'address' => 'Komplek Asri Blok B No. 4',
                'points' => 3,
            ]
        );

        // 7. Default Settings Tenant
        $defaultSettings = [
            'store_name' => 'KUCIRA LAUNDRY',
            'store_tagline' => 'Cepat, Bersih, Wangi & Rapi',
            'store_address' => 'Jl. Pemuda No. 123, Jakarta',
            'store_phone' => '0812-3456-7890',
            'receipt_footer_notes' => "1. Pengambilan cucian wajib membawa nota ini.\n2. Komplain maksimal 1x24 jam setelah cucian diambil.\n3. Cucian yang tidak diambil lebih dari 30 hari di luar tanggung jawab kami.",
            'receipt_footer_thanks' => 'Terima kasih atas kepercayaan Anda!',
            'default_paper_size' => '58mm',
            'show_cashier_name' => '1',
            'show_shelf_location' => '1',
            'show_qr_status' => '1',
            'show_customer_points' => '1',
            'receipt_bottom_feed' => '3',
            'promo_required_points' => '5',
            'promo_service_id' => '1',
        ];

        foreach ($defaultSettings as $key => $value) {
            \App\Models\Setting::updateOrCreate(
                ['tenant_id' => $tenant->id, 'key' => $key],
                ['value' => $value]
            );
        }
    }
}
