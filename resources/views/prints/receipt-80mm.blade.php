<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk 80mm - {{ $transaction->invoice_no }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Courier New', Courier, monospace, -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background-color: #f1f5f9;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 0;
            color: #000;
        }

        /* Action Bar */
        .action-bar {
            background: #ffffff;
            padding: 10px 18px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin-bottom: 16px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .action-btn {
            background: #2563eb;
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .action-btn.secondary {
            background: #64748b;
        }

        .action-btn.green {
            background: #16a34a;
        }

        /* Container Struk Thermal 80mm */
        .receipt-container {
            width: 80mm;
            background: #ffffff;
            padding: 6mm 5mm;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            font-size: 12px;
            line-height: 1.4;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }

        .store-title {
            font-size: 16px;
            font-weight: 900;
            letter-spacing: 0.8px;
            margin-bottom: 3px;
        }

        .store-subtitle {
            font-size: 11px;
            margin-bottom: 2px;
        }

        .store-address {
            font-size: 10px;
            color: #222;
            margin-bottom: 4px;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }

        .divider-double {
            border-top: 1.5px double #000;
            margin: 8px 0;
        }

        .info-table, .item-table, .total-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11.5px;
        }

        .info-table td {
            padding: 2px 0;
            vertical-align: top;
        }

        .item-table th {
            border-bottom: 1px dashed #000;
            padding: 4px 0;
            font-size: 11px;
            text-align: left;
        }

        .item-table td {
            padding: 3px 0;
            vertical-align: top;
        }

        .total-table td {
            padding: 2px 0;
        }

        .qr-section {
            margin: 10px 0 6px 0;
            text-align: center;
        }

        .qr-section #qrcode {
            display: inline-block;
            padding: 4px;
            background: #fff;
        }

        .qr-section img {
            margin: 0 auto;
        }

        .footer-notes {
            font-size: 9.5px;
            margin-top: 8px;
            line-height: 1.3;
            white-space: pre-line;
        }

        .footer-thanks {
            font-size: 11px;
            font-weight: bold;
            margin-top: 8px;
            text-align: center;
        }

        .feed-space {
            height: {{ ($settings['receipt_bottom_feed'] ?? 3) * 5 }}mm;
        }

        /* PRINT STYLING */
        @media print {
            @page {
                margin: 0;
                size: 80mm auto;
            }

            body {
                background: none;
                padding: 0;
                margin: 0;
                display: block;
            }

            .action-bar {
                display: none !important;
            }

            .receipt-container {
                width: 80mm;
                padding: 4mm 3mm;
                box-shadow: none;
                margin: 0;
            }
        }
    </style>
    <!-- Lightweight QR Generator -->
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
</head>
<body>

    <!-- Action Bar (Hanya di Layar) -->
    <div class="action-bar">
        <button onclick="window.print()" class="action-btn">
            🖨️ Cetak Struk (Print)
        </button>
        <a href="{{ route('transactions.print', [$transaction->id, 'format' => '58mm']) }}" class="action-btn secondary">
            Ganti ke 58mm
        </a>
        <a href="{{ route('transactions.print-label', $transaction->id) }}" class="action-btn secondary">
            🏷️ Label Tag
        </a>
        <a href="{{ route('transactions.whatsapp', $transaction->id) }}" target="_blank" class="action-btn green">
            📱 Kirim WhatsApp
        </a>
        <a href="{{ route('transactions.show', $transaction->id) }}" class="action-btn secondary">
            ✕ Tutup
        </a>
    </div>

    <!-- Container Struk -->
    <div class="receipt-container">
        <!-- Header -->
        <div class="text-center">
            <div class="store-title uppercase">{{ $settings['store_name'] }}</div>
            <div class="store-subtitle">{{ $settings['store_tagline'] }}</div>
            <div class="store-address">{{ $settings['store_address'] }}</div>
            <div class="store-address">Telp/WA: {{ $settings['store_phone'] }}</div>
        </div>

        <div class="divider-double"></div>

        <!-- Meta Info -->
        <table class="info-table">
            <tr>
                <td style="width: 28%;">No. Nota</td>
                <td style="width: 3%;">:</td>
                <td class="bold">{{ $transaction->invoice_no }}</td>
                <td class="text-right" style="width: 35%;">{{ $transaction->created_at->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td>Pelanggan</td>
                <td>:</td>
                <td colspan="2" class="bold">{{ $transaction->customer->name }} ({{ $transaction->customer->phone ?? '-' }})</td>
            </tr>
            @if($settings['show_cashier_name'])
            <tr>
                <td>Kasir</td>
                <td>:</td>
                <td colspan="2">{{ $transaction->user->name }}</td>
            </tr>
            @endif
            @if($settings['show_shelf_location'] && $transaction->shelf_location)
            <tr>
                <td>Lokasi Rak</td>
                <td>:</td>
                <td colspan="2" class="bold">{{ $transaction->shelf_location }}</td>
            </tr>
            @endif
            <tr>
                <td>Status Cuci</td>
                <td>:</td>
                <td class="bold">{{ $transaction->status }}</td>
                <td class="text-right">Waktu: {{ $transaction->created_at->format('H:i') }}</td>
            </tr>
            <tr>
                <td>Pembayaran</td>
                <td>:</td>
                <td colspan="2"><span class="bold">{{ $transaction->payment_status }}</span></td>
            </tr>
        </table>

        <div class="divider"></div>

        <!-- Items Table (Lebih detail untuk 80mm) -->
        <table class="item-table">
            <thead>
                <tr>
                    <th style="width: 42%;">Layanan</th>
                    <th class="text-center" style="width: 14%;">Qty</th>
                    <th class="text-right" style="width: 22%;">Harga</th>
                    <th class="text-right" style="width: 22%;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->details as $detail)
                <tr>
                    <td class="bold">{{ $detail->service->name }}</td>
                    <td class="text-center">{{ $detail->qty }} {{ $detail->service->unit }}</td>
                    <td class="text-right">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        <!-- Total Calculation -->
        <table class="total-table">
            <tr>
                <td>Total Tagihan</td>
                <td class="text-right bold" style="font-size: 13px;">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
            </tr>
            @if($transaction->down_payment > 0)
            <tr>
                <td>Uang Muka (DP)</td>
                <td class="text-right">- Rp {{ number_format($transaction->down_payment, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="bold" style="color: #000;">SISA TAGIHAN</td>
                <td class="text-right bold" style="font-size: 13px;">Rp {{ number_format($transaction->total_price - $transaction->down_payment, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr>
                <td>Total Bayar</td>
                <td class="text-right">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Kembalian</td>
                <td class="text-right">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</td>
            </tr>
            @if($settings['show_customer_points'])
            <tr>
                <td>Saldo Poin Reward</td>
                <td class="text-right bold">{{ $transaction->customer->points ?? 0 }} Poin</td>
            </tr>
            @endif
        </table>

        <div class="divider"></div>

        <!-- QR Code Status Checker -->
        @if($settings['show_qr_status'])
        <div class="qr-section">
            <div id="qrcode"></div>
            <div style="font-size: 9px; margin-top: 3px;">Scan QR Code untuk melacak status cucian</div>
        </div>
        @endif

        <!-- Footer Terms & Notes -->
        @if(!empty($settings['receipt_footer_notes']))
        <div class="footer-notes">
{{ $settings['receipt_footer_notes'] }}
        </div>
        @endif

        <!-- Thank You Note -->
        <div class="footer-thanks">
            {{ $settings['receipt_footer_thanks'] }}
        </div>

        <!-- Bottom Feed Space -->
        <div class="feed-space"></div>
    </div>

    <script>
        // Generate QR Code
        @if($settings['show_qr_status'])
        window.addEventListener('DOMContentLoaded', function() {
            var qrUrl = "{{ route('status-checker.index') }}?invoice={{ $transaction->invoice_no }}";
            new QRCode(document.getElementById("qrcode"), {
                text: qrUrl,
                width: 90,
                height: 90,
                colorDark : "#000000",
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.M
            });
        });
        @endif

        // Auto print jika dibuka langsung dengan parameter ?autoprint=1
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('autoprint') === '1') {
            window.addEventListener('load', function() {
                setTimeout(function() {
                    window.print();
                }, 400);
            });
        }
    </script>
</body>
</html>
