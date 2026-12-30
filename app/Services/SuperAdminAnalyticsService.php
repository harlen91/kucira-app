<?php

namespace App\Services;

use App\Models\SaasInvoice;
use App\Models\Subscription;
use App\Models\Tenant;
use Carbon\Carbon;

class SuperAdminAnalyticsService
{
    /**
     * Kumpulkan seluruh metrik KPI, dataset grafik 6 bulan, dan antrean tindak lanjut.
     * Dirancang portabel untuk SQLite (test) maupun MySQL/MariaDB (cPanel).
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(): array
    {
        $now = Carbon::now();

        $totalTenants = Tenant::count();
        $activeTenants = Tenant::where('status', 'active')->count();
        $trialTenants = Tenant::where('status', 'trial')->count();
        $expiredTenants = Tenant::where('status', 'expired')->count();
        $suspendedTenants = Tenant::where('status', 'suspended')->count();

        // Hitung MRR dari subscription aktif yang belum kadaluarsa & tenant tidak di-suspend
        $activeSubscriptions = Subscription::where('status', 'active')
            ->where(function ($q) use ($now) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', $now);
            })
            ->whereHas('tenant', function ($q) {
                $q->where('status', '!=', 'suspended');
            })
            ->with('plan')
            ->get();

        $mrr = (float) $activeSubscriptions->sum(fn ($sub) => $sub->plan?->price ?? 0);
        $arr = $mrr * 12;

        $totalRevenue = (float) SaasInvoice::where('payment_status', 'paid')->sum('amount');

        $startOfThisMonth = $now->copy()->startOfMonth();
        $startOfLastMonth = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $endOfLastMonth = $now->copy()->subMonthNoOverflow()->endOfMonth();

        $revenueThisMonth = (float) SaasInvoice::where('payment_status', 'paid')
            ->whereNotNull('paid_at')
            ->where('paid_at', '>=', $startOfThisMonth)
            ->sum('amount');

        $revenueLastMonth = (float) SaasInvoice::where('payment_status', 'paid')
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [$startOfLastMonth, $endOfLastMonth])
            ->sum('amount');

        $revenueGrowthPct = null;
        if ($revenueLastMonth > 0) {
            $revenueGrowthPct = round((($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100, 1);
        } elseif ($revenueThisMonth > 0) {
            $revenueGrowthPct = 100.0;
        }

        $pendingInvoicesQuery = SaasInvoice::where('payment_status', 'pending');
        $pendingInvoicesCount = (clone $pendingInvoicesQuery)->count();
        $pendingInvoicesAmount = (float) (clone $pendingInvoicesQuery)->sum('amount');

        // Conversion rate: persen tenant yang pernah bayar lunas atau sedang active
        $paidTenantIds = SaasInvoice::where('payment_status', 'paid')
            ->distinct()
            ->pluck('tenant_id')
            ->all();
        $activeTenantIds = Tenant::where('status', 'active')
            ->pluck('id')
            ->all();
        $convertedCount = count(array_unique(array_merge($paidTenantIds, $activeTenantIds)));
        $conversionRate = $totalTenants > 0 ? round(($convertedCount / $totalTenants) * 100, 1) : 0.0;

        // Grafik tren 6 bulan terakhir (bucketing di PHP agar portabel SQLite & MySQL)
        $windowStart = $now->copy()->subMonthsNoOverflow(5)->startOfMonth();

        $paidInvoicesInWindow = SaasInvoice::where('payment_status', 'paid')
            ->whereNotNull('paid_at')
            ->where('paid_at', '>=', $windowStart)
            ->get(['amount', 'paid_at']);

        $newTenantsInWindow = Tenant::where('created_at', '>=', $windowStart)
            ->get(['created_at']);

        $revenueChartLabels = [];
        $revenueChartData = [];
        $tenantGrowthData = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = $now->copy()->subMonthsNoOverflow($i);
            $monthKey = $month->format('Y-m');
            $revenueChartLabels[] = $month->translatedFormat('M Y');

            $monthSum = $paidInvoicesInWindow
                ->filter(fn ($inv) => $inv->paid_at && $inv->paid_at->format('Y-m') === $monthKey)
                ->sum('amount');
            $revenueChartData[] = (float) $monthSum;

            $monthTenants = $newTenantsInWindow
                ->filter(fn ($t) => $t->created_at && $t->created_at->format('Y-m') === $monthKey)
                ->count();
            $tenantGrowthData[] = $monthTenants;
        }

        // Distribusi tenant aktif/trial per paket
        $allOperationalTenants = Tenant::with('activeSubscription.plan')
            ->whereIn('status', ['trial', 'active'])
            ->get();

        $planBuckets = [];
        foreach ($allOperationalTenants as $t) {
            $planName = $t->activeSubscription?->plan?->name ?? 'Tanpa Paket';
            $planBuckets[$planName] = ($planBuckets[$planName] ?? 0) + 1;
        }
        arsort($planBuckets);
        $planDistributionLabels = array_keys($planBuckets);
        $planDistributionCounts = array_values($planBuckets);

        // Antrean tindak lanjut jatuh tempo <= 7 hari
        $expiringSoonTenants = $allOperationalTenants
            ->filter(fn (Tenant $t) => $t->isSubscriptionActive() && $t->getRemainingDays() <= 7)
            ->sortBy(fn (Tenant $t) => $t->getRemainingDays())
            ->values();

        $recentInvoices = SaasInvoice::with(['tenant', 'plan'])->latest()->take(6)->get();
        $recentTenants = Tenant::with('activeSubscription.plan')->latest()->take(6)->get();

        return compact(
            'totalTenants',
            'activeTenants',
            'trialTenants',
            'expiredTenants',
            'suspendedTenants',
            'mrr',
            'arr',
            'totalRevenue',
            'revenueThisMonth',
            'revenueLastMonth',
            'revenueGrowthPct',
            'pendingInvoicesCount',
            'pendingInvoicesAmount',
            'conversionRate',
            'revenueChartLabels',
            'revenueChartData',
            'tenantGrowthData',
            'planDistributionLabels',
            'planDistributionCounts',
            'expiringSoonTenants',
            'recentInvoices',
            'recentTenants'
        );
    }
}
