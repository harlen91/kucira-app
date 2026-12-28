<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Label Tag Cucian - {{ $transaction->invoice_no }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background-color: #f1f5f9;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 0;
            color: #000;
        }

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

        .action-btn.secondary { background: #64748b; }

        /* Tag Container (Standard Label 58mm / 50x40mm) */
        .label-container {
            width: 56mm;
            border: 2px solid #000;
            background: #ffffff;
            padding: 3mm 3mm;
            border-radius: 4px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            font-size: 10px;
            line-height: 1.25;
        }

        .store-header {
            font-size: 11px;
            font-weight: bold;
            text-align: center;
            border-bottom: 1.5px solid #000;
            padding-bottom: 2px;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .invoice-box {
            font-size: 12px;
            font-weight: 900;
            text-align: center;
            background: #000;
            color: #fff;
            padding: 2px;
            border-radius: 2px;
            margin-bottom: 4px;
            letter-spacing: 0.5px;
        }

        .customer-name {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .tag-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
            font-size: 9.5px;
        }

        .shelf-badge {
            background: #e2e8f0;
            border: 1px dashed #000;
            padding: 2px 4px;
            font-weight: bold;
            text-align: center;
            margin-top: 3px;
            font-size: 10px;
        }

        .qr-area {
            text-align: center;
            margin-top: 4px;
            padding-top: 3px;
            border-top: 1px dashed #000;
        }

        .qr-area img {
            margin: 0 auto;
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

            .action-bar { display: none !important; }

            .label-container {
                width: 56mm;
                padding: 2mm;
                box-shadow: none;
                margin: 0;
                border: 1.5px solid #000;
                page-break-inside: avoid;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
</head>
<body>

    <div class="action-bar">
        <button onclick="window.print()" class="action-btn">
            🖨️ Cetak Tag Label
        </button>
        <a href="{{ route('transactions.print', $transaction->id) }}" class="action-btn secondary">
            🧾 Struk Kasir
        </a>
        <a href="{{ route('transactions.show', $transaction->id) }}" class="action-btn secondary">
            ✕ Tutup
        </a>
    </div>

    <!-- Container Label Tag -->
    <div class="label-container">
        <div class="store-header">{{ $settings['store_name'] }}</div>
        
        <div class="invoice-box">{{ $transaction->invoice_no }}</div>
        
        <div class="customer-name">👤 {{ $transaction->customer->name }}</div>
        <div class="tag-row">
            <span>📞 {{ $transaction->customer->phone ?? '-' }}</span>
            <span>{{ $transaction->created_at->format('d/m H:i') }}</span>
        </div>

        <div style="border-top: 1px dashed #000; margin: 3px 0;"></div>

        <div style="font-weight: bold; font-size: 10px; margin-bottom: 2px;">Item Layanan:</div>
        @foreach($transaction->details as $detail)
        <div class="tag-row">
            <span>• {{ $detail->service->name }}</span>
            <strong>{{ $detail->qty }} {{ $detail->service->unit }}</strong>
        </div>
        @endforeach

        @if($transaction->shelf_location)
        <div class="shelf-badge">
            📦 RAK: {{ $transaction->shelf_location }}
        </div>
        @endif

        <div class="qr-area">
            <div id="qrcode"></div>
            <div style="font-size: 7.5px; margin-top: 1px;">Scan untuk Cek & Update Status</div>
        </div>
    </div>

    <script>
        window.addEventListener('DOMContentLoaded', function() {
            var qrUrl = "{{ route('status-checker.index') }}?invoice={{ $transaction->invoice_no }}";
            new QRCode(document.getElementById("qrcode"), {
                text: qrUrl,
                width: 65,
                height: 65,
                colorDark : "#000000",
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.M
            });
        });
    </script>
</body>
</html>
