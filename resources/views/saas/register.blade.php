<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - Kucira</title>
    <meta name="description" content="Daftar akun Kucira gratis 14 hari untuk mengelola kasir laundry kiloan dan satuan, cetak struk thermal, nota WhatsApp, dan laporan laba rugi.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ route('register.show') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/kucira-theme.css') }}" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0A3B3F 0%, #0F5257 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
        }

        .card-register {
            border: none;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="text-center mb-4">
                    <a href="{{ url('/') }}" class="text-white text-decoration-none">
                        <img src="{{ asset('assets/img/app-icon.jpg') }}" alt="Logo Kucira" width="64" height="64"
                            class="rounded-circle shadow mb-2" style="width: 64px; height: 64px; object-fit: cover;">
                        <h3 class="font-weight-bold">Kuci<span class="text-warning">ra</span></h3>
                    </a>
                    <p class="text-white-50">Mulai Uji Coba Gratis 14 Hari Tanpa Biaya di Awal</p>
                </div>

                <div class="card card-register">
                    <div class="card-body p-4 p-md-5">

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 shadow-sm mb-4">
                                <ul class="mb-0 small">
                                    @foreach ($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div
                            class="alert alert-primary border-0 bg-light-primary text-primary small d-flex align-items-center mb-4">
                            <i class="fas fa-gift fa-2x mr-3 text-primary"></i>
                            <div>
                                <strong>Paket Trial Otomatis Aktif!</strong>
                                <div>Nikmati seluruh fitur kasir, cetak struk thermal, dan laporan tanpa batasan awal.
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('register.post') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label class="font-weight-bold text-dark small">Nama Usaha / Outlet Laundry <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="laundry_name" class="form-control form-control-user py-4"
                                    value="{{ old('laundry_name') }}" required
                                    placeholder="Contoh: Berkah Laundry Express">
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-dark small">Nama Pemilik (Owner) <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="owner_name" class="form-control form-control-user py-4"
                                        value="{{ old('owner_name') }}" required placeholder="Nama Anda">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-dark small">Kota / Lokasi</label>
                                    <input type="text" name="city" class="form-control form-control-user py-4"
                                        value="{{ old('city') }}" placeholder="Contoh: Surabaya">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-dark small">Email Login <span
                                            class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control form-control-user py-4"
                                        value="{{ old('email') }}" required placeholder="email@laundry.com">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-dark small">Nomor WhatsApp <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="phone" class="form-control form-control-user py-4"
                                        value="{{ old('phone') }}" required placeholder="08123456789">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-dark small">Password <span
                                            class="text-danger">*</span></label>
                                    <input type="password" name="password" class="form-control form-control-user py-4"
                                        required placeholder="Minimal 6 karakter">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-dark small">Konfirmasi Password <span
                                            class="text-danger">*</span></label>
                                    <input type="password" name="password_confirmation"
                                        class="form-control form-control-user py-4" required
                                        placeholder="Ulangi password">
                                </div>
                            </div>

                            <button type="submit"
                                class="btn btn-primary btn-block btn-user font-weight-bold py-3 shadow mt-3">
                                <i class="fas fa-rocket mr-2"></i> BUAT AKUN & MULAI SEKARANG
                            </button>

                        </form>

                        <hr class="my-4">

                        <div class="text-center small">
                            <span class="text-muted">Sudah punya akun?</span>
                            <a href="{{ route('login') }}" class="font-weight-bold text-primary">Login di sini</a>
                        </div>
                    </div>
                </div>

                <div class="text-center text-white-50 small mt-4">
                    &copy; {{ date('Y') }} Kucira, Platform SaaS Manajemen Laundry
                </div>
            </div>
        </div>
    </div>

</body>

</html>
