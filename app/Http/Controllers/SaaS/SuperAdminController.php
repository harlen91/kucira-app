<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\SaasInvoice;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SuperAdminController extends Controller
{
    /**
     * Dashboard Utama Platform Owner (SaaS Metrics & MRR).
     */
    public function dashboard()
    {
        $totalTenants = Tenant::count();
        $activeTenants = Tenant::where('status', 'active')->count();
        $trialTenants = Tenant::where('status', 'trial')->count();
        $expiredTenants = Tenant::where('status', 'expired')->count();

        // Hitung MRR (Monthly Recurring Revenue) dari active subscriptions yang masih berlaku
        $mrr = Subscription::where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', Carbon::now());
            })
            ->with('plan')
            ->get()
            ->sum(function ($sub) {
                return $sub->plan?->price ?? 0;
            });

        $totalRevenue = SaasInvoice::where('payment_status', 'paid')->sum('amount');
        $recentInvoices = SaasInvoice::with(['tenant', 'plan'])->latest()->take(5)->get();
        $recentTenants = Tenant::with('activeSubscription.plan')->latest()->take(5)->get();

        return view('saas.superadmin.dashboard', compact(
            'totalTenants',
            'activeTenants',
            'trialTenants',
            'expiredTenants',
            'mrr',
            'totalRevenue',
            'recentInvoices',
            'recentTenants'
        ));
    }

    /**
     * Manajemen Seluruh Tenant Laundry.
     */
    public function tenants(Request $request)
    {
        $query = Tenant::with(['activeSubscription.plan', 'users']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $tenants = $query->latest()->paginate(15);
        $plans = Plan::where('is_active', true)->get();

        return view('saas.superadmin.tenants', compact('tenants', 'plans'));
    }

    /**
     * Perpanjang Langganan Tenant Secara Manual (Misal jika bayar transfer manual).
     */
    public function extendSubscription(Request $request, Tenant $tenant)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'days' => 'required|integer|min:1',
        ]);

        $plan = Plan::findOrFail($request->plan_id);
        $days = (int)$request->days;

        DB::transaction(function () use ($tenant, $plan, $days) {
            $expiresAt = Carbon::now()->addDays($days);
            $activeSub = $tenant->activeSubscription;
            if ($activeSub && $activeSub->expires_at && $activeSub->expires_at->isFuture()) {
                $expiresAt = $activeSub->expires_at->copy()->addDays($days);
            }

            Subscription::where('tenant_id', $tenant->id)
                ->whereIn('status', ['trial', 'active'])
                ->where('plan_id', '!=', $plan->id)
                ->update(['status' => 'expired']);

            Subscription::updateOrCreate(
                ['tenant_id' => $tenant->id, 'plan_id' => $plan->id],
                [
                    'status' => 'active',
                    'starts_at' => Carbon::now(),
                    'expires_at' => $expiresAt,
                    'payment_method' => 'manual_admin',
                ]
            );

            $tenant->update(['status' => 'active', 'trial_ends_at' => null]);
        });

        return back()->with('success', "Berhasil memperpanjang langganan {$tenant->name} selama {$days} hari!");
    }

    /**
     * Toggle Suspend / Active Tenant.
     */
    public function toggleSuspend(Tenant $tenant)
    {
        $newStatus = $tenant->status === 'suspended' ? 'active' : 'suspended';
        $tenant->update(['status' => $newStatus]);

        $msg = $newStatus === 'suspended' ? 'Tenant berhasil di-suspend!' : 'Tenant berhasil diaktifkan kembali!';
        return back()->with('success', $msg);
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

        // Simpan superadmin ID di session untuk tombol "Kembali ke SuperAdmin"
        session(['impersonator_id' => Auth::id()]);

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
                session()->forget('impersonator_id');
                Auth::login($superadmin);
                return redirect()->route('superadmin.dashboard')->with('success', 'Kembali ke sesi Super Administrator.');
            }
        }

        return redirect()->route('dashboard');
    }

    /**
     * Daftar Seluruh Riwayat Pembayaran Invoice SaaS.
     */
    public function invoices()
    {
        $invoices = SaasInvoice::with(['tenant', 'plan'])->latest()->paginate(20);
        return view('saas.superadmin.invoices', compact('invoices'));
    }
}
