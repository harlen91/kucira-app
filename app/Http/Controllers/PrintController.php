<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Transaction;
use Illuminate\Http\Request;

class PrintController extends Controller
{
    /**
     * Mendapatkan helper settings struk dalam bentuk associative array.
     */
    private function getReceiptSettings(?Transaction $transaction = null)
    {
        $tenant = $transaction?->tenant ?? \App\Tenant\TenantContext::get();
        $rawSettings = Setting::all()->pluck('value', 'key')->toArray();

        return [
            'store_name' => $rawSettings['store_name'] ?? ($tenant?->name ?? 'KUCIRA LAUNDRY'),
            'store_tagline' => $rawSettings['store_tagline'] ?? 'Cepat, Bersih, Wangi & Rapi',
            'store_address' => $rawSettings['store_address'] ?? ($tenant?->address ?? 'Jl. Pemuda No. 123, Kota Anda'),
            'store_phone' => $rawSettings['store_phone'] ?? ($tenant?->phone ?? '0812-3456-7890'),
            'receipt_footer_notes' => $rawSettings['receipt_footer_notes'] ?? "1. Pengambilan cucian wajib membawa nota ini.\n2. Komplain maksimal 1x24 jam setelah cucian diambil.\n3. Cucian yang tidak diambil lebih dari 30 hari di luar tanggung jawab kami.",
            'receipt_footer_thanks' => $rawSettings['receipt_footer_thanks'] ?? 'Terima kasih atas kepercayaan Anda!',
            'default_paper_size' => $rawSettings['default_paper_size'] ?? '58mm',
            'show_cashier_name' => ($rawSettings['show_cashier_name'] ?? '1') === '1',
            'show_shelf_location' => ($rawSettings['show_shelf_location'] ?? '1') === '1',
            'show_qr_status' => ($rawSettings['show_qr_status'] ?? '1') === '1',
            'show_customer_points' => ($rawSettings['show_customer_points'] ?? '1') === '1',
            'receipt_bottom_feed' => (int)($rawSettings['receipt_bottom_feed'] ?? 3),
        ];
    }

    /**
     * Cetak Struk Kasir (Thermal 58mm / 80mm dinamis).
     */
    public function receipt(Request $request, Transaction $transaction)
    {
        $transaction->load(['customer', 'user', 'details.service', 'tenant']);
        $settings = $this->getReceiptSettings($transaction);

        // Format ditentukan dari query ?format=58mm / 80mm atau default dari settings
        $format = $request->query('format', $settings['default_paper_size']);

        if ($format === '80mm') {
            return view('prints.receipt-80mm', compact('transaction', 'settings'));
        }

        return view('prints.receipt-58mm', compact('transaction', 'settings'));
    }

    /**
     * Cetak Tag / Label Cucian untuk ditempel di pakaian/hanger/plastik.
     */
     public function labelTag(Transaction $transaction)
     {
         $transaction->load(['customer', 'user', 'details.service', 'tenant']);
         $settings = $this->getReceiptSettings($transaction);

         return view('prints.receipt-label', compact('transaction', 'settings'));
     }

    /**
     * Cetak Faktur / Surat Jalan ukuran A4/A5 Formal (B2B).
     */
     public function invoiceA4(Transaction $transaction)
     {
         $transaction->load(['customer', 'user', 'details.service', 'tenant']);
         $settings = $this->getReceiptSettings($transaction);

         return view('prints.receipt-a4', compact('transaction', 'settings'));
     }

    /**
     * Redirect langsung ke WhatsApp Web / App dengan pesan nota teks rapi.
     */
     public function whatsapp(Transaction $transaction)
     {
         $transaction->load(['customer', 'user', 'details.service', 'tenant']);
         $settings = $this->getReceiptSettings($transaction);

        $phone = preg_replace('/[^0-9]/', '', $transaction->customer->phone ?? '');
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $checkStatusUrl = route('status-checker.index') . '?invoice=' . $transaction->invoice_no;

        $msg = "*" . strtoupper($settings['store_name']) . "*\n";
        $msg .= "_" . $settings['store_tagline'] . "_\n";
        $msg .= $settings['store_address'] . "\n";
        $msg .= "Telp: " . $settings['store_phone'] . "\n";
        $msg .= "================================\n";
        $msg .= "No. Invoice : *" . $transaction->invoice_no . "*\n";
        $msg .= "Tanggal     : " . $transaction->created_at->format('d/m/Y H:i') . "\n";
        $msg .= "Pelanggan   : *" . $transaction->customer->name . "*\n";
        if ($settings['show_cashier_name']) {
            $msg .= "Kasir       : " . $transaction->user->name . "\n";
        }
        if ($settings['show_shelf_location'] && $transaction->shelf_location) {
            $msg .= "Lokasi Rak  : *" . $transaction->shelf_location . "*\n";
        }
        $msg .= "Status      : *" . $transaction->status . "*\n";
        $msg .= "Pembayaran  : *" . $transaction->payment_status . "*\n";
        $msg .= "--------------------------------\n";
        $msg .= "*RINCIAN PESANAN:*\n";

        foreach ($transaction->details as $idx => $detail) {
            $num = $idx + 1;
            $msg .= "{$num}. {$detail->service->name}\n";
            $msg .= "   {$detail->qty} {$detail->service->unit} x Rp " . number_format($detail->price, 0, ',', '.') . " = *Rp " . number_format($detail->subtotal, 0, ',', '.') . "*\n";
        }

        $msg .= "--------------------------------\n";
        $msg .= "Total Tagihan : *Rp " . number_format($transaction->total_price, 0, ',', '.') . "*\n";
        if ($transaction->down_payment > 0) {
            $msg .= "Uang Muka(DP) : Rp " . number_format($transaction->down_payment, 0, ',', '.') . "\n";
            $sisa = $transaction->total_price - $transaction->down_payment;
            $msg .= "Sisa Tagihan  : *Rp " . number_format($sisa, 0, ',', '.') . "*\n";
        }
        $msg .= "Total Bayar   : Rp " . number_format($transaction->paid_amount, 0, ',', '.') . "\n";
        $msg .= "Kembalian     : Rp " . number_format($transaction->change_amount, 0, ',', '.') . "\n";

        if ($settings['show_customer_points']) {
            $msg .= "Poin Reward   : " . ($transaction->customer->points ?? 0) . " Poin\n";
        }

        $msg .= "================================\n";
        $msg .= "🔍 *Cek Status Cucian Realtime:*\n";
        $msg .= $checkStatusUrl . "\n\n";
        $msg .= "_" . $settings['receipt_footer_thanks'] . "_";

        $waUrl = "https://wa.me/{$phone}?text=" . urlencode($msg);

        return redirect()->away($waUrl);
    }
}
