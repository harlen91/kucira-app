<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('customer', 'user')->latest()->paginate(20);
        return view('transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('customer', 'user', 'details.service');
        return view('transactions.show', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'status' => 'required|in:Antrean,Proses,Selesai,Diambil',
            'payment_status' => 'required|in:Lunas,DP (Sebagian),Belum Lunas',
            'shelf_location' => 'nullable|string|max:50',
        ]);

        $data = $request->only('status', 'payment_status', 'shelf_location');

        // Jika status diubah ke Selesai tetapi lokasi rak kosong, beri peringatan (jika diinginkan, tapi di sini kita buat opsional sesuai request simple)
        $transaction->update($data);

        return back()->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function payFull(Transaction $transaction)
    {
        $transaction->update([
            'payment_status' => 'Lunas',
            'paid_amount' => $transaction->total_price,
            'change_amount' => 0,
            'down_payment' => 0, // Reset DP info because it's now full
        ]);

        return back()->with('success', 'Pembayaran telah dilunasi!');
    }
}
