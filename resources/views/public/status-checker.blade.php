<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Cek Status Laundry - Kucira</title>
    <meta name="description" content="Lacak status cucian laundry Anda secara online di Kucira. Masukkan nomor invoice untuk melihat progres antrean, proses, selesai, atau siap diambil.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ route('status-checker.index') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <!-- Custom fonts for this template-->
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/kucira-theme.css') }}" rel="stylesheet">
    <style>
        body { background-color: var(--bg-canvas); }
        .checker-card { margin-top: 50px; border-radius: 15px; border: none; }
        .status-badge { font-size: 1.2rem; padding: 10px 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <!-- Brand / Logo -->
                <div class="text-center mt-5 mb-4">
                    <h1 class="h2 text-primary font-weight-bold"><i class="fas fa-tshirt mr-2 text-info"></i>Kucira</h1>
                    <p class="text-gray-600">Pantau status cucian Anda dengan mudah & cepat</p>
                </div>

                <div class="card shadow-lg checker-card mb-4">
                    <div class="card-body p-5">
                        <h5 class="text-center font-weight-bold text-gray-800 mb-4">Cek Status Cucian</h5>
                        <form action="{{ route('status-checker.check') }}" method="POST">
                            @csrf
                            <div class="form-group mb-4">
                                <label class="text-gray-600 small font-weight-bold">Nomor Invoice (Contoh: INV-2026...)</label>
                                <input type="text" name="invoice_no" class="form-control form-control-lg text-center font-weight-bold" 
                                    placeholder="Masukkan Nomor Faktur Anda" value="{{ old('invoice_no', request('invoice_no', request('invoice'))) }}" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg btn-block shadow-sm font-weight-bold">
                                LIHAT STATUS SEKARANG
                            </button>
                        </form>

                        @if(session('error'))
                        <div class="alert alert-danger mt-4 small text-center">
                            {{ session('error') }}
                        </div>
                        @endif
                    </div>
                </div>

                @isset($transaction)
                <!-- Result Card -->
                <div class="card shadow-lg border-bottom-{{ 
                    $transaction->status == 'Antrean' ? 'warning' : 
                    ($transaction->status == 'Proses' ? 'info' : 
                    ($transaction->status == 'Selesai' ? 'primary' : 'success')) 
                }} mb-5 rounded-lg border-0 overflow-hidden animated--grow-in">
                    <div class="card-header bg-white py-3 text-center border-0 border-bottom">
                        <h6 class="m-0 font-weight-bold text-primary">Detail Transaksi: {{ $transaction->invoice_no }}</h6>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <span class="badge badge-{{ 
                                $transaction->status == 'Antrean' ? 'warning' : 
                                ($transaction->status == 'Proses' ? 'info' : 
                                ($transaction->status == 'Selesai' ? 'primary' : 'success')) 
                            }} status-badge shadow-sm rounded-pill font-weight-bold">
                                STATUS: {{ strtoupper($transaction->status) }}
                            </span>
                        </div>

                        <div class="row mb-3">
                            <div class="col-5 text-muted small">Nama Pelanggan</div>
                            <div class="col-7 font-weight-bold text-gray-800">{{ $transaction->customer->name }}</div>
                        </div>
                        @if($transaction->shelf_location)
                        <div class="row mb-3">
                            <div class="col-5 text-muted small">Lokasi Rak</div>
                            <div class="col-7 font-weight-bold text-primary">{{ $transaction->shelf_location }}</div>
                        </div>
                        @endif
                        <div class="row mb-3 border-top pt-2">
                            <div class="col-5 text-muted small">Detail Cucian</div>
                            <div class="col-7">
                                @foreach($transaction->details as $detail)
                                <div class="small font-weight-bold text-gray-800">{{ $detail->service->name }} ({{ $detail->qty }} {{ $detail->service->unit }})</div>
                                @endforeach
                            </div>
                        </div>
                        <div class="row mb-3 border-top pt-2">
                            <div class="col-5 text-muted small">Pembayaran</div>
                            <div class="col-7">
                                <span class="badge badge-{{ $transaction->payment_status == 'Lunas' ? 'success' : 'danger' }} px-2 font-weight-bold">
                                    {{ $transaction->payment_status }}
                                </span>
                            </div>
                        </div>

                        @if($transaction->status == 'Selesai')
                        <div class="alert alert-success mt-4 mb-0 text-center border-0 shadow-sm">
                            <i class="fas fa-check-circle mr-1"></i> Cucian Anda <strong>Telah Selesai</strong> dikerjakan. Silakan kunjungi outlet kami untuk pengambilan.
                        </div>
                        @elseif($transaction->status == 'Diambil')
                        <div class="alert alert-secondary mt-4 mb-0 text-center border-0 shadow-sm">
                            <i class="fas fa-box-open mr-1"></i> Transaksi Berakhir. Cucian telah diambil pelanggan. Terima kasih!
                        </div>
                        @else
                        <div class="alert alert-info mt-4 mb-0 text-center border-0 shadow-sm italic">
                            <i class="fas fa-hourglass-half mr-1"></i> Mohon ditunggu, pesanan Anda sedang dikerjakan oleh tim kami.
                        </div>
                        @endif
                    </div>
                </div>
                @endisset

                <div class="text-center mb-5 mt-4">
                    <a href="{{ route('login') }}" class="text-xs font-weight-bold text-gray-500 text-uppercase text-decoration-none">
                        <i class="fas fa-sign-in-alt mr-1"></i> Login Administrator / Kasir &rarr;
                    </a>
                    <div class="text-xs text-gray-400 mt-2">&copy; {{ date('Y') }} Kucira, Sistem Manajemen Laundry Cloud</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
