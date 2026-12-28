<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faktur A4 - {{ $transaction->invoice_no }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        body {
            background-color: #f8fafc;
            padding: 30px;
            color: #1e293b;
        }

        .action-bar {
            max-width: 800px;
            margin: 0 auto 20px auto;
            background: #ffffff;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .action-btn {
            background: #2563eb;
            color: #ffffff;
            border: none;
            padding: 8px 18px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .action-btn.secondary { background: #64748b; }

        .invoice-box {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.05);
            font-size: 13px;
        }

        .header-row {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .store-brand h1 {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
            margin-bottom: 4px;
        }

        .store-brand p {
            color: #64748b;
            font-size: 12px;
            line-height: 1.4;
        }

        .invoice-title {
            text-align: right;
        }

        .invoice-title h2 {
            font-size: 20px;
            font-weight: 800;
            color: #2563eb;
            text-transform: uppercase;
        }

        .invoice-title p {
            font-size: 12px;
            color: #475569;
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #94a3b8;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .party-info h3 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .party-info p {
            color: #475569;
            font-size: 12px;
            line-height: 1.5;
        }

        .table-items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .table-items th {
            background: #f1f5f9;
            color: #334155;
            text-align: left;
            padding: 10px 12px;
            font-size: 12px;
            font-weight: 700;
            border-bottom: 2px solid #cbd5e1;
        }

        .table-items td {
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 12.5px;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .summary-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 30px;
            margin-bottom: 35px;
        }

        .terms-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 14px;
            font-size: 11.5px;
            color: #475569;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .summary-table td {
            padding: 6px 0;
            font-size: 13px;
        }

        .summary-table tr.total-row td {
            border-top: 2px solid #0f172a;
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            padding-top: 10px;
        }

        .signatures-row {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 20px;
        }

        .signature-box {
            text-align: center;
            width: 200px;
        }

        .signature-space {
            height: 60px;
        }

        .signature-name {
            font-weight: 700;
            border-top: 1px solid #0f172a;
            padding-top: 6px;
        }

        @media print {
            body {
                background: none;
                padding: 0;
            }
            .action-bar { display: none !important; }
            .invoice-box {
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="action-bar">
        <div>
            <a href="{{ route('transactions.show', $transaction->id) }}" class="action-btn secondary">
                ← Kembali
            </a>
        </div>
        <div>
            <button onclick="window.print()" class="action-btn">
                🖨️ Cetak Faktur (A4)
            </button>
        </div>
    </div>

    <div class="invoice-box">
        <!-- Header Row -->
        <div class="header-row">
            <div class="store-brand">
                <h1>{{ $settings['store_name'] }}</h1>
                <p>{{ $settings['store_tagline'] }}</p>
                <p>{{ $settings['store_address'] }}</p>
                <p>Telepon / WA: {{ $settings['store_phone'] }}</p>
            </div>
            <div class="invoice-title">
                <h2>FAKTUR LAUNDRY</h2>
                <p><strong>No. Invoice:</strong> {{ $transaction->invoice_no }}</p>
                <p><strong>Tanggal:</strong> {{ $transaction->created_at->format('d F Y H:i') }}</p>
                <p><strong>Status Bayar:</strong> {{ $transaction->payment_status }}</p>
            </div>
        </div>

        <!-- Details Grid -->
        <div class="details-grid">
            <div class="party-info">
                <div class="section-title">Ditujukan Kepada:</div>
                <h3>{{ $transaction->customer->name }}</h3>
                <p>No. Telepon: {{ $transaction->customer->phone ?? '-' }}</p>
                <p>Alamat: {{ $transaction->customer->address ?? '-' }}</p>
            </div>
            <div class="party-info">
                <div class="section-title">Informasi Pengerjaan:</div>
                <p><strong>Status Pengerjaan:</strong> {{ $transaction->status }}</p>
                <p><strong>Kasir Bertugas:</strong> {{ $transaction->user->name }}</p>
                @if($transaction->shelf_location)
                <p><strong>Lokasi Rak Penyimpanan:</strong> {{ $transaction->shelf_location }}</p>
                @endif
            </div>
        </div>

        <!-- Table Items -->
        <table class="table-items">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th>Deskripsi Layanan</th>
                    <th class="text-center" style="width: 15%;">Qty</th>
                    <th class="text-right" style="width: 20%;">Tarif / Satuan</th>
                    <th class="text-right" style="width: 25%;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->details as $detail)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $detail->service->name }}</strong></td>
                    <td class="text-center">{{ $detail->qty }} {{ $detail->service->unit }}</td>
                    <td class="text-right">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                    <td class="text-right"><strong>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Summary & Terms -->
        <div class="summary-grid">
            <div class="terms-box">
                <div class="section-title">Syarat & Ketentuan Layanan:</div>
                <p style="white-space: pre-line;">{{ $settings['receipt_footer_notes'] }}</p>
                <p style="margin-top: 8px; font-weight: 600;">{{ $settings['receipt_footer_thanks'] }}</p>
            </div>
            <div>
                <table class="summary-table">
                    <tr>
                        <td>Subtotal Tagihan</td>
                        <td class="text-right">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                    </tr>
                    @if($transaction->down_payment > 0)
                    <tr>
                        <td>Uang Muka (DP)</td>
                        <td class="text-right text-info">- Rp {{ number_format($transaction->down_payment, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Sisa Tagihan</strong></td>
                        <td class="text-right"><strong>Rp {{ number_format($transaction->total_price - $transaction->down_payment, 0, ',', '.') }}</strong></td>
                    </tr>
                    @endif
                    <tr class="total-row">
                        <td>TOTAL AKHIR</td>
                        <td class="text-right">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Dibayarkan</td>
                        <td class="text-right">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Kembalian</td>
                        <td class="text-right">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Signatures -->
        <div class="signatures-row">
            <div class="signature-box">
                <div>Penerima / Pelanggan</div>
                <div class="signature-space"></div>
                <div class="signature-name">( {{ $transaction->customer->name }} )</div>
            </div>
            <div class="signature-box">
                <div>Petugas Laundry</div>
                <div class="signature-space"></div>
                <div class="signature-name">( {{ $transaction->user->name }} )</div>
            </div>
        </div>
    </div>

</body>
</html>
