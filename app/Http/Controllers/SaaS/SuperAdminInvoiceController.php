<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\SaasInvoice;
use App\Models\Subscription;
use App\Services\SuperAdminAuditService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SuperAdminInvoiceController extends Controller
{
    public function __construct(
        protected SuperAdminAuditService $audit
    ) {}

    public function index(Request $request)
    {
        $baseQuery = $this->buildQuery($request);

        $paidTotal = (float) (clone $baseQuery)->where('payment_status', 'paid')->sum('amount');
        $pendingTotal = (float) (clone $baseQuery)->where('payment_status', 'pending')->sum('amount');
        $filteredCount = (clone $baseQuery)->count();

        $invoices = $baseQuery->latest()->paginate(20)->withQueryString();
        $plans = Plan::orderBy('price')->get();

        return view('saas.superadmin.invoices', compact(
            'invoices',
            'plans',
            'paidTotal',
            'pendingTotal',
            'filteredCount'
        ));
    }

    /**
     * Konfirmasi lunas manual (transfer bank) secara atomik dan idempotent.
     */
    public function markPaid(Request $request, SaasInvoice $invoice)
    {
        $validated = $request->validate([
            'payment_method' => 'nullable|string|max:50',
            'days' => 'nullable|integer|min:1|max:3650',
            'notes' => 'nullable|string|max:255',
        ]);

        $days = (int) ($validated['days'] ?? 30);
        $paymentMethod = $request->input('payment_method') ?: 'manual_transfer';

        $result = DB::transaction(function () use ($invoice, $days, $paymentMethod, $validated) {
            $lockedInvoice = SaasInvoice::whereKey($invoice->id)
                ->with(['tenant.activeSubscription', 'plan'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedInvoice->payment_status === 'paid') {
                return ['already_paid' => true, 'invoice' => $lockedInvoice];
            }

            $tenant = $lockedInvoice->tenant;
            $plan = $lockedInvoice->plan;

            $expiresAt = Carbon::now()->addDays($days);
            $activeSub = $tenant->activeSubscription;
            if ($activeSub && $activeSub->expires_at && $activeSub->expires_at->isFuture()) {
                $expiresAt = $activeSub->expires_at->copy()->addDays($days);
            }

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

            $lockedInvoice->update([
                'payment_status' => 'paid',
                'paid_at' => Carbon::now(),
                'payment_method' => $paymentMethod,
                'payment_gateway_ref' => 'MANUAL-' . Auth::id() . '-' . date('YmdHis'),
                'notes' => $validated['notes'] ?? 'Dikonfirmasi lunas oleh SuperAdmin',
                'subscription_id' => $subscription->id,
            ]);

            return ['already_paid' => false, 'invoice' => $lockedInvoice, 'expires_at' => $expiresAt];
        });

        if ($result['already_paid']) {
            return back()->with('info', "Invoice {$invoice->invoice_no} sudah berstatus lunas sebelumnya.");
        }

        $this->audit->log(
            'invoice.marked_paid',
            "Konfirmasi lunas manual invoice {$invoice->invoice_no} ({$invoice->tenant->name}).",
            $invoice,
            $invoice->tenant_id,
            [
                'amount' => (float) $invoice->amount,
                'days' => $days,
                'payment_method' => $paymentMethod,
                'notes' => $validated['notes'] ?? null,
            ]
        );

        return back()->with('success', "Invoice {$invoice->invoice_no} berhasil dikonfirmasi lunas dan langganan tenant diaktifkan.");
    }

    /**
     * Tandai invoice pending sebagai gagal.
     */
    public function markFailed(Request $request, SaasInvoice $invoice)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:255',
        ]);

        if ($invoice->payment_status !== 'pending') {
            return back()->with('error', 'Hanya invoice berstatus PENDING yang dapat ditandai gagal.');
        }

        $invoice->update([
            'payment_status' => 'failed',
            'notes' => $validated['notes'] ?? 'Ditandai gagal oleh SuperAdmin',
        ]);

        $this->audit->log(
            'invoice.marked_failed',
            "Menandai invoice {$invoice->invoice_no} sebagai gagal.",
            $invoice,
            $invoice->tenant_id,
            ['notes' => $invoice->notes]
        );

        return back()->with('success', "Invoice {$invoice->invoice_no} ditandai gagal.");
    }

    /**
     * Export CSV riwayat invoice sesuai filter aktif.
     */
    public function export(Request $request): StreamedResponse
    {
        $invoices = $this->buildQuery($request)->latest()->get();

        $this->audit->log(
            'invoice.exported',
            "Export CSV daftar invoice ({$invoices->count()} baris).",
            null,
            null,
            ['count' => $invoices->count(), 'filters' => $request->only(['search', 'status', 'plan_id', 'start_date', 'end_date'])]
        );

        $filename = 'kucira-invoices-' . date('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($invoices) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No Invoice',
                'Tenant',
                'Paket',
                'Nominal',
                'Status',
                'Metode Bayar',
                'Catatan',
                'Dibuat',
                'Lunas',
            ]);

            foreach ($invoices as $inv) {
                fputcsv($handle, [
                    $inv->invoice_no,
                    $inv->tenant?->name ?? '',
                    $inv->plan?->name ?? '',
                    $inv->amount,
                    strtoupper($inv->payment_status),
                    $inv->payment_method ?? '',
                    $inv->notes ?? '',
                    $inv->created_at?->format('Y-m-d H:i:s') ?? '',
                    $inv->paid_at?->format('Y-m-d H:i:s') ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    protected function buildQuery(Request $request): Builder
    {
        $query = SaasInvoice::with(['tenant', 'plan']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_no', 'like', "%{$search}%")
                    ->orWhereHas('tenant', function ($tq) use ($search) {
                        $tq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }

        if ($request->filled('plan_id')) {
            $query->where('plan_id', (int) $request->plan_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        return $query;
    }
}
