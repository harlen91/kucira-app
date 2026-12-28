<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Tagihan SaaS - {{ $invoice->invoice_no }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/kucira-theme.css') }}" rel="stylesheet">
    
    @if($isProduction)
    <script src="https://app.midtrans.com/snap/snap.js" data-client-key="{{ $clientKey }}"></script>
    @else
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ $clientKey }}"></script>
    @endif

    <style>
        body {
            background: var(--bg-canvas);
            display: flex;
            align-items: center;
            min-height: 100vh;
            padding: 30px 0;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow-lg border-0 rounded-lg overflow-hidden">
                    <div class="card-header bg-primary text-white p-4 text-center">
                        <i class="fas fa-file-invoice-dollar fa-3x mb-2"></i>
                        <h4 class="font-weight-bold mb-0">Pembayaran Langganan</h4>
                        <p class="small text-white-50 mb-0">Invoice #{{ $invoice->invoice_no }}</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                            <span class="text-muted">Nama Laundry:</span>
                            <strong class="text-dark">{{ $invoice->tenant->name }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                            <span class="text-muted">Paket Dipilih:</span>
                            <strong class="text-primary">{{ $invoice->plan->name }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                            <span class="text-muted">Durasi:</span>
                            <strong class="text-dark">1 Bulan (30 Hari)</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-4 pb-2">
                            <span class="text-dark font-weight-bold">Total Pembayaran:</span>
                            <span class="h4 font-weight-bold text-success mb-0">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</span>
                        </div>

                        <div class="alert alert-info border-0 small mb-4">
                            <i class="fas fa-shield-alt mr-1"></i> Pembayaran aman via <strong>Midtrans Payment Gateway</strong> (Mendukung QRIS, GoPay, OVO, Dana, ShopeePay, dan Virtual Account BCA, Mandiri, BNI, BRI).
                        </div>

                        <button id="pay-button" class="btn btn-primary btn-block btn-lg font-weight-bold py-3 shadow">
                            <i class="fas fa-credit-card mr-2"></i> BAYAR SEKARANG (MIDTRANS)
                        </button>

                        @php
                            $allowSimulate = $canSimulate ?? (!app()->isProduction() && !$isProduction);
                        @endphp

                        @if($allowSimulate)
                        <hr class="my-4">

                        <!-- Sandbox / Demo Simulation Button (non-production only) -->
                        <div class="bg-light p-3 rounded border text-center">
                            <div class="small font-weight-bold text-muted mb-2">Mode Pengujian / Demo:</div>
                            <form id="simulate-payment-form" action="{{ route('subscription.simulate', $invoice->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-success btn-sm font-weight-bold">
                                    <i class="fas fa-check-circle mr-1"></i> Simulasi Pembayaran Sukses (Instant Activate)
                                </button>
                            </form>
                        </div>
                        @endif

                        <div class="text-center mt-3">
                            <a href="{{ route('subscription.index') }}" class="small text-muted">
                                ← Kembali ke Pengaturan Langganan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('pay-button').onclick = function() {
            var snapToken = @json($invoice->snap_token);
            var canSimulate = @json($allowSimulate);
            
            if (typeof snap !== 'undefined' && snapToken && !snapToken.startsWith('MOCK_')) {
                snap.pay(snapToken, {
                    onSuccess: function(result) {
                        window.location.href = "{{ route('subscription.index') }}?payment=success";
                    },
                    onPending: function(result) {
                        alert('Menunggu pembayaran Anda.');
                    },
                    onError: function(result) {
                        alert('Pembayaran gagal, silakan coba lagi.');
                    }
                });
            } else if (canSimulate) {
                if (confirm('Snap Token Demo aktif. Apakah Anda ingin mengaktifkan paket secara langsung via simulasi?')) {
                    document.getElementById('simulate-payment-form').submit();
                }
            } else {
                alert('Layanan pembayaran Midtrans belum siap dimuat. Silakan muat ulang halaman atau hubungi admin.');
            }
        };
    </script>
</body>
</html>
