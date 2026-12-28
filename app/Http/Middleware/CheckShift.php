<?php

namespace App\Http\Middleware;

use App\Models\Shift;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckShift
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $activeShift = Shift::where('user_id', Auth::id())
                ->where('status', 'Open')
                ->exists();

            if (!$activeShift) {
                return redirect()->route('shifts.index')
                    ->with('error', 'Akses Diblokir! Anda harus melakukan BUKA KAS (Mulai Shift) sebelum bisa bertransaksi.');
            }
        }

        return $next($request);
    }
}
