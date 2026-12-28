<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kucira: Aplikasi Kasir Laundry Cloud, Struk Thermal &amp; Nota WhatsApp</title>
    <meta name="description" content="Aplikasi kasir laundry online untuk UMKM Indonesia. Catat transaksi kiloan dan satuan, cetak struk thermal 58mm/80mm, kirim nota WhatsApp, potong stok otomatis, dan pantau laba rugi. Coba gratis 14 hari.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url('/') }}">
    <meta name="theme-color" content="#0F5257">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="Kucira">
    <meta property="og:title" content="Kucira: Aplikasi Kasir Laundry Cloud, Struk Thermal &amp; Nota WhatsApp">
    <meta property="og:description" content="Kelola transaksi kiloan dan satuan, cetak struk thermal 58mm/80mm, kirim nota WhatsApp, hitung HPP bahan baku, dan cek laba rugi outlet laundry Anda. Coba gratis 14 hari.">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('assets/img/kucira-icon.png') }}">
    <meta property="og:image:width" content="512">
    <meta property="og:image:height" content="512">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="Kucira: Aplikasi Kasir Laundry Cloud">
    <meta name="twitter:description" content="Aplikasi kasir laundry online untuk UMKM Indonesia: struk thermal, nota WhatsApp, kontrol shift, dan laporan laba rugi otomatis.">
    <meta name="twitter:image" content="{{ asset('assets/img/kucira-icon.png') }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @php
        $faqItems = [
            [
                'q' => 'Apakah Kucira mendukung printer thermal 58mm dan 80mm?',
                'a' => 'Ya. Anda dapat memilih ukuran kertas default 58mm (printer Bluetooth portable) atau 80mm (desktop kasir) dari halaman pengaturan struk, serta mencetak label tag cucian dan faktur A4.',
            ],
            [
                'q' => 'Apakah kasir bisa menambah pelanggan baru langsung saat transaksi?',
                'a' => 'Bisa. Di halaman POS tersedia pencarian cepat nama atau nomor HP, form tambah pelanggan baru inline dengan deteksi nomor ganda otomatis, serta tombol Pelanggan Umum untuk transaksi tanpa data kontak.',
            ],
            [
                'q' => 'Bagaimana pelanggan memantau status cucian mereka?',
                'a' => 'Setiap nota WhatsApp dan struk thermal dilengkapi kode QR atau tautan menuju halaman Cek Status publik. Pelanggan cukup memasukkan nomor invoice untuk melihat posisi cucian: Antrean, Proses, Selesai, atau Diambil.',
            ],
            [
                'q' => 'Bagaimana cara berlangganan setelah masa trial 14 hari berakhir?',
                'a' => 'Anda dapat memilih paket berbayar langsung dari menu Langganan di dalam dashboard dan menyelesaikan pembayaran melalui Midtrans (QRIS, e-wallet, atau Virtual Account). Tidak ada biaya otomatis tanpa persetujuan Anda.',
            ],
        ];

        $allOfferPlans = collect();
        if (isset($trialPlan) && $trialPlan) {
            $allOfferPlans->push($trialPlan);
        }
        $allOfferPlans = $allOfferPlans->concat($plans);

        $offers = $allOfferPlans->map(function ($plan) {
            return [
                '@type' => 'Offer',
                'name' => $plan->name,
                'price' => (int) $plan->price,
                'priceCurrency' => 'IDR',
                'url' => route('register.show'),
            ];
        })->values()->all();

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    'name' => 'Kucira',
                    'legalName' => 'Edukasi Kode Nusantara',
                    'url' => url('/'),
                    'email' => 'kucira@edukasikodenusantara.biz.id',
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'telephone' => '+6285261722232',
                        'contactType' => 'customer support',
                        'areaServed' => 'ID',
                        'availableLanguage' => 'Indonesian',
                    ],
                ],
                [
                    '@type' => 'SoftwareApplication',
                    'name' => 'Kucira',
                    'applicationCategory' => 'BusinessApplication',
                    'operatingSystem' => 'Web',
                    'inLanguage' => 'id-ID',
                    'url' => url('/'),
                    'description' => 'Aplikasi kasir laundry online untuk UMKM Indonesia: cetak struk thermal 58mm/80mm, nota WhatsApp, potong stok otomatis, dan laporan laba rugi.',
                    'offers' => $offers,
                ],
                [
                    '@type' => 'FAQPage',
                    'mainEntity' => array_map(function ($item) {
                        return [
                            '@type' => 'Question',
                            'name' => $item['q'],
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => $item['a'],
                            ],
                        ];
                    }, $faqItems),
                ],
            ],
        ];
    @endphp

    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <style>
        :root {
            --bg-canvas: #FAF8F4;
            --bg-surface: #FFFFFF;
            --bg-subtle: #F2EEE6;
            --border-subtle: #E2DDD2;
            --border-strong: #6B7A76;
            --text-primary: #16211F;
            --text-secondary: #475552;
            --text-muted: #52605D;
            --brand-teal: #0F5257;
            --brand-teal-dark: #0A3B3F;
            --brand-teal-tint: #E6F2F2;
            --accent-amber: #B45309;
            --accent-amber-tint: #FEF3C7;
            --accent-amber-text: #92400E;
            --footer-text: #FAF8F4;
            --footer-muted: #D5E6E4;
            --font-display: 'Bricolage Grotesque', system-ui, -apple-system, sans-serif;
            --font-body: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --font-mono: 'IBM Plex Mono', ui-monospace, SFMono-Regular, monospace;
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 14px;
            --radius-pill: 9999px;
            --shadow-receipt: 0 12px 32px rgba(22, 33, 31, 0.08);
            --container-max: 1140px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            background-color: var(--bg-canvas);
        }

        body {
            margin: 0;
            font-family: var(--font-body);
            font-size: clamp(0.95rem, 0.92rem + 0.15vw, 1.04rem);
            line-height: 1.65;
            color: var(--text-primary);
            background-color: var(--bg-canvas);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        a[href], button:not(:disabled), summary, [role="tab"] {
            cursor: pointer;
        }

        button:disabled {
            cursor: not-allowed;
        }

        :focus-visible {
            outline: 3px solid var(--accent-amber);
            outline-offset: 2px;
        }

        .skip-link {
            position: absolute;
            top: -100%;
            left: 16px;
            z-index: 2000;
            padding: 12px 18px;
            background-color: var(--brand-teal-dark);
            color: #FFFFFF;
            font-weight: 700;
            border-radius: var(--radius-sm);
            text-decoration: none;
        }

        .skip-link:focus {
            top: 12px;
        }

        .container {
            width: 100%;
            max-width: var(--container-max);
            margin-left: auto;
            margin-right: auto;
            padding-left: 20px;
            padding-right: 20px;
        }

        /* Header */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background-color: rgba(250, 248, 244, 0.96);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border-subtle);
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 68px;
            gap: 16px;
        }

        .brand-mark {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-primary);
            font-family: var(--font-display);
            font-size: 1.45rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            min-height: 44px;
        }

        .brand-icon-img {
            display: block;
            width: 34px;
            height: 34px;
            border-radius: 9px;
            flex-shrink: 0;
        }

        .brand-accent {
            color: var(--brand-teal);
        }

        .desktop-nav {
            display: none;
            align-items: center;
            gap: 6px;
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 0 12px;
            color: var(--text-secondary);
            font-size: 0.94rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: var(--radius-sm);
            transition: color 0.15s ease, background-color 0.15s ease;
        }

        .nav-link:hover {
            color: var(--brand-teal);
            background-color: var(--brand-teal-tint);
        }

        .header-actions {
            display: none;
            align-items: center;
            gap: 10px;
        }

        .menu-toggle {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 44px;
            min-width: 44px;
            padding: 0 14px;
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-md);
            background-color: var(--bg-surface);
            color: var(--text-primary);
            font-family: var(--font-body);
            font-size: 0.92rem;
            font-weight: 600;
        }

        .mobile-nav-panel {
            display: none;
            padding: 12px 20px 20px;
            border-top: 1px solid var(--border-subtle);
            background-color: var(--bg-canvas);
        }

        .mobile-nav-panel.is-open {
            display: block;
        }

        .mobile-nav-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
            list-style: none;
            margin: 0 0 14px;
            padding: 0;
        }

        .mobile-nav-list a {
            display: flex;
            align-items: center;
            min-height: 46px;
            padding: 0 12px;
            color: var(--text-primary);
            font-weight: 600;
            text-decoration: none;
            border-radius: var(--radius-sm);
        }

        .mobile-nav-list a:hover {
            background-color: var(--brand-teal-tint);
            color: var(--brand-teal);
        }

        .mobile-nav-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 46px;
            padding: 0 22px;
            border-radius: var(--radius-md);
            font-family: var(--font-body);
            font-size: 0.95rem;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid transparent;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease, transform 0.15s ease;
        }

        .btn:active {
            transform: translateY(1px);
        }

        .btn-primary {
            background-color: var(--brand-teal);
            color: #FFFFFF;
        }

        .btn-primary:hover {
            background-color: var(--brand-teal-dark);
            color: #FFFFFF;
        }

        .btn-secondary {
            background-color: var(--bg-surface);
            color: var(--text-primary);
            border-color: var(--border-strong);
        }

        .btn-secondary:hover {
            background-color: var(--bg-subtle);
            color: var(--text-primary);
        }

        .btn-nav {
            min-height: 44px;
            padding: 0 18px;
            font-size: 0.92rem;
        }

        /* Typography */
        h1, h2, h3 {
            font-family: var(--font-display);
            color: var(--text-primary);
            margin: 0;
        }

        h1 {
            font-size: clamp(2.05rem, 4.3vw, 3.3rem);
            line-height: 1.09;
            letter-spacing: -0.025em;
            font-weight: 800;
        }

        h2 {
            font-size: clamp(1.6rem, 2.8vw, 2.25rem);
            line-height: 1.15;
            letter-spacing: -0.02em;
            font-weight: 700;
        }

        h3 {
            font-size: 1.2rem;
            line-height: 1.3;
            font-weight: 700;
        }

        /* Hero */
        .hero {
            padding: 44px 0 60px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 40px;
            align-items: center;
        }

        .hero-lead {
            margin: 20px 0 28px;
            max-width: 540px;
            font-size: clamp(1rem, 0.95rem + 0.35vw, 1.15rem);
            color: var(--text-secondary);
        }

        .hero-cta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .hero-facts {
            list-style: none;
            margin: 28px 0 0;
            padding: 20px 0 0;
            border-top: 1px solid var(--border-subtle);
            display: flex;
            flex-wrap: wrap;
            gap: 14px 26px;
            font-size: 0.9rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .hero-facts li {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .hero-facts svg {
            width: 16px;
            height: 16px;
            color: var(--brand-teal);
            flex-shrink: 0;
        }

        /* Interactive Receipt Preview */
        .receipt-stage {
            background-color: var(--bg-subtle);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            padding: 20px 18px 28px;
        }

        .receipt-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 18px;
        }

        .toggle-group {
            display: inline-flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .chip-btn {
            min-height: 44px;
            padding: 0 12px;
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-sm);
            background-color: var(--bg-surface);
            color: var(--text-primary);
            font-family: var(--font-body);
            font-size: 0.82rem;
            font-weight: 600;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .chip-btn[aria-pressed="true"] {
            background-color: var(--brand-teal);
            border-color: var(--brand-teal);
            color: #FFFFFF;
        }

        .receipt-caption {
            margin: 0 0 12px;
            text-align: center;
            font-size: 0.78rem;
            color: var(--text-muted);
            font-weight: 600;
        }

        .receipt-paper-wrap {
            display: flex;
            justify-content: center;
        }

        .receipt-paper {
            width: 100%;
            max-width: 280px;
            background-color: var(--bg-surface);
            color: var(--text-primary);
            font-family: var(--font-mono);
            font-size: 12px;
            line-height: 1.5;
            padding: 20px 18px 26px;
            box-shadow: var(--shadow-receipt);
            border-top: 4px solid var(--brand-teal);
            position: relative;
            transition: max-width 0.2s ease;
        }

        .receipt-paper.is-80mm {
            max-width: 360px;
            font-size: 12.5px;
        }

        .receipt-paper::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -9px;
            height: 10px;
            background-image:
                linear-gradient(135deg, var(--bg-surface) 50%, transparent 50%),
                linear-gradient(225deg, var(--bg-surface) 50%, transparent 50%);
            background-size: 14px 10px;
            background-repeat: repeat-x;
        }

        .receipt-center {
            text-align: center;
        }

        .receipt-store {
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.03em;
        }

        .receipt-rule {
            border: 0;
            border-top: 1px dashed var(--border-strong);
            margin: 10px 0;
        }

        .receipt-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .receipt-total {
            font-weight: 600;
            font-size: 13px;
        }

        .receipt-note {
            font-size: 10.5px;
            color: var(--text-secondary);
            margin-top: 8px;
        }

        /* Editorial Features Section */
        .section-features {
            padding: 64px 0;
            border-top: 1px solid var(--border-subtle);
        }

        .features-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 36px;
        }

        .features-intro p {
            margin: 14px 0 0;
            color: var(--text-secondary);
            max-width: 400px;
        }

        .workflow-list {
            list-style: none;
            margin: 0;
            padding: 0;
            border-top: 1px solid var(--border-subtle);
        }

        .workflow-row {
            display: grid;
            grid-template-columns: 44px 1fr;
            gap: 16px;
            padding: 26px 0;
            border-bottom: 1px solid var(--border-subtle);
        }

        .workflow-num {
            font-family: var(--font-display);
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--brand-teal);
            line-height: 1.2;
        }

        .workflow-row h3 {
            margin-bottom: 6px;
        }

        .workflow-row p {
            margin: 0;
            color: var(--text-secondary);
            font-size: 0.96rem;
        }

        /* Simulation Section (Subtle Linen Band) */
        .section-simulation {
            padding: 64px 0;
            background-color: var(--bg-subtle);
            border-top: 1px solid var(--border-subtle);
            border-bottom: 1px solid var(--border-subtle);
        }

        .section-heading {
            max-width: 640px;
            margin-bottom: 28px;
        }

        .section-heading p {
            margin: 10px 0 0;
            color: var(--text-secondary);
        }

        .tablist {
            display: inline-flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 24px;
        }

        .tab-btn {
            min-height: 44px;
            padding: 0 18px;
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-md);
            background-color: var(--bg-surface);
            color: var(--text-primary);
            font-family: var(--font-body);
            font-size: 0.92rem;
            font-weight: 700;
        }

        .tab-btn[aria-selected="true"] {
            background-color: var(--brand-teal);
            border-color: var(--brand-teal);
            color: #FFFFFF;
        }

        .sim-panel {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            padding: 24px;
        }

        .sim-panel[hidden] {
            display: none;
        }

        .status-steps {
            list-style: none;
            margin: 0 0 22px;
            padding: 0;
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .status-step {
            padding: 16px;
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-md);
            background-color: var(--bg-canvas);
        }

        .status-step.is-active {
            border-color: var(--brand-teal);
            background-color: var(--brand-teal-tint);
        }

        .status-step-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--brand-teal);
            margin-bottom: 4px;
        }

        .status-step p {
            margin: 0;
            font-size: 0.88rem;
            color: var(--text-secondary);
        }

        .profit-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }

        .profit-table td {
            padding: 12px 0;
            border-bottom: 1px dashed var(--border-strong);
        }

        .profit-table tr:last-child td {
            border-bottom: 0;
            border-top: 2px solid var(--text-primary);
            padding-top: 14px;
            font-weight: 700;
            font-size: 1.08rem;
            color: var(--brand-teal-dark);
        }

        .profit-amount {
            text-align: right;
            font-family: var(--font-mono);
            font-weight: 600;
            white-space: nowrap;
        }

        .sim-disclaimer {
            margin: 14px 0 0;
            font-size: 0.84rem;
            color: var(--text-muted);
        }

        /* Pricing */
        .section-pricing {
            padding: 64px 0;
        }

        .trial-strip {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            align-items: center;
            background-color: var(--brand-teal-tint);
            border: 1px solid var(--brand-teal);
            border-radius: var(--radius-lg);
            padding: 24px;
            margin-bottom: 28px;
        }

        .trial-strip-label {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--brand-teal);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 4px;
        }

        .trial-strip h3 {
            font-size: 1.3rem;
            color: var(--text-primary);
            margin-bottom: 6px;
        }

        .trial-strip-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 18px;
            margin: 8px 0 0;
            padding: 0;
            list-style: none;
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .trial-strip-cta {
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: flex-start;
        }

        .trial-price {
            font-family: var(--font-display);
            font-size: 1.85rem;
            font-weight: 800;
            color: var(--brand-teal-dark);
            line-height: 1.1;
        }

        .trial-price span {
            font-family: var(--font-body);
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            align-items: stretch;
        }

        .plan-card {
            display: flex;
            flex-direction: column;
            background-color: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            padding: 28px 24px;
        }

        .plan-card.is-recommended {
            border: 1px solid var(--border-strong);
            border-top: 4px solid var(--accent-amber);
        }

        .plan-badge {
            display: inline-block;
            align-self: flex-start;
            margin-bottom: 10px;
            padding: 4px 10px;
            border-radius: var(--radius-pill);
            background-color: var(--accent-amber-tint);
            color: var(--accent-amber-text);
            font-size: 0.78rem;
            font-weight: 700;
        }

        .plan-desc {
            margin: 6px 0 18px;
            font-size: 0.92rem;
            color: var(--text-secondary);
        }

        .plan-price-row {
            padding: 14px 0;
            border-top: 1px dashed var(--border-strong);
            border-bottom: 1px dashed var(--border-strong);
            margin-bottom: 16px;
        }

        .plan-price {
            font-family: var(--font-display);
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.02em;
        }

        .plan-interval {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .plan-quotas {
            margin: 0 0 18px;
            padding: 12px 14px;
            border-radius: var(--radius-sm);
            background-color: var(--bg-canvas);
            border: 1px solid var(--border-subtle);
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px 12px;
            font-size: 0.84rem;
        }

        .plan-quota-label {
            color: var(--text-muted);
            display: block;
            margin-bottom: 2px;
        }

        .plan-quota-value {
            color: var(--text-primary);
            font-weight: 700;
        }

        .plan-quota-span {
            grid-column: 1 / -1;
            padding-top: 8px;
            border-top: 1px dashed var(--border-subtle);
        }

        .plan-features {
            list-style: none;
            margin: 0 0 24px;
            padding: 0;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 0.92rem;
            color: var(--text-secondary);
        }

        .plan-features li {
            display: flex;
            align-items: flex-start;
            gap: 9px;
        }

        .plan-features svg {
            width: 17px;
            height: 17px;
            color: var(--brand-teal);
            margin-top: 3px;
            flex-shrink: 0;
        }

        .payment-note {
            margin-top: 24px;
            padding: 16px 20px;
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-md);
            background-color: var(--bg-surface);
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .payment-note strong {
            color: var(--text-primary);
        }

        .pricing-empty {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            padding: 28px;
            color: var(--text-secondary);
        }

        /* FAQ */
        .section-faq {
            padding: 56px 0 72px;
            border-top: 1px solid var(--border-subtle);
        }

        .faq-list {
            max-width: 780px;
            border-top: 1px solid var(--border-subtle);
        }

        .faq-item {
            border-bottom: 1px solid var(--border-subtle);
        }

        .faq-item summary {
            list-style: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 20px 0;
            min-height: 52px;
            font-family: var(--font-display);
            font-size: 1.08rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .faq-item summary::-webkit-details-marker {
            display: none;
        }

        .faq-icon {
            width: 22px;
            height: 22px;
            flex-shrink: 0;
            color: var(--brand-teal);
            transition: transform 0.15s ease;
        }

        .faq-item[open] .faq-icon {
            transform: rotate(45deg);
        }

        .faq-answer {
            padding: 0 0 20px;
            margin: 0;
            color: var(--text-secondary);
            font-size: 0.96rem;
            max-width: 68ch;
        }

        /* Footer */
        .site-footer {
            background-color: var(--brand-teal-dark);
            color: var(--footer-muted);
            padding: 52px 0 32px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 32px;
        }

        .footer-brand {
            font-family: var(--font-display);
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--footer-text);
            margin: 0 0 10px;
        }

        .footer-desc {
            margin: 0 0 18px;
            max-width: 440px;
            font-size: 0.92rem;
            color: var(--footer-muted);
        }

        .footer-contact {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: 0.92rem;
        }

        .footer-contact a,
        .footer-links a {
            color: var(--footer-text);
            text-decoration: underline;
            text-underline-offset: 3px;
            display: inline-flex;
            align-items: center;
            min-height: 36px;
        }

        .footer-contact a:hover,
        .footer-links a:hover {
            color: #FEF3C7;
        }

        .footer-links-title {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--footer-text);
            margin: 0 0 10px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .footer-links {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 4px 16px;
            font-size: 0.92rem;
        }

        .footer-bottom {
            margin-top: 36px;
            padding-top: 20px;
            border-top: 1px solid rgba(213, 230, 228, 0.25);
            font-size: 0.85rem;
            color: var(--footer-muted);
        }

        /* Responsive Breakpoints (3 states: mobile, tablet, desktop) */
        @media (min-width: 640px) {
            .container {
                padding-left: 28px;
                padding-right: 28px;
            }

            .status-steps {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .pricing-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .footer-grid {
                grid-template-columns: 1.4fr 1fr;
                align-items: start;
            }
        }

        @media (min-width: 960px) {
            .desktop-nav,
            .header-actions {
                display: flex;
            }

            .menu-toggle,
            .mobile-nav-panel,
            .mobile-nav-panel.is-open {
                display: none;
            }

            .hero {
                padding: 72px 0 88px;
            }

            .hero-grid {
                grid-template-columns: 1.15fr 0.85fr;
                gap: 56px;
            }

            .section-features {
                padding: 88px 0;
            }

            .features-grid {
                grid-template-columns: 0.85fr 1.15fr;
                gap: 64px;
                align-items: start;
            }

            .features-intro {
                position: sticky;
                top: 96px;
            }

            .section-simulation {
                padding: 84px 0;
            }

            .status-steps {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }

            .section-pricing {
                padding: 88px 0;
            }

            .trial-strip {
                grid-template-columns: 1.5fr auto;
                padding: 26px 32px;
            }

            .trial-strip-cta {
                align-items: flex-end;
                text-align: right;
            }

            .pricing-grid {
                grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
                gap: 24px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *, *::before, *::after {
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <a href="#konten-utama" class="skip-link">Lewati ke konten utama</a>

    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ url('/') }}" class="brand-mark" aria-label="Beranda Kucira">
                <img src="{{ asset('assets/img/kucira-icon.png') }}" alt="" width="34" height="34" fetchpriority="high" class="brand-icon-img">
                <span>Kuci<span class="brand-accent">ra</span></span>
            </a>

            <nav class="desktop-nav" aria-label="Navigasi utama">
                <a href="#fitur" class="nav-link">Fitur</a>
                <a href="#simulasi" class="nav-link">Simulasi</a>
                <a href="#harga" class="nav-link">Harga</a>
                <a href="{{ route('status-checker.index') }}" class="nav-link">Cek Status</a>
            </nav>

            <div class="header-actions">
                <a href="{{ route('login') }}" class="btn btn-secondary btn-nav">Masuk</a>
                <a href="{{ route('register.show') }}" class="btn btn-primary btn-nav">Coba Gratis 14 Hari</a>
            </div>

            <button
                type="button"
                class="menu-toggle"
                id="mobile-menu-btn"
                aria-expanded="false"
                aria-controls="mobile-nav-panel">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
                <span>Menu</span>
            </button>
        </div>

        <nav id="mobile-nav-panel" class="mobile-nav-panel" aria-label="Navigasi seluler">
            <ul class="mobile-nav-list">
                <li><a href="#fitur">Fitur</a></li>
                <li><a href="#simulasi">Simulasi</a></li>
                <li><a href="#harga">Harga</a></li>
                <li><a href="#faq">FAQ</a></li>
                <li><a href="{{ route('status-checker.index') }}">Cek Status Cucian</a></li>
            </ul>
            <div class="mobile-nav-actions">
                <a href="{{ route('login') }}" class="btn btn-secondary">Masuk ke Outlet</a>
                <a href="{{ route('register.show') }}" class="btn btn-primary">Coba Gratis 14 Hari</a>
            </div>
        </nav>
    </header>

    <main id="konten-utama">
        <!-- Hero -->
        <section class="hero" aria-labelledby="hero-title">
            <div class="container hero-grid">
                <div>
                    <h1 id="hero-title">Kasir laundry cepat, nota WhatsApp rapi, laba bersih terhitung otomatis.</h1>
                    <p class="hero-lead">
                        Kucira membantu outlet laundry kiloan dan satuan mencatat pesanan, mencetak struk thermal 58mm atau 80mm, memotong stok deterjen sesuai pemakaian, dan memantau arus kas shift dari HP maupun komputer.
                    </p>
                    <div class="hero-cta-row">
                        <a href="{{ route('register.show') }}" class="btn btn-primary">Coba Gratis 14 Hari</a>
                        <a href="#simulasi" class="btn btn-secondary">Lihat Simulasi Fitur</a>
                    </div>
                    <ul class="hero-facts">
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Tanpa kartu kredit saat daftar</span>
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Printer thermal 58mm &amp; 80mm</span>
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Ekspor laporan PDF &amp; Excel</span>
                        </li>
                    </ul>
                </div>

                <div class="receipt-stage" aria-label="Preview interaktif struk thermal Kucira">
                    <div class="receipt-toolbar">
                        <div class="toggle-group" role="group" aria-label="Pilih contoh pesanan">
                            <button type="button" class="chip-btn" data-preset="kiloan" aria-pressed="true">Kiloan 4.5 kg</button>
                            <button type="button" class="chip-btn" data-preset="satuan" aria-pressed="false">Bed Cover</button>
                        </div>
                        <div class="toggle-group" role="group" aria-label="Pilih ukuran kertas">
                            <button type="button" class="chip-btn" data-size="58mm" aria-pressed="true">58mm</button>
                            <button type="button" class="chip-btn" data-size="80mm" aria-pressed="false">80mm</button>
                        </div>
                    </div>

                    <p class="receipt-caption" id="receipt-caption">Contoh tampilan struk Kucira (kertas 58mm)</p>

                    <div class="receipt-paper-wrap">
                        <div class="receipt-paper" id="receipt-paper">
                            <div class="receipt-center">
                                <div class="receipt-store">LAUNDRY CONTOH</div>
                                <div>Jl. Melati No. 12, Kota Anda</div>
                                <div>WA: 085261722232</div>
                            </div>
                            <hr class="receipt-rule">
                            <div class="receipt-row"><span>Invoice</span><strong id="rc-invoice">INV-20261228-041</strong></div>
                            <div class="receipt-row"><span>Pelanggan</span><span id="rc-customer">Ibu Sari</span></div>
                            <div class="receipt-row"><span>Lokasi Rak</span><strong id="rc-shelf">Rak B-2</strong></div>
                            <div class="receipt-row"><span>Status</span><span id="rc-status">Proses (Lunas)</span></div>
                            <hr class="receipt-rule">
                            <div id="rc-items">
                                <div class="receipt-row"><span>Cuci Komplit</span><span></span></div>
                                <div class="receipt-row"><span>4.5 kg x Rp 7.000</span><span>Rp 31.500</span></div>
                            </div>
                            <hr class="receipt-rule">
                            <div class="receipt-row receipt-total"><span>Total</span><span id="rc-total">Rp 31.500</span></div>
                            <div class="receipt-row"><span>Bayar</span><span id="rc-paid">Rp 50.000</span></div>
                            <div class="receipt-row"><span>Kembalian</span><span id="rc-change">Rp 18.500</span></div>
                            <hr class="receipt-rule">
                            <div class="receipt-center receipt-note">
                                Cek status cucian online:<br>
                                <strong>kucira.../cek-status</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features (Editorial Split) -->
        <section id="fitur" class="section-features" aria-labelledby="fitur-title">
            <div class="container features-grid">
                <div class="features-intro">
                    <h2 id="fitur-title">Dirancang untuk alur meja kasir laundry sehari-hari.</h2>
                    <p>
                        Mulai dari menerima timbangan di depan, menempel label pakaian di ruang cuci, sampai menutup kas malam hari. Setiap menu dibuat sesuai pekerjaan nyata di outlet.
                    </p>
                </div>

                <ol class="workflow-list">
                    <li class="workflow-row">
                        <div class="workflow-num" aria-hidden="true">01</div>
                        <div>
                            <h3>Kasir POS cepat &amp; kontrol shift kas</h3>
                            <p>Cari pelanggan berdasarkan nama atau nomor HP lintas format, daftarkan pelanggan baru langsung dari keranjang tanpa menutup transaksi, atau gunakan tombol Pelanggan Umum untuk transaksi tanpa data kontak. Buka dan tutup shift otomatis menghitung kas bersih masuk.</p>
                        </div>
                    </li>
                    <li class="workflow-row">
                        <div class="workflow-num" aria-hidden="true">02</div>
                        <div>
                            <h3>Struk thermal, label tag &amp; nota WhatsApp</h3>
                            <p>Cetak nota ukuran 58mm atau 80mm lengkap dengan QR Code cek status, cetak label tempel untuk plastik dan hanger beserta lokasi rak, atau kirim ringkasan nota langsung ke WhatsApp pelanggan.</p>
                        </div>
                    </li>
                    <li class="workflow-row">
                        <div class="workflow-num" aria-hidden="true">03</div>
                        <div>
                            <h3>Stok bahan baku &amp; HPP terpotong otomatis</h3>
                            <p>Hubungkan setiap layanan dengan takaran deterjen, pewangi, atau plastik. Setiap transaksi checkout otomatis mengurangi stok dan mencatat biaya bahan baku (HPP) agar stok menipis cepat terlihat.</p>
                        </div>
                    </li>
                    <li class="workflow-row">
                        <div class="workflow-num" aria-hidden="true">04</div>
                        <div>
                            <h3>Laporan laba rugi, PDF &amp; Excel</h3>
                            <p>Pilih rentang tanggal untuk melihat pendapatan lunas, total pengeluaran operasional, biaya bahan baku terpakai, dan laba bersih outlet. Unduh laporan siap cetak dalam format PDF atau Excel.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <!-- Interactive Simulation Band -->
        <section id="simulasi" class="section-simulation" aria-labelledby="simulasi-title">
            <div class="container">
                <div class="section-heading">
                    <h2 id="simulasi-title">Lihat cara kerja pelacakan &amp; laporan Kucira.</h2>
                    <p>Pilih tab di bawah untuk memeriksa alur cek status cucian pelanggan dan rumus perhitungan laba bersih.</p>
                </div>

                <div class="tablist" role="tablist" aria-label="Simulasi fitur Kucira">
                    <button type="button" class="tab-btn" role="tab" id="tab-status" aria-selected="true" aria-controls="panel-status">
                        Cek Status Cucian
                    </button>
                    <button type="button" class="tab-btn" role="tab" id="tab-profit" aria-selected="false" aria-controls="panel-profit" tabindex="-1">
                        Perhitungan Laba Bersih
                    </button>
                </div>

                <div id="panel-status" class="sim-panel" role="tabpanel" aria-labelledby="tab-status">
                    <ol class="status-steps">
                        <li class="status-step">
                            <div class="status-step-label">Antrean</div>
                            <p>Pesanan baru masuk dari meja kasir, nomor invoice dan estimasi tagihan langsung tercatat.</p>
                        </li>
                        <li class="status-step is-active">
                            <div class="status-step-label">Proses</div>
                            <p>Cucian sedang dicuci, dikeringkan, atau disetrika oleh tim operasional outlet.</p>
                        </li>
                        <li class="status-step">
                            <div class="status-step-label">Selesai</div>
                            <p>Pakaian rapi dan tersimpan di rak (misal Rak B-2), siap diambil pelanggan.</p>
                        </li>
                        <li class="status-step">
                            <div class="status-step-label">Diambil</div>
                            <p>Pesanan selesai diserahkan dan pelunasan tercatat pada riwayat transaksi.</p>
                        </li>
                    </ol>
                    <a href="{{ route('status-checker.index') }}" class="btn btn-secondary">Buka Halaman Cek Status Publik</a>
                </div>

                <div id="panel-profit" class="sim-panel" role="tabpanel" aria-labelledby="tab-profit" hidden>
                    <table class="profit-table">
                        <tbody>
                            <tr>
                                <td>Pendapatan transaksi berstatus Lunas</td>
                                <td class="profit-amount">Rp 4.500.000</td>
                            </tr>
                            <tr>
                                <td>Dikurangi pengeluaran operasional toko (listrik, air, sewa)</td>
                                <td class="profit-amount">- Rp 1.200.000</td>
                            </tr>
                            <tr>
                                <td>Dikurangi HPP bahan baku terpakai (deterjen, parfum, plastik)</td>
                                <td class="profit-amount">- Rp 450.000</td>
                            </tr>
                            <tr>
                                <td>Laba bersih outlet</td>
                                <td class="profit-amount">Rp 2.850.000</td>
                            </tr>
                        </tbody>
                    </table>
                    <p class="sim-disclaimer">
                        Catatan: angka di atas adalah contoh ilustrasi rumus perhitungan di laporan Kucira, bukan data omzet pelanggan.
                    </p>
                </div>
            </div>
        </section>

        <!-- Pricing -->
        <section id="harga" class="section-pricing" aria-labelledby="harga-title">
            <div class="container">
                <div class="section-heading">
                    <h2 id="harga-title">Paket berlangganan Kucira per bulan.</h2>
                    <p>Mulai dari masa uji coba gratis 14 hari tanpa kartu kredit, lalu pilih paket sesuai skala transaksi outlet Anda.</p>
                </div>

                @if(isset($trialPlan) && $trialPlan)
                    <div class="trial-strip">
                        <div>
                            <span class="trial-strip-label">Otomatis aktif saat daftar</span>
                            <h3>{{ $trialPlan->name }}</h3>
                            <ul class="trial-strip-meta">
                                <li>{{ $trialPlan->max_outlets === 0 ? 'Outlet Unlimited' : $trialPlan->max_outlets . ' Outlet' }}</li>
                                <li>{{ $trialPlan->max_users === 0 ? 'Akun kasir Unlimited' : 'Hingga ' . $trialPlan->max_users . ' akun kasir' }}</li>
                                <li>{{ $trialPlan->max_transactions_monthly === 0 ? 'Transaksi Unlimited' : $trialPlan->max_transactions_monthly . ' transaksi selama trial' }}</li>
                                <li>Struk thermal 58mm/80mm &amp; cek status</li>
                            </ul>
                        </div>
                        <div class="trial-strip-cta">
                            <div class="trial-price">Rp 0 <span>/ 14 hari</span></div>
                            <a href="{{ route('register.show') }}" class="btn btn-primary">Mulai Uji Coba Gratis</a>
                        </div>
                    </div>
                @endif

                @if($plans->isEmpty())
                    <div class="pricing-empty">
                        Paket langganan sedang disiapkan. Silakan daftar akun untuk memulai uji coba atau hubungi WhatsApp Support kami di <a href="https://wa.me/6285261722232" target="_blank" rel="noopener noreferrer">085261722232</a>.
                    </div>
                @else
                    <div class="pricing-grid">
                        @foreach($plans as $plan)
                            @php
                                $isPro = $plan->slug === 'pro';
                                $desc = match ($plan->slug) {
                                    'basic' => 'Untuk satu outlet yang baru mulai beralih dari nota kertas.',
                                    'pro' => 'Untuk outlet aktif yang membutuhkan transaksi tanpa batas.',
                                    default => 'Untuk pemilik usaha dengan kebutuhan skala lebih besar.',
                                };
                                $outletLabel = (int) $plan->max_outlets === 0 ? 'Unlimited' : $plan->max_outlets . ' Outlet';
                                $userLabel = (int) $plan->max_users === 0 ? 'Unlimited' : 'Hingga ' . $plan->max_users . ' akun';
                                $trxLabel = (int) $plan->max_transactions_monthly === 0
                                    ? 'Unlimited'
                                    : number_format((int) $plan->max_transactions_monthly, 0, ',', '.') . ' / bulan';
                            @endphp
                            <article class="plan-card {{ $isPro ? 'is-recommended' : '' }}">
                                @if($isPro)
                                    <span class="plan-badge">Pilihan outlet berkembang</span>
                                @endif

                                <h3>{{ $plan->name }}</h3>
                                <p class="plan-desc">{{ $desc }}</p>

                                <div class="plan-price-row">
                                    <span class="plan-price">Rp {{ number_format($plan->price, 0, ',', '.') }}</span>
                                    <span class="plan-interval">/ bulan</span>
                                </div>

                                <div class="plan-quotas" aria-label="Kuota paket {{ $plan->name }}">
                                    <div>
                                        <span class="plan-quota-label">Akun kasir &amp; staf</span>
                                        <span class="plan-quota-value">{{ $userLabel }}</span>
                                    </div>
                                    <div>
                                        <span class="plan-quota-label">Batas outlet</span>
                                        <span class="plan-quota-value">{{ $outletLabel }}</span>
                                    </div>
                                    <div class="plan-quota-span">
                                        <span class="plan-quota-label">Kuota transaksi</span>
                                        <span class="plan-quota-value">{{ $trxLabel }}</span>
                                    </div>
                                </div>

                                @if(!empty($plan->features))
                                    <ul class="plan-features">
                                        @foreach($plan->features as $feature)
                                            <li>
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                                <span>{{ $feature }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                <a href="{{ route('register.show') }}" class="btn {{ $isPro ? 'btn-primary' : 'btn-secondary' }}">
                                    Mulai Uji Coba 14 Hari
                                </a>
                            </article>
                        @endforeach
                    </div>

                    <div class="payment-note">
                        <strong>Pembayaran &amp; perpanjangan:</strong> Tidak ada tagihan otomatis selama masa trial 14 hari. Setelah masa trial selesai, Anda dapat mengaktifkan atau memperpanjang paket melalui <strong>Midtrans</strong> (QRIS, e-wallet, dan Virtual Account bank) langsung dari menu Langganan di dashboard.
                    </div>
                @endif
            </div>
        </section>

        <!-- FAQ -->
        <section id="faq" class="section-faq" aria-labelledby="faq-title">
            <div class="container">
                <div class="section-heading">
                    <h2 id="faq-title">Pertanyaan yang sering diajukan.</h2>
                </div>

                <div class="faq-list">
                    @foreach($faqItems as $item)
                        <details class="faq-item">
                            <summary>
                                <span>{{ $item['q'] }}</span>
                                <svg class="faq-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                                    <line x1="12" y1="5" x2="12" y2="19"/>
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                </svg>
                            </summary>
                            <p class="faq-answer">{{ $item['a'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <p class="footer-brand">Kucira</p>
                    <p class="footer-desc">
                        Aplikasi kasir dan manajemen operasional laundry berbasis cloud untuk UMKM Indonesia: transaksi, struk thermal, nota WhatsApp, stok bahan baku, dan laporan keuangan.
                    </p>
                    <ul class="footer-contact">
                        <li>WhatsApp Support: <a href="https://wa.me/6285261722232" target="_blank" rel="noopener noreferrer">085261722232</a></li>
                        <li>Email: <a href="mailto:kucira@edukasikodenusantara.biz.id">kucira@edukasikodenusantara.biz.id</a></li>
                    </ul>
                </div>

                <div>
                    <p class="footer-links-title">Navigasi</p>
                    <ul class="footer-links">
                        <li><a href="#fitur">Fitur</a></li>
                        <li><a href="#simulasi">Simulasi</a></li>
                        <li><a href="#harga">Harga</a></li>
                        <li><a href="#faq">FAQ</a></li>
                        <li><a href="{{ route('status-checker.index') }}">Cek Status</a></li>
                        <li><a href="{{ route('login') }}">Masuk</a></li>
                        <li><a href="{{ route('register.show') }}">Daftar Uji Coba</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                &copy; {{ date('Y') }} Kucira, Edukasi Kode Nusantara. Hak cipta dilindungi.
            </div>
        </div>
    </footer>

    <script>
        (function () {
            // Mobile navigation drawer
            var menuBtn = document.getElementById('mobile-menu-btn');
            var mobileNav = document.getElementById('mobile-nav-panel');

            function setMenuOpen(isOpen) {
                if (!menuBtn || !mobileNav) return;
                menuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                mobileNav.classList.toggle('is-open', isOpen);
            }

            if (menuBtn && mobileNav) {
                menuBtn.addEventListener('click', function () {
                    var open = menuBtn.getAttribute('aria-expanded') === 'true';
                    setMenuOpen(!open);
                });

                mobileNav.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', function () {
                        setMenuOpen(false);
                    });
                });

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && menuBtn.getAttribute('aria-expanded') === 'true') {
                        setMenuOpen(false);
                        menuBtn.focus();
                    }
                });

                document.addEventListener('click', function (e) {
                    if (
                        menuBtn.getAttribute('aria-expanded') === 'true' &&
                        !mobileNav.contains(e.target) &&
                        !menuBtn.contains(e.target)
                    ) {
                        setMenuOpen(false);
                    }
                });
            }

            // Interactive thermal receipt preview
            var presets = {
                kiloan: {
                    invoice: 'INV-20261228-041',
                    customer: 'Ibu Sari',
                    shelf: 'Rak B-2',
                    status: 'Proses (Lunas)',
                    items: [
                        ['Cuci Komplit', ''],
                        ['4.5 kg x Rp 7.000', 'Rp 31.500']
                    ],
                    total: 'Rp 31.500',
                    paid: 'Rp 50.000',
                    change: 'Rp 18.500'
                },
                satuan: {
                    invoice: 'INV-20261228-042',
                    customer: 'Pak Dimas',
                    shelf: 'Rak A-4',
                    status: 'Selesai (Lunas)',
                    items: [
                        ['Bed Cover Besar', ''],
                        ['1 pcs x Rp 25.000', 'Rp 25.000'],
                        ['Setrika Express', ''],
                        ['2.0 kg x Rp 4.000', 'Rp 8.000']
                    ],
                    total: 'Rp 33.000',
                    paid: 'Rp 35.000',
                    change: 'Rp 2.000'
                }
            };

            var currentPreset = 'kiloan';
            var currentSize = '58mm';
            var paperEl = document.getElementById('receipt-paper');
            var captionEl = document.getElementById('receipt-caption');

            function renderReceipt() {
                var data = presets[currentPreset];
                if (!data || !paperEl) return;

                document.getElementById('rc-invoice').textContent = data.invoice;
                document.getElementById('rc-customer').textContent = data.customer;
                document.getElementById('rc-shelf').textContent = data.shelf;
                document.getElementById('rc-status').textContent = data.status;
                document.getElementById('rc-total').textContent = data.total;
                document.getElementById('rc-paid').textContent = data.paid;
                document.getElementById('rc-change').textContent = data.change;

                var itemsContainer = document.getElementById('rc-items');
                while (itemsContainer.firstChild) {
                    itemsContainer.removeChild(itemsContainer.firstChild);
                }
                data.items.forEach(function (pair) {
                    var row = document.createElement('div');
                    row.className = 'receipt-row';
                    var left = document.createElement('span');
                    left.textContent = pair[0];
                    var right = document.createElement('span');
                    right.textContent = pair[1];
                    row.appendChild(left);
                    row.appendChild(right);
                    itemsContainer.appendChild(row);
                });

                paperEl.classList.toggle('is-80mm', currentSize === '80mm');
                if (captionEl) {
                    captionEl.textContent = 'Contoh tampilan struk Kucira (kertas ' + currentSize + ')';
                }
            }

            document.querySelectorAll('[data-preset]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    currentPreset = btn.getAttribute('data-preset');
                    document.querySelectorAll('[data-preset]').forEach(function (b) {
                        b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
                    });
                    renderReceipt();
                });
            });

            document.querySelectorAll('[data-size]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    currentSize = btn.getAttribute('data-size');
                    document.querySelectorAll('[data-size]').forEach(function (b) {
                        b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
                    });
                    renderReceipt();
                });
            });

            // Accessible tabs (click + ArrowLeft/ArrowRight)
            var tabs = Array.prototype.slice.call(document.querySelectorAll('[role="tab"]'));
            function activateTab(tab) {
                tabs.forEach(function (t) {
                    var selected = t === tab;
                    t.setAttribute('aria-selected', selected ? 'true' : 'false');
                    t.setAttribute('tabindex', selected ? '0' : '-1');
                    var panel = document.getElementById(t.getAttribute('aria-controls'));
                    if (panel) {
                        panel.hidden = !selected;
                    }
                });
            }

            tabs.forEach(function (tab, index) {
                tab.addEventListener('click', function () {
                    activateTab(tab);
                });

                tab.addEventListener('keydown', function (e) {
                    if (e.key === 'ArrowRight') {
                        e.preventDefault();
                        var next = tabs[(index + 1) % tabs.length];
                        next.focus();
                        activateTab(next);
                    } else if (e.key === 'ArrowLeft') {
                        e.preventDefault();
                        var prev = tabs[(index - 1 + tabs.length) % tabs.length];
                        prev.focus();
                        activateTab(prev);
                    }
                });
            });
        })();
    </script>
</body>
</html>
