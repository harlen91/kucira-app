<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Kucira - Login</title>
    <meta name="description" content="Masuk ke dashboard kasir dan manajemen outlet laundry Kucira Anda.">
    <meta name="robots" content="noindex, follow">
    <link rel="canonical" href="{{ route('login') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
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
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5 rounded-lg">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block bg-login-image" style="background: url('https://images.unsplash.com/photo-1545173168-9f1947eebb7f?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80'); background-size: cover;"></div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center mb-4">
                                        <h1 class="h4 text-gray-900 font-weight-bold mb-1">Masuk ke Kucira</h1>
                                        <p class="text-muted small">Kelola operasional kasir & manajemen outlet Anda</p>
                                    </div>

                                    @if(session('error'))
                                    <div class="alert alert-danger border-0 shadow-sm small py-2">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                                    </div>
                                    @endif

                                    @if(session('status'))
                                    <div class="alert alert-success border-0 shadow-sm small py-2">
                                        <i class="fas fa-check-circle mr-1"></i> {{ session('status') }}
                                    </div>
                                    @endif

                                    @if(session('success'))
                                    <div class="alert alert-success border-0 shadow-sm small py-2">
                                        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                                    </div>
                                    @endif

                                    <form class="user" method="POST" action="{{ route('login.post') }}">
                                        @csrf
                                        <div class="form-group">
                                            <input type="email" name="email" class="form-control form-control-user" placeholder="Email Anda..." required autofocus value="{{ old('email') }}">
                                        </div>
                                        <div class="form-group mb-2">
                                            <input type="password" name="password" class="form-control form-control-user" placeholder="Password..." required>
                                        </div>
                                        <div class="text-right mb-3">
                                            <a href="{{ route('password.request') }}" class="small font-weight-bold text-primary">
                                                Lupa Password?
                                            </a>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-user btn-block font-weight-bold shadow-sm">
                                            <i class="fas fa-sign-in-alt mr-1"></i> MASUK SEKARANG
                                        </button>
                                    </form>
                                    <hr>
                                    <div class="text-center mb-2">
                                        <a href="{{ route('register.show') }}" class="small font-weight-bold text-primary">
                                            <i class="fas fa-user-plus mr-1"></i> Belum punya akun? Daftar Trial 14 Hari Gratis
                                        </a>
                                    </div>
                                    <div class="text-center">
                                        <a href="{{ route('status-checker.index') }}" class="btn btn-outline-info btn-user btn-block btn-sm font-weight-bold">
                                            <i class="fas fa-search mr-1"></i> Cek Status Cucian (Pelanggan)
                                        </a>
                                    </div>
                                    <hr>
                                    <div class="text-center">
                                        <a href="{{ url('/') }}" class="small text-muted">
                                            ← Kembali ke Halaman Depan
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>
</body>
</html>
