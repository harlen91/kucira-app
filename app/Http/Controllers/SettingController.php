<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        $services = Service::all();
        return view('settings.index', compact('settings', 'services'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'required|string|max:150',
            'store_tagline' => 'nullable|string|max:255',
            'store_phone' => 'nullable|string|max:50',
            'store_address' => 'nullable|string|max:500',
            'default_paper_size' => 'nullable|in:58mm,80mm',
            'receipt_bottom_feed' => 'nullable|integer|min:1|max:10',
            'receipt_footer_notes' => 'nullable|string|max:2000',
            'receipt_footer_thanks' => 'nullable|string|max:255',
            'promo_required_points' => 'nullable|integer|min:1|max:1000',
            'promo_service_id' => 'nullable|integer',
        ]);

        if (!empty($validated['promo_service_id']) && !Service::whereKey($validated['promo_service_id'])->exists()) {
            return back()->withInput()->withErrors([
                'promo_service_id' => 'Layanan hadiah tidak valid untuk outlet Anda.',
            ]);
        }

        $tenant = \App\Tenant\TenantContext::get();

        // Simpan hanya key yang diizinkan (allowlist)
        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['tenant_id' => $tenant?->id, 'key' => $key],
                ['value' => (string) ($value ?? '')]
            );
        }

        // Sinkronisasi data Tenant jika tenant aktif
        if ($tenant) {
            $tenantUpdates = [];
            if (!empty($validated['store_name'])) $tenantUpdates['name'] = $validated['store_name'];
            if (array_key_exists('store_address', $validated) && $validated['store_address'] !== null) {
                $tenantUpdates['address'] = $validated['store_address'];
            }
            if (array_key_exists('store_phone', $validated) && $validated['store_phone'] !== null) {
                $tenantUpdates['phone'] = $validated['store_phone'];
            }
            if (!empty($tenantUpdates)) {
                $tenant->update($tenantUpdates);
            }
        }

        // Pastikan checkbox toggle tersimpan sebagai '1' atau '0'
        $checkboxKeys = [
            'show_cashier_name',
            'show_shelf_location',
            'show_qr_status',
            'show_customer_points',
        ];

        foreach ($checkboxKeys as $cbKey) {
            Setting::updateOrCreate(
                ['tenant_id' => $tenant?->id, 'key' => $cbKey],
                ['value' => $request->boolean($cbKey) ? '1' : '0']
            );
        }

        return back()->with('success', 'Pengaturan berhasil diperbarui!');
    }
}
