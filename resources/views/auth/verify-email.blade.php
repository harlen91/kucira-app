<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Konfirmasi Email - Kucira</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/kucira-theme.css') }}" rel="stylesheet">
</head>
<body class="bg-gradient-primary" style="min-height: 100vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-7 col-md-9">
                <div class="text-center mb-4">
                    <a href="{{ url('/') }}" class="text-white text-decoration-none">
                        <img src="{{ asset('assets/img/app-icon.jpg') }}" alt="Logo Kucira" width="56" height="56" class="rounded-circle shadow mb-2" style="width: 56px; height: 56px; object-fit: cover;">
                        <h3 class="font-weight-bold mb-0">Kuci<span class="text-warning">ra</span></h3>
                    </a>
                </div>

                <div class="card o-hidden border-0 shadow-lg rounded-lg">
                    <div class="card-body p-4 p-md-5 text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 68px; height: 68px;">
                            <i class="fas fa-envelope-open-text fa-2x"></i>
                        </div>

                        <h1 class="h4 text-gray-900 font-weight-bold mb-2">Konfirmasi Email Anda</h1>
                        <p class="text-muted small mb-3">
                            Kami telah mengirimkan tautan aktivasi ke alamat email:
                        </p>
                        <div class="bg-light border rounded py-2 px-3 d-inline-block font-weight-bold text-dark mb-4">
                            {{ auth()->user()->email }}
                        </div>

                        @if(session('status'))
                        <div class="alert alert-success border-0 shadow-sm small py-2 text-left">
                            <i class="fas fa-check-circle mr-1"></i> {{ session('status') }}
                        </div>
                        @endif

                        @if(session('error'))
                        <div class="alert alert-danger border-0 shadow-sm small py-2 text-left">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                        </div>
                        @endif

                        <p class="text-muted small mb-4">
                            Silakan buka kotak masuk (<strong>Inbox</strong>) atau folder <strong>Spam/Promosi</strong> email Anda, lalu klik tombol <strong>Konfirmasi Email &amp; Aktifkan Akun</strong> untuk mulai menggunakan Kucira.
                        </p>

                        <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2 shadow-sm">
                                <i class="fas fa-redo-alt mr-1"></i> KIRIM ULANG EMAIL KONFIRMASI
                            </button>
                        </form>

                        <hr class="my-3">

                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link btn-sm text-muted">
                                <i class="fas fa-sign-out-alt mr-1"></i> Logout / Gunakan Akun Lain
                            </button>
                        </form>
                    </div>
                </div>

                <div class="text-center text-white-50 small mt-4">
                    Butuh bantuan? WhatsApp Support:
                    <a href="https://wa.me/6285261722232" target="_blank" rel="noopener noreferrer" class="text-white font-weight-bold">085261722232</a>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
