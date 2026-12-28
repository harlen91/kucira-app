<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masa Aktif Berakhir - Kucira</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/kucira-theme.css') }}" rel="stylesheet">
    <style>
        body {
            background-color: var(--bg-canvas);
            color: var(--text-primary);
            padding: 40px 0;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="text-center mb-5">
                    <div class="text-warning mb-3">
                        <i class="fas fa-lock fa-4x"></i>
                    </div>
                    <h2 class="font-weight-bold text-gray-900">Masa Aktif Akun Anda Telah Berakhir</h2>
                    <p class="text-muted" style="max-width: 600px; margin: 0 auto;">
                        Masa uji coba gratis (Trial) atau paket langganan untuk <strong>{{ $tenant->name }}</strong>
                        telah selesai. Data transaksi dan pelanggan Anda tetap aman. Silakan pilih paket untuk
                        melanjutkan akses ke sistem kasir.
                    </p>
                </div>

                @if (session('warning'))
                    <div class="alert alert-warning border-0 shadow-sm mb-4 text-center font-weight-bold">
                        <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('warning') }}
                    </div>
                @endif

                <div class="row justify-content-center">
                    @foreach ($plans as $plan)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div
                                class="card h-100 shadow border-{{ $plan->slug === 'pro' ? 'primary' : '0' }} rounded-lg">
                                <div
                                    class="card-header text-center bg-{{ $plan->slug === 'pro' ? 'primary text-white' : 'light' }} py-3">
                                    <h5 class="font-weight-bold mb-0">{{ $plan->name }}</h5>
                                    <div class="h4 font-weight-bold mt-2 mb-0">
                                        Rp {{ number_format($plan->price, 0, ',', '.') }}
                                        <small class="small">/bln</small>
                                    </div>
                                </div>
                                <div class="card-body d-flex flex-column p-4">
                                    <ul class="list-unstyled small mb-4 flex-grow-1">
                                        @if ($plan->features)
                                            @foreach ($plan->features as $feat)
                                                <li class="mb-2"><i class="fas fa-check text-success mr-2"></i>
                                                    {{ $feat }}</li>
                                            @endforeach
                                        @endif
                                    </ul>

                                    @if (auth()->user()->isOwner())
                                        <form action="{{ route('subscription.checkout') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                            <button type="submit"
                                                class="btn btn-{{ $plan->slug === 'pro' ? 'primary' : 'outline-primary' }} btn-block font-weight-bold py-3 shadow-sm">
                                                <i class="fas fa-bolt mr-1"></i> Aktifkan Sekarang
                                            </button>
                                        </form>
                                    @else
                                        <div class="alert alert-info small mb-0 text-center">
                                            Hubungi Owner / Admin outlet Anda untuk memperpanjang paket langganan.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-4">
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link text-muted">
                            <i class="fas fa-sign-out-alt mr-1"></i> Logout / Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
