<?php

namespace App\Http\Middleware;

use App\Tenant\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscriptionIsActive
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        // SuperAdmin bypass pemeriksaan langganan
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        $tenant = TenantContext::get();
        if ($tenant && !$tenant->isSubscriptionActive()) {
            // Rute yang diizinkan saat expired (halaman perpanjangan, checkout, logout)
            $allowedRoutes = [
                'subscription.renew',
                'subscription.index',
                'subscription.checkout',
                'subscription.webhook',
                'logout',
            ];

            if (!in_array($request->route()?->getName(), $allowedRoutes)) {
                return redirect()->route('subscription.renew')
                    ->with('warning', 'Masa aktif langganan / trial paket Anda telah berakhir. Silakan pilih paket untuk melanjutkan akses.');
            }
        }

        return $next($request);
    }
}
