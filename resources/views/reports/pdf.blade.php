<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi Laundry</title>
    <style>
        body { font-family: 'sans-serif'; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table th { background-color: #f2f2f2; }
        .footer { margin-top: 20px; text-align: right; }
        .total-row { font-weight: bold; background-color: #eee; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Transaksi {{ $currentTenant->name ?? 'Kucira' }}</h2>
        <p>Periode: {{ date('d/m/Y', strtotime($start_date)) }} s/d {{ date('d/m/Y', strtotime($end_date)) }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Invoice</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Kasir</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $trx)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $trx->invoice_no }}</td>
                <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $trx->customer->name }}</td>
                <td>{{ $trx->user->name }}</td>
                <td>Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                <td>{{ $trx->status }} ({{ $trx->payment_status }})</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5" style="text-align: right;">Total Pendapatan (Lunas)</td>
                <td colspan="2">Rp {{ number_format($revenue, 0, ',', '.') }}</td>
            </tr>
            <tr class="total-row" style="color: #f6c23e;">
                <td colspan="5" style="text-align: right;">Total Biaya Bahan Baku (HPP)</td>
                <td colspan="2">- Rp {{ number_format($total_material_cost, 0, ',', '.') }}</td>
            </tr>
            <tr class="total-row" style="color: #e74a3b;">
                <td colspan="5" style="text-align: right;">Total Pengeluaran Operasional</td>
                <td colspan="2">- Rp {{ number_format($total_expenses, 0, ',', '.') }}</td>
            </tr>
            <tr class="total-row" style="background-color: #f8f9fc; color: #1cc88a;">
                <td colspan="5" style="text-align: right; font-size: 14px;">Laba Bersih Akhir</td>
                <td colspan="2" style="font-size: 14px;">Rp {{ number_format($net_profit, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ date('d/m/Y H:i') }}</p>
    </div>
</body>
</html>
