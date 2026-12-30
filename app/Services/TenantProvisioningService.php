<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\SaasInvoice;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TenantProvisioningService
{
    /**
     * Buat tenant baru beserta subscription, owner, layanan awal, dan default setting struk.
     * Harus dipanggil di dalam DB::transaction().
     *
     * @param  array<string, mixed>  $data
     * @return array{tenant: Tenant, owner: User, subscription: ?Subscription, invoice: ?SaasInvoice}
     */
    public function provision(array $data): array
    {
        $baseSlug = Str::slug((string) $data['laundry_name']);
        if ($baseSlug === '') {
            $baseSlug = 'laundry';
        }

        $slug = $baseSlug;
        $counter = 1;
        while (Tenant::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $plan = $data['plan'] ?? Plan::where('slug', 'trial')->first();
        $isTrial = !$plan || $plan->slug === 'trial';
        $days = (int) ($data['days'] ?? ($isTrial ? 14 : 30));
        $now = Carbon::now();

        $tenant = Tenant::create([
            'name' => $data['laundry_name'],
            'slug' => $slug,
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'] ?? null,
            'status' => $isTrial ? 'trial' : 'active',
            'trial_ends_at' => $isTrial ? $now->copy()->addDays($days) : null,
            'admin_notes' => $data['admin_notes'] ?? null,
        ]);

        $subscription = null;
        if ($plan) {
            $subscription = Subscription::create([
                'tenant_id' => $tenant->id,
                'plan_id' => $plan->id,
                'status' => $isTrial ? 'trial' : 'active',
                'starts_at' => $now,
                'expires_at' => $now->copy()->addDays($days),
                'payment_method' => $data['payment_method'] ?? ($isTrial ? 'free_trial' : 'manual_admin'),
            ]);
        }

        $owner = User::create([
            'tenant_id' => $tenant->id,
            'name' => $data['owner_name'],
            'email' => $data['email'],
            'email_verified_at' => !empty($data['mark_email_verified']) ? $now : null,
            'password' => Hash::make((string) $data['password']),
            'role' => 'admin',
        ]);

        $starterServices = [
            ['name' => 'Cuci Komplit (Cuci + Kering + Setrika)', 'unit' => 'kg', 'price' => 7000],
            ['name' => 'Cuci Kering Lipat', 'unit' => 'kg', 'price' => 5000],
            ['name' => 'Setrika Saja (Express)', 'unit' => 'kg', 'price' => 4000],
            ['name' => 'Bed Cover Besar (Satuan)', 'unit' => 'pcs', 'price' => 25000],
        ];

        $firstServiceId = null;
        foreach ($starterServices as $svc) {
            $createdService = Service::create([
                'tenant_id' => $tenant->id,
                'name' => $svc['name'],
                'unit' => $svc['unit'],
                'price' => $svc['price'],
            ]);

            if ($firstServiceId === null) {
                $firstServiceId = $createdService->id;
            }
        }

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
            Setting::create([
                'tenant_id' => $tenant->id,
                'key' => $key,
                'value' => $val,
            ]);
        }

        $invoice = null;
        if (!empty($data['record_invoice']) && $plan) {
            $invoiceAmount = isset($data['invoice_amount']) && $data['invoice_amount'] !== '' && $data['invoice_amount'] !== null
                ? (float) $data['invoice_amount']
                : (float) $plan->price;

            if ($invoiceAmount >= 0 && ($invoiceAmount > 0 || !$isTrial)) {
                $invoice = SaasInvoice::create([
                    'invoice_no' => 'INV-SAAS-MAN-' . date('YmdHis') . '-' . random_int(100, 999),
                    'tenant_id' => $tenant->id,
                    'subscription_id' => $subscription?->id,
                    'plan_id' => $plan->id,
                    'amount' => $invoiceAmount,
                    'payment_status' => 'paid',
                    'payment_method' => $data['payment_method'] ?? 'manual_transfer',
                    'notes' => $data['payment_notes'] ?? 'Pembuatan tenant manual oleh SuperAdmin',
                    'paid_at' => $now,
                ]);
            }
        }

        return [
            'tenant' => $tenant,
            'owner' => $owner,
            'subscription' => $subscription,
            'invoice' => $invoice,
        ];
    }
}
