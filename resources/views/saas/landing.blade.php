<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kucira - Software Manajemen & Kasir Laundry Cloud</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            color: #1e293b;
            background-color: #ffffff;
            overflow-x: hidden;
        }

        .navbar-saas {
            background: #ffffff;
            padding: 18px 0;
            border-bottom: 1px solid #f1f5f9;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        }

        .hero-section {
            background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 100%);
            padding: 90px 0 70px 0;
            position: relative;
        }

        .hero-badge {
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: 700;
            font-size: 13px;
            padding: 6px 16px;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .hero-title {
            font-size: 46px;
            font-weight: 800;
            line-height: 1.2;
            color: #0f172a;
            letter-spacing: -1px;
        }

        .hero-desc {
            font-size: 18px;
            color: #475569;
            line-height: 1.6;
            margin: 20px 0 32px 0;
        }

        .btn-saas-primary {
            background: #2563eb;
            color: #ffffff;
            font-weight: 700;
            padding: 14px 32px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
            border: none;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-saas-primary:hover {
            background: #1d4ed8;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.4);
            text-decoration: none;
        }

        .feature-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 32px 24px;
            transition: all 0.25s;
            background: #ffffff;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 35px rgba(0,0,0,0.06);
            border-color: #93c5fd;
        }

        .feature-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .pricing-card {
            border: 2px solid #e2e8f0;
            border-radius: 20px;
            padding: 36px 28px;
            background: #ffffff;
            transition: all 0.3s;
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .pricing-card.popular {
            border-color: #2563eb;
            box-shadow: 0 20px 40px rgba(37, 99, 235, 0.12);
            transform: scale(1.03);
        }

        .popular-badge {
            position: absolute;
            top: -14px;
            left: 50%;
            transform: translateX(-50%);
            background: #2563eb;
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.5px;
            padding: 4px 14px;
            border-radius: 9999px;
            text-transform: uppercase;
        }

        .price-text {
            font-size: 38px;
            font-weight: 800;
            color: #0f172a;
        }

        .footer-saas {
            background: #0f172a;
            color: #94a3b8;
            padding: 60px 0 30px 0;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar-saas">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ url('/') }}" class="d-flex align-items-center text-decoration-none">
                <img src="{{ asset('assets/img/app-icon.jpg') }}" alt="Logo" class="rounded shadow-sm mr-2" style="width: 38px; height: 38px; object-fit: cover;">
                <span class="font-weight-bold text-dark h4 mb-0">Kuci<span class="text-primary">ra</span></span>
            </a>
            <div>
                <a href="#fitur" class="btn text-dark font-weight-bold mr-3 d-none d-md-inline-block">Fitur</a>
                <a href="#harga" class="btn text-dark font-weight-bold mr-3 d-none d-md-inline-block">Harga Paket</a>
                <a href="{{ route('login') }}" class="btn btn-outline-primary font-weight-bold px-4 mr-2">Masuk</a>
                <a href="{{ route('register.show') }}" class="btn btn-primary font-weight-bold px-4 shadow-sm">
                    Coba Gratis 14 Hari
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="hero-badge">
                        <i class="fas fa-sparkles mr-2 text-warning"></i> Platform POS & Manajemen Laundry Cloud #1
                    </div>
                    <h1 class="hero-title">
                        Kelola Bisnis Laundry Lebih Cerdas, Rapi, & Menguntungkan.
                    </h1>
                    <p class="hero-desc">
                        Aplikasi kasir laundry online serba otomatis: cetak struk thermal Bluetooth, kirim nota WhatsApp, potong stok otomatis, dan pantau laba rugi dari mana saja tanpa ribet.
                    </p>
                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        <a href="{{ route('register.show') }}" class="btn-saas-primary mr-3 mb-2">
                            <i class="fas fa-rocket mr-2"></i> Daftar & Mulai Gratis (14 Hari)
                        </a>
                        <a href="#harga" class="btn btn-outline-secondary font-weight-bold py-3 px-4 mb-2">
                            Lihat Paket Harga
                        </a>
                    </div>
                    <div class="mt-4 text-muted small">
                        <i class="fas fa-check-circle text-success mr-2"></i> Tanpa Kartu Kredit
                        <i class="fas fa-check-circle text-success mx-2 ml-3"></i> Setup Instan 1 Menit
                        <i class="fas fa-check-circle text-success mx-2 ml-3"></i> Bisa Akses dari HP & PC
                    </div>
                </div>
                <div class="col-lg-5 mt-5 mt-lg-0 text-center">
                    <div class="p-4 bg-white rounded-lg shadow-lg border">
                        <img src="https://images.unsplash.com/photo-1545173168-9f1947eebb7f?w=600&auto=format&fit=crop&q=80" alt="Laundry App POS" class="img-fluid rounded shadow-sm mb-3">
                        <div class="d-flex justify-content-around text-center mt-3">
                            <div>
                                <h5 class="font-weight-bold text-primary mb-0">1.000+</h5>
                                <small class="text-muted">Outlet Terdaftar</small>
                            </div>
                            <div>
                                <h5 class="font-weight-bold text-success mb-0">99.9%</h5>
                                <small class="text-muted">Uptime Cloud</small>
                            </div>
                            <div>
                                <h5 class="font-weight-bold text-warning mb-0">4.9/5.0</h5>
                                <small class="text-muted">Rating Pemilik</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fitur Unggulan -->
    <section id="fitur" class="py-5 bg-white">
        <div class="container py-5">
            <div class="text-center mb-5">
                <span class="text-primary font-weight-bold text-uppercase small letter-spacing-1">Fitur Dirancang Khusus untuk Laundry</span>
                <h2 class="font-weight-bold text-dark mt-2">Semua yang Anda Butuhkan dalam 1 Aplikasi</h2>
                <p class="text-muted">Tingkatkan efisiensi kerja kasir dan hilangkan komplain pakaian hilang atau tertukar.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon bg-primary text-white">
                            <i class="fas fa-cash-register"></i>
                        </div>
                        <h5 class="font-weight-bold text-dark">Kasir POS Cepat & Shift Kas</h5>
                        <p class="text-muted small">Input kiloan dan satuan dalam hitungan detik. Dilengkapi kontrol shift kasir untuk mencegah kebocoran uang kas.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon bg-success text-white">
                            <i class="fas fa-print"></i>
                        </div>
                        <h5 class="font-weight-bold text-dark">Struk Thermal 58mm / 80mm</h5>
                        <p class="text-muted small">Mendukung semua printer Bluetooth portable dan desktop POS USB dengan layout rapi dan QR Code pelacakan status.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon bg-info text-white">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <h5 class="font-weight-bold text-dark">Notifikasi & Nota WhatsApp</h5>
                        <p class="text-muted small">Kirim nota digital otomatis langsung ke WhatsApp pelanggan tanpa biaya kertas dan kurangi antrean kasir.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon bg-warning text-white">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <h5 class="font-weight-bold text-dark">Otomasi Stok Bahan Baku (HPP)</h5>
                        <p class="text-muted small">Deterjen, softener, dan plastik packing berkurang otomatis sesuai pemakaian cucian. Peringatan saat stok menipis.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon bg-danger text-white">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h5 class="font-weight-bold text-dark">Laporan Laba Bersih Realtime</h5>
                        <p class="text-muted small">Laporan omzet, pengeluaran operasional, dan HPP dihitung otomatis. Ekspor mudah ke format PDF dan Excel.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon bg-secondary text-white">
                            <i class="fas fa-tags"></i>
                        </div>
                        <h5 class="font-weight-bold text-dark">Label Tag & Lokasi Rak</h5>
                        <p class="text-muted small">Cetak stiker pakaian anti-air dan catat nomor rak penyimpanan cucian agar kasir cepat menemukan pakaian saat diambil.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="harga" class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5">
                <span class="text-primary font-weight-bold text-uppercase small">Harga Langganan Terjangkau</span>
                <h2 class="font-weight-bold text-dark mt-2">Investasi Terbaik untuk Pertumbuhan Usaha Anda</h2>
                <p class="text-muted">Pilih paket yang sesuai dengan skala bisnis laundry Anda. Bebas ganti paket kapan saja.</p>
            </div>

            <div class="row align-items-center justify-content-center">
                @foreach($plans as $plan)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="pricing-card {{ $plan->slug === 'pro' ? 'popular' : '' }}">
                        @if($plan->slug === 'pro')
                        <div class="popular-badge">Paling Populer</div>
                        @endif

                        <div class="mb-3">
                            <h4 class="font-weight-bold text-dark mb-1">{{ $plan->name }}</h4>
                            <p class="text-muted small mb-0">{{ $plan->slug === 'basic' ? 'Cocok untuk outlet pemula' : ($plan->slug === 'pro' ? 'Pilihan tepat laundry berkembang' : 'Untuk pemilik banyak cabang') }}</p>
                        </div>

                        <div class="my-3">
                            <span class="price-text">Rp {{ number_format($plan->price, 0, ',', '.') }}</span>
                            <span class="text-muted">/ bulan</span>
                        </div>

                        <hr class="my-3">

                        <div class="flex-grow-1">
                            <div class="font-weight-bold small text-dark mb-2">Termasuk Fitur:</div>
                            <ul class="list-unstyled small mb-4">
                                @if($plan->features)
                                    @foreach($plan->features as $feature)
                                    <li class="mb-2 d-flex align-items-start">
                                        <i class="fas fa-check text-success mr-2 mt-1"></i>
                                        <span>{{ $feature }}</span>
                                    </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>

                        <a href="{{ route('register.show') }}" class="btn {{ $plan->slug === 'pro' ? 'btn-primary' : 'btn-outline-primary' }} btn-block font-weight-bold py-3">
                            Mulai Coba 14 Hari Gratis
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-saas">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <h4 class="text-white font-weight-bold mb-3">Kucira</h4>
                    <p class="small text-muted" style="max-width: 400px;">
                        Platform manajemen usaha laundry modern berbasis cloud untuk UMKM Indonesia. Memudahkan operasional kasir, pelacakan status, dan pembukuan keuangan otomatis.
                    </p>
                </div>
                <div class="col-md-3 mb-4">
                    <h6 class="text-white font-weight-bold mb-3">Menu Cepat</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="#fitur" class="text-muted">Fitur Utama</a></li>
                        <li class="mb-2"><a href="#harga" class="text-muted">Harga Paket</a></li>
                        <li class="mb-2"><a href="{{ route('login') }}" class="text-muted">Login Kasir</a></li>
                        <li class="mb-2"><a href="{{ route('register.show') }}" class="text-muted">Daftar Akun Baru</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h6 class="text-white font-weight-bold mb-3">Bantuan & Kontak</h6>
                    <p class="small text-muted mb-2"><i class="fab fa-whatsapp mr-2 text-success"></i> WhatsApp Support: <a href="https://wa.me/6285261722232" target="_blank" rel="noopener noreferrer" class="text-muted">085261722232</a></p>
                    <p class="small text-muted"><i class="fas fa-envelope mr-2 text-primary"></i> Email: kucira@edukasikodenusantara.biz.id</p>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="text-center small text-muted">
                &copy; {{ date('Y') }} Kucira — Edukasi Kode Nusantara. Hak Cipta Dilindungi Undang-Undang.
            </div>
        </div>
    </footer>

</body>
</html>
