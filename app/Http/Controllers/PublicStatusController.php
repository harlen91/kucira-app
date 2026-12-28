<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class PublicStatusController extends Controller
{
    public function index()
    {
        return view('public.status-checker');
    }

    public function check(Request $request)
    {
        $request->validate([
            'invoice_no' => 'required|string',
        ]);

        $transaction = Transaction::with(['customer', 'details.service'])
            ->where('invoice_no', $request->invoice_no)
            ->first();

        if (!$transaction) {
            return back()->with('error', 'Nomor Invoice tidak ditemukan. Pastikan nomor yang Anda masukkan benar.');
        }

        return view('public.status-checker', compact('transaction'));
    }
}
