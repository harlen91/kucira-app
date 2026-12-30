<?php

namespace App\Http\Middleware;

use App\Models\Announcement;
use App\Models\Tenant;
use App\Tenant\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenant
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->tenant_id) {
                $tenant = Tenant::with('activeSubscription.plan')->find($user->tenant_id);
                if ($tenant) {
                    TenantContext::set($tenant);
                    View::share('currentTenant', $tenant);
                    View::share('currentPlan', $tenant->getCurrentPlan());
                    View::share('isSubscriptionActive', $tenant->isSubscriptionActive());
                    View::share('remainingTrialDays', $tenant->getRemainingDays());

                    if (!$user->isSuperAdmin()) {
                        $activeAnnouncements = collect();
                        try {
                            if (Schema::hasTable('announcements')) {
                                $activeAnnouncements = Announcement::activeForTenant($tenant, $user)->get();
                            }
                        } catch (\Throwable) {
                            $activeAnnouncements = collect();
                        }
                        View::share('activeAnnouncements', $activeAnnouncements);
                    }
                }
            }
        }

        return $next($request);
    }

    /**
     * Handle tasks after the response has been sent to the browser.
     */
    public function terminate(Request $request, Response $response): void
    {
        TenantContext::clear();
    }
}
