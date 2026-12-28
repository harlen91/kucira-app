<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Definisi resmi paket langganan SaaS Kucira.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaultPlans(): array
    {
        return [
            [
                'name' => 'Starter (Free Trial 14 Hari)',
                'slug' => 'trial',
                'price' => 0,
                'interval' => 'monthly',
                'max_outlets' => 1,
                'max_users' => 2,
                'max_transactions_monthly' => 100,
                'features' => [
                    'Masa Trial 14 Hari Penuh',
                    'Maksimal 1 Outlet & 2 Akun Kasir',
                    'Batas 100 Transaksi Selama Trial',
                    'Cetak Struk Thermal (58mm/80mm)',
                    'Cetak Tag Label & Faktur A4',
                    'Laporan Pendapatan Dasar',
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Basic UMKM',
                'slug' => 'basic',
                'price' => 49000,
                'interval' => 'monthly',
                'max_outlets' => 1,
                'max_users' => 3,
                'max_transactions_monthly' => 500,
                'features' => [
                    '1 Outlet / Cabang',
                    'Hingga 3 Akun Kasir / Staf',
                    'Batas 500 Transaksi / Bulan',
                    'Cetak Struk Thermal & Tag Label',
                    'Kirim Struk via WhatsApp',
                    'Laporan Laba Rugi & HPP Otomatis',
                    'Export Laporan PDF & Excel',
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Pro Business',
                'slug' => 'pro',
                'price' => 99000,
                'interval' => 'monthly',
                'max_outlets' => 2,
                'max_users' => 5,
                'max_transactions_monthly' => 0, // 0 = unlimited
                'features' => [
                    'Hingga 2 Outlet / Cabang',
                    'Hingga 5 Akun Kasir / Staf',
                    'Unlimited Transaksi Tanpa Batas',
                    'Semua Fitur Paket Basic',
                    'Manajemen Shift Kasir & Selisih Kas',
                    'Kustomisasi Branding Struk Penuh',
                    'Prioritas Support WhatsApp',
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Enterprise Multi-Cabang',
                'slug' => 'enterprise',
                'price' => 199000,
                'interval' => 'monthly',
                'max_outlets' => 0, // unlimited
                'max_users' => 0,   // unlimited
                'max_transactions_monthly' => 0, // unlimited
                'features' => [
                    'Unlimited Cabang / Outlet',
                    'Unlimited Akun Kasir & Operator',
                    'Unlimited Transaksi',
                    'Semua Fitur Paket Pro',
                    'Konsolidasi Keuangan Multi-Cabang',
                    'Mutasi Stok Bahan Antar Cabang',
                    'Dukungan Custom Domain & White-label',
                ],
                'is_active' => true,
            ],
        ];
    }

    /**
     * Seed SaaS subscription plans (safe to run in production).
     */
    public function run(): void
    {
        foreach (self::defaultPlans() as $pData) {
            Plan::updateOrCreate(['slug' => $pData['slug']], $pData);
        }
    }
}
