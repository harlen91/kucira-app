<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\SaasInvoice;
use App\Models\Subscription;
use App\Services\MidtransService;
use App\Tenant\TenantContext;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    protected MidtransService $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    /**
     * Tampilkan halaman Billing & Langganan Tenant.
     */
    public function index()
    {
        $tenant = TenantContext::get();
        if (!$tenant) {
            return redirect()->route('dashboard');
        }

        $currentPlan = $tenant->getCurrentPlan();
        $activeSubscription = $tenant->activeSubscription;
        $plans = Plan::where('is_active', true)->where('slug', '!=', 'trial')->get();
        $invoices = $tenant->invoices()->with('plan')->latest()->take(10)->get();

        $monthlyTransactionsCount = $tenant->transactions()
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        $usersCount = $tenant->users()->count();

        return view('saas.subscription.index', compact(
            'tenant',
            'currentPlan',
            'activeSubscription',
            'plans',
            'invoices',
            'monthlyTransactionsCount',
            'usersCount'
        ));
    }

    /**
     * Halaman Lock / Renewal khusus jika masa aktif habis.
     */
    public function renew()
    {
        $tenant = TenantContext::get();
        if (!$tenant) {
            return redirect()->route('dashboard');
        }

        // Jika ternyata masih aktif, kembali ke dashboard
        if ($tenant->isSubscriptionActive()) {
            return redirect()->route('dashboard');
        }

        $plans = Plan::where('is_active', true)->where('slug', '!=', 'trial')->get();
        $invoices = $tenant->invoices()->where('payment_status', 'pending')->latest()->first();

        return view('saas.subscription.renew', compact('tenant', 'plans', 'invoices'));
    }

    /**
     * Proses Checkout Pemilihan / Upgrade Paket Langganan.
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $tenant = TenantContext::get();
        if (!$tenant) {
            abort(403, 'Akun tidak terhubung dengan tenant.');
        }

        $plan = Plan::findOrFail($request->plan_id);

        DB::beginTransaction();
        try {
            $invoiceNo = 'INV-SAAS-' . date('YmdHis') . '-' . rand(100, 999);

            $invoice = SaasInvoice::create([
                'invoice_no' => $invoiceNo,
                'tenant_id' => $tenant->id,
                'subscription_id' => $tenant->activeSubscription?->id,
                'plan_id' => $plan->id,
                'amount' => $plan->price,
                'payment_status' => 'pending',
            ]);

            // Dapatkan Snap Token dari Midtrans
            $snapToken = $this->midtransService->createSnapToken($invoice);
            $invoice->update(['snap_token' => $snapToken]);

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'invoice_no' => $invoice->invoice_no,
                    'snap_token' => $snapToken,
                    'amount' => $invoice->amount,
                    'redirect_url' => route('subscription.pay', $invoice->id)
                ]);
            }

            return redirect()->route('subscription.pay', $invoice->id);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Subscription checkout failed', [
                'tenant_id' => $tenant->id,
                'plan_id' => $plan->id,
                'error' => $e->getMessage(),
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memproses checkout langganan. Silakan coba lagi.',
                ], 500);
            }

            return back()->with('error', 'Gagal memproses checkout langganan. Silakan coba lagi.');
        }
    }

    /**
     * Halaman Pembayaran / Payment Gate.
     */
    public function pay(SaasInvoice $invoice)
    {
        $tenant = TenantContext::get();
        if (!$tenant || $invoice->tenant_id !== $tenant->id) {
            abort(403);
        }

        $clientKey = (string) config('services.midtrans.client_key', '');
        $isProduction = (bool) config('services.midtrans.is_production', false);
        $canSimulate = !app()->isProduction() && !$isProduction;

        return view('saas.subscription.pay', compact('invoice', 'clientKey', 'isProduction', 'canSimulate'));
    }

    /**
     * Simulasi Pembayaran Berhasil (Hanya untuk local/testing tanpa produksi Midtrans).
     */
    public function simulateSuccess(SaasInvoice $invoice)
    {
        if (app()->isProduction() || config('services.midtrans.is_production')) {
            abort(403, 'Simulasi pembayaran tidak tersedia di mode produksi.');
        }

        $tenant = TenantContext::get();
        if (!$tenant || $invoice->tenant_id !== $tenant->id) {
            abort(403);
        }

        try {
            $result = DB::transaction(function () use ($invoice) {
                $lockedInvoice = SaasInvoice::whereKey($invoice->id)->lockForUpdate()->firstOrFail();

                if ($lockedInvoice->payment_status === 'paid') {
                    return ['already_paid' => true, 'invoice' => $lockedInvoice];
                }

                [, $expiresAt] = $this->activateSubscriptionForInvoice(
                    $lockedInvoice,
                    'midtrans_qris',
                    'SIMULATED-' . Str::random(10)
                );

                return ['already_paid' => false, 'invoice' => $lockedInvoice, 'expires_at' => $expiresAt];
            });

            if ($result['already_paid']) {
                return redirect()->route('dashboard')
                    ->with('info', 'Invoice ini sudah lunas sebelumnya.');
            }

            $plan = $result['invoice']->plan;
            $expiresAt = $result['expires_at'];

            return redirect()->route('dashboard')
                ->with('success', 'Pembayaran berhasil! Paket ' . $plan->name . ' telah aktif hingga ' . $expiresAt->format('d M Y') . '.');

        } catch (\Throwable $e) {
            Log::error('Subscription simulation failed', [
                'invoice_id' => $invoice->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('subscription.index')->with('error', 'Gagal aktivasi langganan. Silakan coba lagi.');
        }
    }

    /**
     * Webhook Midtrans HTTP Notification.
     */
    public function webhook(Request $request)
    {
        $serverKey = (string) config('services.midtrans.server_key', '');
        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signatureKey = (string) $request->input('signature_key', '');

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        if ($serverKey === '' || $signatureKey === '' || !hash_equals($expectedSignature, $signatureKey)) {
            Log::warning('Midtrans webhook signature mismatch', ['order_id' => $orderId]);
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 403);
        }

        $transactionStatus = (string) $request->input('transaction_status', '');
        $fraudStatus = (string) $request->input('fraud_status', '');

        return DB::transaction(function () use ($request, $orderId, $grossAmount, $transactionStatus, $fraudStatus) {
            $invoice = SaasInvoice::where('invoice_no', $orderId)->lockForUpdate()->first();
            if (!$invoice) {
                return response()->json(['status' => 'ignored', 'message' => 'Invoice not found'], 404);
            }

            if ($invoice->payment_status === 'paid') {
                return response()->json(['status' => 'already_processed']);
            }

            if ((int) round((float) $grossAmount) !== (int) round((float) $invoice->amount)) {
                Log::warning('Midtrans webhook gross amount mismatch', [
                    'order_id' => $orderId,
                    'expected' => $invoice->amount,
                    'received' => $grossAmount,
                ]);
                return response()->json(['status' => 'error', 'message' => 'Gross amount mismatch'], 400);
            }

            if ($transactionStatus === 'capture' || $transactionStatus === 'settlement') {
                if ($fraudStatus === 'accept' || $fraudStatus === '') {
                    $this->activateSubscriptionForInvoice(
                        $invoice,
                        (string) $request->input('payment_type', 'midtrans'),
                        $request->input('transaction_id')
                    );
                }
            } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'], true)) {
                if ($invoice->payment_status === 'pending') {
                    $invoice->update(['payment_status' => 'failed']);
                }
            }

            return response()->json(['status' => 'success']);
        });
    }

    /**
     * Aktivasi / perpanjangan langganan tenant dari invoice yang lunas.
     * Harus dipanggil di dalam database transaction.
     */
    private function activateSubscriptionForInvoice(SaasInvoice $invoice, string $paymentMethod, ?string $gatewayRef): array
    {
        $tenant = $invoice->tenant;
        $plan = $invoice->plan;

        $expiresAt = Carbon::now()->addMonth();
        $activeSub = $tenant->activeSubscription;
        if ($activeSub && $activeSub->expires_at && $activeSub->expires_at->isFuture()) {
            $expiresAt = $activeSub->expires_at->copy()->addMonth();
        }

        // Pastikan hanya ada satu subscription aktif/trial per tenant agar MRR tidak double-count
        Subscription::where('tenant_id', $tenant->id)
            ->whereIn('status', ['trial', 'active'])
            ->where('plan_id', '!=', $plan->id)
            ->update(['status' => 'expired']);

        $subscription = Subscription::updateOrCreate(
            ['tenant_id' => $tenant->id, 'plan_id' => $plan->id],
            [
                'status' => 'active',
                'starts_at' => Carbon::now(),
                'expires_at' => $expiresAt,
                'payment_method' => $paymentMethod,
            ]
        );

        $tenant->update([
            'status' => 'active',
            'trial_ends_at' => null,
        ]);

        $invoice->update([
            'payment_status' => 'paid',
            'paid_at' => Carbon::now(),
            'payment_gateway_ref' => $gatewayRef,
            'subscription_id' => $subscription->id,
        ]);

        return [$subscription, $expiresAt];
    }
}
