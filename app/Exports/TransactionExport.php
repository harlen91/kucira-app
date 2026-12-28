<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransactionExport implements FromCollection, WithHeadings, WithMapping
{
    protected $start_date;
    protected $end_date;

    public function __construct($start_date, $end_date)
    {
        $this->start_date = $start_date;
        $this->end_date = $end_date;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Transaction::with(['customer', 'user'])
            ->whereDate('created_at', '>=', $this->start_date)
            ->whereDate('created_at', '<=', $this->end_date)
            ->get();
    }

    public function headings(): array
    {
        return [
            'Invoice',
            'Tanggal',
            'Pelanggan',
            'Kasir',
            'Total Harga',
            'Uang Bayar',
            'Kembalian',
            'Status',
            'Pembayaran',
        ];
    }

    public function map($trx): array
    {
        return [
            $trx->invoice_no,
            $trx->created_at->format('d/m/Y H:i'),
            $trx->customer->name,
            $trx->user->name,
            $trx->total_price,
            $trx->paid_amount,
            $trx->change_amount,
            $trx->status,
            $trx->payment_status,
        ];
    }
}
