<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShiftController extends Controller
{
    public function index()
    {
        $activeShift = Shift::where('user_id', Auth::id())->where('status', 'Open')->first();
        $history = Shift::where('user_id', Auth::id())->where('status', 'Closed')->latest()->take(10)->get();
        return view('shifts.index', compact('activeShift', 'history'));
    }

    public function open(Request $request)
    {
        $request->validate([
            'start_balance' => 'required|numeric|min:0',
        ]);

        $existingShift = Shift::where('user_id', Auth::id())->where('status', 'Open')->first();
        if ($existingShift) {
            return redirect()->route('pos.index')->with('info', 'Shift Anda masih terbuka.');
        }

        Shift::create([
            'user_id' => Auth::id(),
            'start_balance' => $request->start_balance,
            'status' => 'Open',
            'opened_at' => now(),
        ]);

        return redirect()->route('pos.index')->with('success', 'Shift berhasil dibuka. Selamat bertugas!');
    }

    public function showCloseForm()
    {
        $activeShift = Shift::where('user_id', Auth::id())->where('status', 'Open')->first();
        if (!$activeShift) {
            return redirect()->route('shifts.index')->with('error', 'Tidak ada shift aktif.');
        }

        $totalCashSystem = (float) $activeShift->start_balance + $this->calculateShiftCash($activeShift);

        return view('shifts.close', compact('activeShift', 'totalCashSystem'));
    }

    public function close(Request $request)
    {
        $request->validate([
            'end_balance_actual' => 'required|numeric|min:0',
        ]);

        $activeShift = Shift::where('user_id', Auth::id())->where('status', 'Open')->first();
        if (!$activeShift) {
            return redirect()->route('shifts.index')->with('error', 'Tidak ada shift aktif.');
        }

        $systemBalance = (float) $activeShift->start_balance + $this->calculateShiftCash($activeShift);

        $activeShift->update([
            'end_balance_system' => $systemBalance,
            'end_balance_actual' => $request->end_balance_actual,
            'status' => 'Closed',
            'closed_at' => now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Shift berhasil ditutup. Laporan tersimpan.');
    }

    /**
     * Hitung kas bersih yang masuk selama shift (paid_amount dikurangi change_amount).
     */
    private function calculateShiftCash(Shift $shift): float
    {
        return (float) Transaction::where('user_id', $shift->user_id)
            ->where('created_at', '>=', $shift->opened_at)
            ->get(['paid_amount', 'change_amount'])
            ->sum(fn ($trx) => max(0, (float) $trx->paid_amount - (float) $trx->change_amount));
    }
}
