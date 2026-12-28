<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk 58mm - {{ $transaction->invoice_no }}</title>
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

        /* Action Bar (Hanya tampil di layar) */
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

        /* Container Struk Thermal 58mm */
        .receipt-container {
            width: 58mm;
            background: #ffffff;
            padding: 4mm 3mm;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            font-size: 10.5px;
            line-height: 1.35;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }

        .store-title {
            font-size: 14px;
            font-weight: 900;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .store-subtitle {
            font-size: 9.5px;
            margin-bottom: 2px;
        }

        .store-address {
            font-size: 9px;
            color: #222;
            margin-bottom: 4px;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        .divider-double {
            border-top: 1px double #000;
            margin: 6px 0;
        }

        .info-table, .item-table, .total-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        .info-table td {
            padding: 1px 0;
            vertical-align: top;
        }

        .item-table th {
            border-bottom: 1px dashed #000;
            padding: 3px 0;
            font-size: 9.5px;
            text-align: left;
        }

        .item-table td {
            padding: 2px 0;
            vertical-align: top;
        }

        .total-table td {
            padding: 1.5px 0;
        }

        .qr-section {
            margin: 8px 0 4px 0;
            text-align: center;
        }

        .qr-section #qrcode {
            display: inline-block;
            padding: 3px;
            background: #fff;
        }

        .qr-section img {
            margin: 0 auto;
        }

        .footer-notes {
            font-size: 8.5px;
            margin-top: 6px;
            line-height: 1.25;
            white-space: pre-line;
        }

        .footer-thanks {
            font-size: 9.5px;
            font-weight: bold;
            margin-top: 6px;
            text-align: center;
        }

        .feed-space {
            height: {{ ($settings['receipt_bottom_feed'] ?? 3) * 5 }}mm;
        }

        /* PRINT STYLING */
        @media print {
            @page {
                margin: 0;
                size: 58mm auto;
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
                width: 58mm;
                padding: 3mm 2mm;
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
        <a href="{{ route('transactions.print', [$transaction->id, 'format' => '80mm']) }}" class="action-btn secondary">
            Ganti ke 80mm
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
                <td style="width: 32%;">No. Nota</td>
                <td style="width: 4%;">:</td>
                <td class="bold">{{ $transaction->invoice_no }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>{{ $transaction->created_at->format('d/m/y H:i') }}</td>
            </tr>
            <tr>
                <td>Pelanggan</td>
                <td>:</td>
                <td class="bold">{{ $transaction->customer->name }}</td>
            </tr>
            @if($settings['show_cashier_name'])
            <tr>
                <td>Kasir</td>
                <td>:</td>
                <td>{{ $transaction->user->name }}</td>
            </tr>
            @endif
            @if($settings['show_shelf_location'] && $transaction->shelf_location)
            <tr>
                <td>Lokasi Rak</td>
                <td>:</td>
                <td class="bold">{{ $transaction->shelf_location }}</td>
            </tr>
            @endif
            <tr>
                <td>Status Cuci</td>
                <td>:</td>
                <td><span class="bold">{{ $transaction->status }}</span></td>
            </tr>
            <tr>
                <td>Status Bayar</td>
                <td>:</td>
                <td><span class="bold">{{ $transaction->payment_status }}</span></td>
            </tr>
        </table>

        <div class="divider"></div>

        <!-- Items Table -->
        <table class="item-table">
            <thead>
                <tr>
                    <th style="width: 48%;">Layanan</th>
                    <th class="text-center" style="width: 18%;">Qty</th>
                    <th class="text-right" style="width: 34%;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->details as $detail)
                <tr>
                    <td colspan="3" class="bold" style="padding-top: 3px;">{{ $detail->service->name }}</td>
                </tr>
                <tr>
                    <td style="font-size: 8.5px; padding-left: 2px;">@ Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $detail->qty }} {{ $detail->service->unit }}</td>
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
                <td class="text-right bold">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
            </tr>
            @if($transaction->down_payment > 0)
            <tr>
                <td>Uang Muka (DP)</td>
                <td class="text-right">- Rp {{ number_format($transaction->down_payment, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="bold">SISA TAGIHAN</td>
                <td class="text-right bold">Rp {{ number_format($transaction->total_price - $transaction->down_payment, 0, ',', '.') }}</td>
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
                <td>Poin Reward</td>
                <td class="text-right">{{ $transaction->customer->points ?? 0 }} Poin</td>
            </tr>
            @endif
        </table>

        <div class="divider"></div>

        <!-- QR Code Status Checker -->
        @if($settings['show_qr_status'])
        <div class="qr-section">
            <div id="qrcode"></div>
            <div style="font-size: 8px; margin-top: 2px;">Scan QR untuk cek status cucian</div>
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

        <!-- Bottom Feed Space for clean manual tearing -->
        <div class="feed-space"></div>
    </div>

    <script>
        // Generate QR Code
        @if($settings['show_qr_status'])
        window.addEventListener('DOMContentLoaded', function() {
            var qrUrl = "{{ route('status-checker.index') }}?invoice={{ $transaction->invoice_no }}";
            new QRCode(document.getElementById("qrcode"), {
                text: qrUrl,
                width: 75,
                height: 75,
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
