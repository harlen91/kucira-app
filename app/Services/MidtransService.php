<?php

namespace App\Services;

use App\Models\SaasInvoice;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected string $serverKey;
    protected string $clientKey;
    protected bool $isProduction;
    protected string $snapUrl;

    public function __construct()
    {
        $this->serverKey = (string) config('services.midtrans.server_key', '');
        $this->clientKey = (string) config('services.midtrans.client_key', '');
        $this->isProduction = (bool) config('services.midtrans.is_production', false);
        $this->snapUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    /**
     * Membuat Snap Token untuk pembayaran invoice SaaS.
     */
    public function createSnapToken(SaasInvoice $invoice): string
    {
        $isLive = app()->isProduction() || $this->isProduction;

        if ($this->serverKey === '') {
            if ($isLive) {
                Log::error('Midtrans server key is not configured in production.');
                throw new \RuntimeException('Gagal membuat transaksi pembayaran Midtrans. Silakan coba lagi.');
            }

            return 'MOCK_SNAP_' . strtoupper(substr(md5($invoice->invoice_no), 0, 16));
        }

        $tenant = $invoice->tenant;
        $plan = $invoice->plan;

        $params = [
            'transaction_details' => [
                'order_id' => $invoice->invoice_no,
                'gross_amount' => (int) $invoice->amount,
            ],
            'customer_details' => [
                'first_name' => $tenant->name,
                'email' => $tenant->email ?? 'owner@' . $tenant->slug . '.com',
                'phone' => $tenant->phone ?? '08123456789',
            ],
            'item_details' => [
                [
                    'id' => 'PLAN-' . $plan->id,
                    'price' => (int) $invoice->amount,
                    'quantity' => 1,
                    'name' => 'Langganan ' . $plan->name,
                ]
            ],
        ];

        try {
            $response = Http::timeout(15)
                ->connectTimeout(5)
                ->withBasicAuth($this->serverKey, '')
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post($this->snapUrl, $params);

            if ($response->successful()) {
                $token = $response->json('token');
                if (is_string($token) && $token !== '') {
                    return $token;
                }
            }

            Log::error('Midtrans Snap API error', [
                'invoice_no' => $invoice->invoice_no,
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Midtrans connection error', [
                'invoice_no' => $invoice->invoice_no,
                'error' => $e->getMessage(),
            ]);
        }

        if ($isLive) {
            throw new \RuntimeException('Gagal membuat transaksi pembayaran Midtrans. Silakan coba lagi.');
        }

        // Mock token fallback hanya untuk local/testing tanpa sandbox credentials
        return 'MOCK_SNAP_' . strtoupper(substr(md5($invoice->invoice_no), 0, 16));
    }
}
