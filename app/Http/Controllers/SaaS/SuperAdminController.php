<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\Customer;
use App\Models\Plan;
use App\Models\SaasInvoice;
use App\Models\Service;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\Transaction;
use App\Models\User;
use App\Services\SuperAdminAnalyticsService;
use App\Services\SuperAdminAuditService;
use App\Services\TenantProvisioningService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SuperAdminController extends Controller
{
    public function __construct(
        protected SuperAdminAnalyticsService $analytics,
        protected TenantProvisioningService $provisioning,
        protected SuperAdminAuditService $audit
    ) {}

    /**
     * Dashboard Utama Platform Owner (SaaS Analytics & Charts).
     */
    public function dashboard()
    {
        return view('saas.superadmin.dashboard', $this->analytics->getDashboardData());
    }

    /**
     * Manajemen Seluruh Tenant Laundry.
     */
    public function tenants(Request $request)
    {
        $query = $this->buildTenantsQuery($request);

        if ($request->boolean('expiring')) {
            $expiringIds = $this->getExpiringSoonTenantIds();
            $query->whereIn('id', empty($expiringIds) ? [0] : $expiringIds);
        }

        $tenants = $query->latest()->paginate(15)->withQueryString();
        $plans = Plan::orderBy('price')->get();

        return view('saas.superadmin.tenants', compact('tenants', 'plans'));
    }

    /**
     * Export CSV daftar tenant sesuai filter aktif.
     */
    public function exportTenants(Request $request): StreamedResponse
    {
        $query = $this->buildTenantsQuery($request);

        if ($request->boolean('expiring')) {
            $expiringIds = $this->getExpiringSoonTenantIds();
            $query->whereIn('id', empty($expiringIds) ? [0] : $expiringIds);
        }

        $tenants = $query->latest()->get();

        $this->audit->log(
            'tenant.exported',
            "Export CSV daftar tenant ({$tenants->count()} baris).",
            null,
            null,
            ['count' => $tenants->count(), 'filters' => $request->only(['search', 'status', 'plan_id', 'expiring'])]
        );

        $filename = 'kucira-tenants-' . date('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($tenants) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel langsung membaca karakter UTF-8 dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID',
                'Nama Laundry',
                'Slug',
                'Email',
                'Telepon',
                'Paket Aktif',
                'Status',
                'Sisa Hari',
                'Jumlah User',
                'Jumlah Transaksi',
                'Terdaftar',
            ]);

            foreach ($tenants as $t) {
                fputcsv($handle, [
                    $t->id,
                    $t->name,
                    $t->slug,
                    $t->email ?? '',
                    $t->phone ?? '',
                    $t->activeSubscription?->plan?->name ?? 'Trial',
                    strtoupper($t->status),
                    $t->getRemainingDays(),
                    $t->users_count,
                    $t->transactions_count,
                    $t->created_at?->format('Y-m-d H:i:s') ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Tambah Tenant Manual (Assisted Onboarding oleh Super Admin).
     */
    public function storeTenant(Request $request)
    {
        $validated = $request->validate([
            'laundry_name' => 'required|string|max:100',
            'owner_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email|unique:tenants,email|max:150',
            'phone' => 'required|string|max:25',
            'password' => 'required|string|min:6',
            'address' => 'nullable|string|max:500',
            'plan_id' => 'nullable|exists:plans,id',
            'days' => 'required|integer|min:1|max:3650',
            'mark_email_verified' => 'nullable|boolean',
            'record_invoice' => 'nullable|boolean',
            'invoice_amount' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string|max:50',
            'payment_notes' => 'nullable|string|max:255',
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        $plan = !empty($validated['plan_id'])
            ? Plan::find($validated['plan_id'])
            : Plan::where('slug', 'trial')->first();

        $result = DB::transaction(function () use ($request, $validated, $plan) {
            return $this->provisioning->provision([
                'laundry_name' => $validated['laundry_name'],
                'owner_name' => $validated['owner_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => $validated['password'],
                'address' => $validated['address'] ?? null,
                'plan' => $plan,
                'days' => (int) $validated['days'],
                'mark_email_verified' => $request->boolean('mark_email_verified'),
                'record_invoice' => $request->boolean('record_invoice'),
                'invoice_amount' => $validated['invoice_amount'] ?? null,
                'payment_method' => $validated['payment_method'] ?? 'manual_transfer',
                'payment_notes' => $validated['payment_notes'] ?? null,
                'admin_notes' => $validated['admin_notes'] ?? null,
            ]);
        });

        $tenant = $result['tenant'];
        $invoice = $result['invoice'];

        $this->audit->log(
            'tenant.created',
            "Membuat tenant baru secara manual: {$tenant->name}.",
            $tenant,
            $tenant->id,
            [
                'plan' => $plan?->slug,
                'days' => (int) $validated['days'],
                'email_verified' => $request->boolean('mark_email_verified'),
                'invoice_no' => $invoice?->invoice_no,
            ]
        );

        return redirect()
            ->route('superadmin.tenants.show', $tenant->id)
            ->with('success', "Tenant {$tenant->name} berhasil dibuat dan siap digunakan.");
    }

    /**
     * Halaman Detail Tenant 360 derajat.
     */
    public function showTenant(Tenant $tenant)
    {
        $tenant->load([
            'activeSubscription.plan',
            'users' => fn ($q) => $q->orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")->orderBy('name'),
            'subscriptions' => fn ($q) => $q->with('plan')->latest(),
            'invoices' => fn ($q) => $q->with('plan')->latest(),
        ]);

        $currentPlan = $tenant->getCurrentPlan();
        $plans = Plan::orderBy('price')->get();

        $monthlyTransactionsCount = Transaction::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        $totalTransactionsCount = Transaction::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->count();

        $customersCount = Customer::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->count();

        $servicesCount = Service::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->count();

        $usersCount = $tenant->users->count();

        $auditLogs = AdminAuditLog::with('admin')
            ->where('tenant_id', $tenant->id)
            ->latest('created_at')
            ->take(20)
            ->get();

        return view('saas.superadmin.tenant-show', compact(
            'tenant',
            'currentPlan',
            'plans',
            'monthlyTransactionsCount',
            'totalTransactionsCount',
            'customersCount',
            'servicesCount',
            'usersCount',
            'auditLogs'
        ));
    }

    /**
     * Update profil & catatan internal CRM tenant.
     */
    public function updateTenant(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:25',
            'address' => 'nullable|string|max:500',
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        $tenant->fill($validated);
        $dirtyFields = array_keys($tenant->getDirty());
        $tenant->save();

        $this->audit->log(
            'tenant.updated',
            "Memperbarui profil/catatan tenant {$tenant->name}.",
            $tenant,
            $tenant->id,
            ['changed_fields' => $dirtyFields]
        );

        return back()->with('success', "Profil tenant {$tenant->name} berhasil diperbarui.");
    }

    /**
     * Perpanjang Langganan Tenant Secara Manual (opsional catat sebagai Invoice Lunas).
     */
    public function extendSubscription(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'days' => 'required|integer|min:1|max:3650',
            'record_invoice' => 'nullable|boolean',
            'invoice_amount' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string|max:50',
            'payment_notes' => 'nullable|string|max:255',
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);
        $days = (int) $validated['days'];
        $recordInvoice = $request->boolean('record_invoice');
        $paymentMethod = $request->input('payment_method') ?: 'manual_transfer';

        $createdInvoice = DB::transaction(function () use ($request, $validated, $tenant, $plan, $days, $recordInvoice, $paymentMethod) {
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
                    'payment_method' => $recordInvoice ? $paymentMethod : 'manual_admin',
                ]
            );

            $tenant->update(['status' => 'active', 'trial_ends_at' => null]);

            if ($recordInvoice) {
                $amount = $request->filled('invoice_amount')
                    ? (float) $validated['invoice_amount']
                    : (float) $plan->price;

                return SaasInvoice::create([
                    'invoice_no' => 'INV-SAAS-MAN-' . date('YmdHis') . '-' . random_int(100, 999),
                    'tenant_id' => $tenant->id,
                    'subscription_id' => $subscription->id,
                    'plan_id' => $plan->id,
                    'amount' => $amount,
                    'payment_status' => 'paid',
                    'payment_method' => $paymentMethod,
                    'notes' => $validated['payment_notes'] ?? 'Perpanjangan manual oleh SuperAdmin',
                    'paid_at' => Carbon::now(),
                ]);
            }

            return null;
        });

        $this->audit->log(
            'tenant.extended',
            "Memperpanjang langganan {$tenant->name} ({$plan->name}) selama {$days} hari.",
            $tenant,
            $tenant->id,
            [
                'plan' => $plan->slug,
                'days' => $days,
                'record_invoice' => $recordInvoice,
                'invoice_no' => $createdInvoice?->invoice_no,
                'invoice_amount' => $createdInvoice ? (float) $createdInvoice->amount : null,
            ]
        );

        $msg = "Berhasil memperpanjang langganan {$tenant->name} selama {$days} hari!";
        if ($createdInvoice) {
            $msg .= " Invoice {$createdInvoice->invoice_no} telah dicatat lunas.";
        }

        return back()->with('success', $msg);
    }

    /**
     * Toggle Suspend / Aktifkan kembali sesuai status operasional aktual tenant.
     */
    public function toggleSuspend(Tenant $tenant)
    {
        if ($tenant->status === 'suspended') {
            $newStatus = $tenant->resolveOperationalStatus();
            $action = 'tenant.unsuspended';
            $msg = "Tenant berhasil diaktifkan kembali dengan status " . strtoupper($newStatus) . '.';
        } else {
            $newStatus = 'suspended';
            $action = 'tenant.suspended';
            $msg = 'Tenant berhasil di-suspend!';
        }

        $previousStatus = $tenant->status;
        $tenant->update(['status' => $newStatus]);

        $this->audit->log(
            $action,
            "Mengubah status {$tenant->name}: {$previousStatus} -> {$newStatus}.",
            $tenant,
            $tenant->id,
            ['from' => $previousStatus, 'to' => $newStatus]
        );

        return back()->with('success', $msg);
    }

    /**
     * Verifikasi manual email user milik tenant.
     */
    public function verifyUserEmail(Tenant $tenant, User $user)
    {
        if ($user->tenant_id !== $tenant->id) {
            abort(404);
        }

        if ($user->hasVerifiedEmail()) {
            return back()->with('info', "Email {$user->email} sudah terverifikasi sebelumnya.");
        }

        $user->forceFill(['email_verified_at' => Carbon::now()])->save();

        $this->audit->log(
            'tenant.owner_verified',
            "Verifikasi manual email {$user->email} untuk tenant {$tenant->name}.",
            $user,
            $tenant->id,
            ['email' => $user->email]
        );

        return back()->with('success', "Email {$user->email} berhasil diverifikasi secara manual.");
    }

    /**
     * Kirim ulang email verifikasi ke user milik tenant.
     */
    public function resendUserVerification(Tenant $tenant, User $user)
    {
        if ($user->tenant_id !== $tenant->id) {
            abort(404);
        }

        if ($user->hasVerifiedEmail()) {
            return back()->with('info', "Email {$user->email} sudah terverifikasi.");
        }

        try {
            $user->sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            Log::error('SuperAdmin resend verification email failed', [
                'tenant_id' => $tenant->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Gagal mengirim email verifikasi. Periksa konfigurasi SMTP.');
        }

        $this->audit->log(
            'tenant.verification_resent',
            "Mengirim ulang email verifikasi ke {$user->email} ({$tenant->name}).",
            $user,
            $tenant->id,
            ['email' => $user->email]
        );

        return back()->with('success', "Email verifikasi berhasil dikirim ulang ke {$user->email}.");
    }

    /**
     * Login Sebagai Tenant Owner (Impersonate untuk troubleshooting).
     */
    public function impersonate(Tenant $tenant)
    {
        $owner = $tenant->users()->where('role', 'admin')->first() ?? $tenant->users()->first();
        if (!$owner) {
            return back()->with('error', 'Tidak ditemukan akun owner untuk tenant ini.');
        }

        $adminId = Auth::id();
        $this->audit->log(
            'tenant.impersonated',
            "Memulai impersonate ke {$tenant->name} sebagai {$owner->email}.",
            $tenant,
            $tenant->id,
            ['target_user_id' => $owner->id, 'target_email' => $owner->email],
            $adminId
        );

        session(['impersonator_id' => $adminId]);
        Auth::login($owner);

        return redirect()->route('dashboard')
            ->with('info', "Anda sedang login sebagai {$tenant->name} ({$owner->name}) dalam mode Impersonate.");
    }

    /**
     * Keluar dari mode Impersonate dan kembali ke SuperAdmin.
     */
    public function stopImpersonate()
    {
        $superadminId = session('impersonator_id');
        if ($superadminId) {
            $superadmin = User::find($superadminId);
            if ($superadmin && $superadmin->isSuperAdmin()) {
                $currentUser = Auth::user();
                $tenantId = $currentUser?->tenant_id;

                session()->forget('impersonator_id');
                Auth::login($superadmin);

                $this->audit->log(
                    'tenant.impersonate_stopped',
                    "Mengakhiri mode impersonate dari tenant ID {$tenantId}.",
                    null,
                    $tenantId,
                    ['impersonated_user_id' => $currentUser?->id],
                    $superadmin->id
                );

                return redirect()->route('superadmin.dashboard')->with('success', 'Kembali ke sesi Super Administrator.');
            }
        }

        return redirect()->route('dashboard');
    }

    protected function buildTenantsQuery(Request $request): Builder
    {
        $query = Tenant::with(['activeSubscription.plan', 'users'])
            ->withCount(['users', 'transactions']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('plan_id')) {
            $planId = (int) $request->plan_id;
            $query->whereHas('activeSubscription', function ($q) use ($planId) {
                $q->where('plan_id', $planId);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    /**
     * @return array<int, int>
     */
    protected function getExpiringSoonTenantIds(): array
    {
        return Tenant::with('activeSubscription')
            ->whereIn('status', ['trial', 'active'])
            ->get()
            ->filter(fn (Tenant $t) => $t->isSubscriptionActive() && $t->getRemainingDays() <= 7)
            ->pluck('id')
            ->all();
    }
}
