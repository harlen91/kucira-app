<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Lupa Password - Kucira</title>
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
            <div class="col-xl-5 col-lg-6 col-md-8">
                <div class="text-center mb-4">
                    <a href="{{ url('/') }}" class="text-white text-decoration-none">
                        <img src="{{ asset('assets/img/app-icon.jpg') }}" alt="Logo Kucira" width="56" height="56" class="rounded-circle shadow mb-2" style="width: 56px; height: 56px; object-fit: cover;">
                        <h3 class="font-weight-bold mb-0">Kuci<span class="text-warning">ra</span></h3>
                    </a>
                </div>

                <div class="card o-hidden border-0 shadow-lg rounded-lg">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="text-primary mb-2">
                                <i class="fas fa-key fa-2x"></i>
                            </div>
                            <h1 class="h4 text-gray-900 font-weight-bold mb-1">Lupa Password?</h1>
                            <p class="text-muted small mb-0">Masukkan email akun Anda. Kami akan mengirimkan tautan untuk mengatur ulang password Anda.</p>
                        </div>

                        @if(session('status'))
                        <div class="alert alert-success border-0 shadow-sm small py-2">
                            <i class="fas fa-check-circle mr-1"></i> {{ session('status') }}
                        </div>
                        @endif

                        @if(session('error'))
                        <div class="alert alert-danger border-0 shadow-sm small py-2">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                        </div>
                        @endif

                        @if($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm small py-2">
                            <ul class="mb-0 pl-3">
                                @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <form class="user" method="POST" action="{{ route('password.email') }}">
                            @csrf
                            <div class="form-group">
                                <input type="email" name="email" class="form-control form-control-user" placeholder="Masukkan email terdaftar..." required autofocus value="{{ old('email') }}">
                            </div>
                            <button type="submit" class="btn btn-primary btn-user btn-block font-weight-bold shadow-sm">
                                <i class="fas fa-paper-plane mr-1"></i> KIRIM TAUTAN RESET PASSWORD
                            </button>
                        </form>

                        <hr>
                        <div class="text-center">
                            <a href="{{ route('login') }}" class="small font-weight-bold text-primary">
                                &larr; Kembali ke Halaman Login
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
