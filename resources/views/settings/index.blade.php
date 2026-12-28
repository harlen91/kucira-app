@extends('layouts.admin')

@section('title', 'Pengaturan Sistem & Struk')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Pengaturan Sistem & Format Struk</h1>
        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali ke Dashboard
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <form action="{{ route('settings.update') }}" method="POST">
        @csrf
        <div class="row">
            <!-- Kolom Form Pengaturan (Kiri) -->
            <div class="col-lg-7">

                <!-- 1. Identitas Outlet Laundry -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-primary text-white d-flex align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold"><i class="fas fa-store mr-2"></i> 1. Identitas Outlet Laundry</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="font-weight-bold text-dark small">Nama Usaha Laundry</label>
                            <input type="text" name="store_name" id="input_store_name" class="form-control"
                                value="{{ $settings['store_name'] ?? 'KUCIRA LAUNDRY' }}" required
                                placeholder="Contoh: KUCIRA LAUNDRY">
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold text-dark small">Slogan / Tagline Usaha</label>
                            <input type="text" name="store_tagline" id="input_store_tagline" class="form-control"
                                value="{{ $settings['store_tagline'] ?? 'Cepat, Bersih, Wangi & Rapi' }}"
                                placeholder="Contoh: Cepat, Bersih, Wangi & Rapi">
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-dark small">Nomor Telepon / WhatsApp</label>
                                <input type="text" name="store_phone" id="input_store_phone" class="form-control"
                                    value="{{ $settings['store_phone'] ?? '0812-3456-7890' }}" placeholder="0812-xxxx-xxxx">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-dark small">Alamat Lengkap</label>
                                <input type="text" name="store_address" id="input_store_address" class="form-control"
                                    value="{{ $settings['store_address'] ?? 'Jl. Pemuda No. 123, Kota Anda' }}"
                                    placeholder="Alamat jalan, nomor, kota">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Konfigurasi Printer & Layout Struk Thermal -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-info text-white d-flex align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold"><i class="fas fa-print mr-2"></i> 2. Preferensi Printer Thermal &
                            Struk</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-dark small">Ukuran Kertas Default</label>
                                <select name="default_paper_size" id="input_paper_size" class="form-control">
                                    <option value="58mm"
                                        {{ ($settings['default_paper_size'] ?? '58mm') == '58mm' ? 'selected' : '' }}>
                                        58mm (Mini Thermal / Bluetooth Portable)
                                    </option>
                                    <option value="80mm"
                                        {{ ($settings['default_paper_size'] ?? '') == '80mm' ? 'selected' : '' }}>
                                        80mm (Desktop POS Kasir Besar)
                                    </option>
                                </select>
                                <small class="text-muted">Pilih ukuran default saat tombol cetak ditekan.</small>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-dark small">Spasi Sobek Bawah (Feed Lines)</label>
                                <input type="number" name="receipt_bottom_feed" class="form-control"
                                    value="{{ $settings['receipt_bottom_feed'] ?? 3 }}" min="1" max="10">
                                <small class="text-muted">Jumlah baris kosong sebelum kertas dirobek.</small>
                            </div>
                        </div>

                        <hr class="my-3">

                        <label class="font-weight-bold text-dark small mb-2 d-block">Elemen yang Ditampilkan di
                            Struk:</label>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input" id="show_cashier_name"
                                        name="show_cashier_name" value="1"
                                        {{ ($settings['show_cashier_name'] ?? '1') == '1' ? 'checked' : '' }}>
                                    <label class="custom-control-label small font-weight-bold" for="show_cashier_name">
                                        Tampilkan Nama Kasir
                                    </label>
                                </div>
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input" id="show_shelf_location"
                                        name="show_shelf_location" value="1"
                                        {{ ($settings['show_shelf_location'] ?? '1') == '1' ? 'checked' : '' }}>
                                    <label class="custom-control-label small font-weight-bold" for="show_shelf_location">
                                        Tampilkan Lokasi Rak Cucian
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input" id="show_qr_status"
                                        name="show_qr_status" value="1"
                                        {{ ($settings['show_qr_status'] ?? '1') == '1' ? 'checked' : '' }}>
                                    <label class="custom-control-label small font-weight-bold" for="show_qr_status">
                                        Tampilkan QR Code Cek Status
                                    </label>
                                </div>
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input" id="show_customer_points"
                                        name="show_customer_points" value="1"
                                        {{ ($settings['show_customer_points'] ?? '1') == '1' ? 'checked' : '' }}>
                                    <label class="custom-control-label small font-weight-bold" for="show_customer_points">
                                        Tampilkan Saldo Poin Reward
                                    </label>
                                </div>
                            </div>
                        </div>

                        <hr class="my-3">

                        <div class="form-group">
                            <label class="font-weight-bold text-dark small">Syarat & Ketentuan / Catatan Kaki</label>
                            <textarea name="receipt_footer_notes" id="input_footer_notes" rows="4" class="form-control font-monospace"
                                style="font-size: 12px;">{{ $settings['receipt_footer_notes'] ?? "1. Pengambilan cucian wajib membawa nota ini.\n2. Komplain maksimal 1x24 jam setelah cucian diambil.\n3. Cucian yang tidak diambil lebih dari 30 hari di luar tanggung jawab kami." }}</textarea>
                            <small class="text-muted">Teks aturan cucian yang dicetak di bagian bawah struk.</small>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-dark small">Pesan Ucapan Terima Kasih (Footer)</label>
                            <input type="text" name="receipt_footer_thanks" id="input_footer_thanks"
                                class="form-control"
                                value="{{ $settings['receipt_footer_thanks'] ?? 'Terima kasih atas kepercayaan Anda!' }}">
                        </div>
                    </div>
                </div>

                <!-- 3. Pengaturan Promo & Loyalty -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-warning text-dark d-flex align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold"><i class="fas fa-gift mr-2"></i> 3. Program Promo & Reward
                            Pelanggan</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="font-weight-bold text-dark small">Syarat Poin Penukaran (Jumlah
                                Transaksi)</label>
                            <div class="input-group">
                                <input type="number" name="promo_required_points" class="form-control"
                                    value="{{ $settings['promo_required_points'] ?? 5 }}" min="1" required>
                                <div class="input-group-append">
                                    <span class="input-group-text font-weight-bold">Poin / Nota</span>
                                </div>
                            </div>
                            <small class="text-muted">Setiap 1 transaksi normal = +1 poin. Contoh: 5 berarti transaksi ke-6
                                gratis 1 layanan.</small>
                        </div>

                        <div class="form-group mt-3">
                            <label class="font-weight-bold text-dark small">Layanan Hadiah Gratis (Reward)</label>
                            <select name="promo_service_id" class="form-control" required>
                                <option value="">-- Pilih Layanan Hadiah --</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}"
                                        {{ ($settings['promo_service_id'] ?? '') == $service->id ? 'selected' : '' }}>
                                        {{ $service->name }} ({{ $service->unit }}) - Normal: Rp
                                        {{ number_format($service->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg shadow font-weight-bold py-3 mb-5">
                    <i class="fas fa-save mr-2"></i> SIMPAN SEMUA PENGATURAN
                </button>
            </div>

            <!-- Kolom Live Preview Struk (Kanan) -->
            <div class="col-lg-5">
                <div class="card shadow mb-4 sticky-top" style="top: 20px; z-index: 10;">
                    <div class="card-header py-3 bg-dark text-white d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold"><i class="fas fa-receipt mr-2"></i> Live Preview Struk Kasir</h6>
                        <span class="badge badge-success px-2 py-1" id="preview_size_badge">58mm</span>
                    </div>
                    <div class="card-body p-3 bg-light d-flex justify-content-center"
                        style="max-height: 80vh; overflow-y: auto;">

                        <!-- Paper Mockup -->
                        <div id="thermal_mockup"
                            style="width: 260px; background: #fff; padding: 16px 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.15); font-family: 'Courier New', monospace; font-size: 11px; line-height: 1.3; color: #000;">
                            <div class="text-center mb-1">
                                <div class="font-weight-bold uppercase" id="preview_store_name" style="font-size: 13px;">
                                    KUCIRA LAUNDRY</div>
                                <div id="preview_store_tagline" style="font-size: 9.5px;">Cepat, Bersih, Wangi & Rapi
                                </div>
                                <div id="preview_store_address" style="font-size: 9px; color: #333;">Jl. Pemuda No. 123,
                                    Kota Anda</div>
                                <div id="preview_store_phone" style="font-size: 9px; color: #333;">Telp: 0812-3456-7890
                                </div>
                            </div>

                            <div style="border-top: 1px double #000; margin: 4px 0;"></div>

                            <div style="font-size: 9.5px;">
                                <div class="d-flex justify-content-between">
                                    <span>No: <strong>INV-20260407-101</strong></span>
                                    <span>29/08 14:30</span>
                                </div>
                                <div>Plg: <strong>Bpk. Rahmat</strong></div>
                                <div id="preview_cashier_row">Kasir: Kasir Laundry</div>
                                <div id="preview_shelf_row" class="font-weight-bold">Lokasi Rak: Rak A-2</div>
                                <div>Status: <strong>Selesai</strong> (Lunas)</div>
                            </div>

                            <div style="border-top: 1px dashed #000; margin: 4px 0;"></div>

                            <div style="font-size: 9.5px;">
                                <div class="font-weight-bold">Cuci Komplit</div>
                                <div class="d-flex justify-content-between">
                                    <span style="font-size: 8.5px;">@ Rp 7.000 x 5.0 kg</span>
                                    <span>Rp 35.000</span>
                                </div>
                            </div>

                            <div style="border-top: 1px dashed #000; margin: 4px 0;"></div>

                            <div style="font-size: 10px;">
                                <div class="d-flex justify-content-between font-weight-bold">
                                    <span>Total Tagihan</span>
                                    <span>Rp 35.000</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Total Bayar</span>
                                    <span>Rp 50.000</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Kembalian</span>
                                    <span>Rp 15.000</span>
                                </div>
                                <div id="preview_points_row" class="d-flex justify-content-between text-muted"
                                    style="font-size: 8.5px;">
                                    <span>Poin Reward</span>
                                    <span>4 Poin</span>
                                </div>
                            </div>

                            <div style="border-top: 1px dashed #000; margin: 4px 0;"></div>

                            <!-- QR Mockup -->
                            <div id="preview_qr_box" class="text-center my-2">
                                <div
                                    style="display: inline-block; width: 60px; height: 60px; background: #000; color: #fff; font-size: 8px; line-height: 60px; text-align: center;">
                                    [ QR CODE ]
                                </div>
                                <div style="font-size: 7.5px; margin-top: 2px;">Scan cek status cucian</div>
                            </div>

                            <!-- Footer Text -->
                            <div id="preview_footer_notes"
                                style="font-size: 8px; color: #444; white-space: pre-line; margin-top: 4px;">
                                1. Pengambilan cucian wajib membawa nota ini.
                                2. Komplain maksimal 1x24 jam.
                            </div>

                            <div id="preview_footer_thanks" class="text-center font-weight-bold mt-2"
                                style="font-size: 9px;">
                                Terima kasih atas kepercayaan Anda!
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @push('js')
        <script>
            // Live Dynamic Preview Script
            function updateLivePreview() {
                document.getElementById('preview_store_name').textContent = document.getElementById('input_store_name').value ||
                    'NAMA LAUNDRY';
                document.getElementById('preview_store_tagline').textContent = document.getElementById('input_store_tagline')
                    .value;
                document.getElementById('preview_store_address').textContent = document.getElementById('input_store_address')
                    .value;
                document.getElementById('preview_store_phone').textContent = 'Telp: ' + document.getElementById(
                    'input_store_phone').value;

                document.getElementById('preview_footer_notes').textContent = document.getElementById('input_footer_notes')
                    .value;
                document.getElementById('preview_footer_thanks').textContent = document.getElementById('input_footer_thanks')
                    .value;

                // Paper Size
                var size = document.getElementById('input_paper_size').value;
                document.getElementById('preview_size_badge').textContent = size;
                var mockup = document.getElementById('thermal_mockup');
                if (size === '80mm') {
                    mockup.style.width = '330px';
                    mockup.style.fontSize = '12.5px';
                } else {
                    mockup.style.width = '260px';
                    mockup.style.fontSize = '11px';
                }

                // Toggles
                document.getElementById('preview_cashier_row').style.display = document.getElementById('show_cashier_name')
                    .checked ? 'block' : 'none';
                document.getElementById('preview_shelf_row').style.display = document.getElementById('show_shelf_location')
                    .checked ? 'block' : 'none';
                document.getElementById('preview_qr_box').style.display = document.getElementById('show_qr_status').checked ?
                    'block' : 'none';
                document.getElementById('preview_points_row').style.display = document.getElementById('show_customer_points')
                    .checked ? 'flex' : 'none';
            }

            // Attach listeners
            ['input_store_name', 'input_store_tagline', 'input_store_address', 'input_store_phone', 'input_footer_notes',
                'input_footer_thanks'
            ].forEach(function(id) {
                var el = document.getElementById(id);
                if (el) el.addEventListener('input', updateLivePreview);
            });

            ['input_paper_size', 'show_cashier_name', 'show_shelf_location', 'show_qr_status', 'show_customer_points'].forEach(
                function(id) {
                    var el = document.getElementById(id);
                    if (el) el.addEventListener('change', updateLivePreview);
                });

            // Run once on load
            document.addEventListener('DOMContentLoaded', updateLivePreview);
        </script>
    @endpush
@endsection
