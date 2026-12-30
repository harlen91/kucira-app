@extends('layouts.admin')

@section('title', 'Calon Customer: ' . $lead->laundry_name)

@section('content')
@php
    $plansPayload = $plans->map(function ($p) {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'slug' => $p->slug,
            'price' => (int) $p->price,
            'price_fmt' => 'Rp ' . number_format((float) $p->price, 0, ',', '.'),
            'interval' => $p->interval === 'yearly' ? 'tahun' : 'bulan',
        ];
    })->values();
    $defaultPlanId = $lead->recommended_plan_id ?? $plans->firstWhere('slug', 'basic')?->id ?? $plans->first()?->id;
    $defaultPlanPrice = (int) ($plans->firstWhere('id', $defaultPlanId)?->price ?? 0);
@endphp

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <a href="{{ route('superadmin.leads.index') }}" class="small font-weight-bold text-muted d-inline-block mb-1">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Calon Customer
        </a>
        <h1 class="h3 mb-1 text-gray-800">
            {{ $lead->laundry_name }}
            <span id="leadStatusBadge" class="badge badge-{{ $lead->statusBadge() }} ml-2 align-middle" style="font-size: 0.72rem;">
                {{ $lead->statusLabel() }}
            </span>
        </h1>
        <p class="text-muted small mb-0">
            Kontak: <strong>{{ $lead->contact_name }}</strong>
            | Sumber: {{ $lead->sourceLabel() }}
            @if($lead->city) | Kota: {{ $lead->city }} @endif
        </p>
    </div>
    <div class="mt-2 mt-sm-0">
        @if($lead->convertedTenant)
        <a href="{{ route('superadmin.tenants.show', $lead->convertedTenant->id) }}" class="btn btn-success btn-sm font-weight-bold mr-1">
            <i class="fas fa-store mr-1"></i> Lihat Tenant Aktif
        </a>
        @else
        <button type="button" class="btn btn-success btn-sm font-weight-bold mr-1" data-toggle="modal" data-target="#convertLeadModal">
            <i class="fas fa-user-check mr-1"></i> Konversi jadi Tenant
        </button>
        @endif
        <form action="{{ route('superadmin.leads.destroy', $lead->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data calon customer ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm font-weight-bold">
                <i class="fas fa-trash mr-1"></i> Hapus
            </button>
        </form>
    </div>
</div>

@if(session('wa_open_url'))
<div class="alert alert-success border-0 shadow-sm d-flex justify-content-between align-items-center flex-wrap">
    <div class="mb-2 mb-sm-0">
        <i class="fab fa-whatsapp mr-1"></i> Pesan penawaran WhatsApp siap dikirim ke <strong>{{ $lead->phone }}</strong>.
    </div>
    <a href="{{ session('wa_open_url') }}" target="_blank" rel="noopener" class="btn btn-success btn-sm font-weight-bold">
        <i class="fab fa-whatsapp mr-1"></i> Buka WhatsApp Sekarang
    </a>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger border-0 shadow-sm">
    <ul class="mb-0 small">
        @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
    <!-- Kolom Kiri: Profil & CRM -->
    <div class="col-lg-5 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-address-card mr-1"></i> Profil & Pipeline Calon Customer</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('superadmin.leads.update', $lead->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">Nama Usaha Laundry *</label>
                        <input type="text" name="laundry_name" class="form-control form-control-sm" value="{{ old('laundry_name', $lead->laundry_name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">Nama Kontak / Owner *</label>
                        <input type="text" name="contact_name" class="form-control form-control-sm" value="{{ old('contact_name', $lead->contact_name) }}" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">No. WhatsApp / HP</label>
                            <input type="text" name="phone" class="form-control form-control-sm" value="{{ old('phone', $lead->phone) }}" placeholder="0812xxxxxxxx">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Email</label>
                            <input type="email" name="email" class="form-control form-control-sm" value="{{ old('email', $lead->email) }}" placeholder="owner@laundry.com">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Kota</label>
                            <input type="text" name="city" class="form-control form-control-sm" value="{{ old('city', $lead->city) }}">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Sumber</label>
                            <select name="source" class="form-control form-control-sm" required>
                                @foreach($sources as $key => $label)
                                <option value="{{ $key }}" {{ old('source', $lead->source) === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Status Pipeline</label>
                            <select name="status" class="form-control form-control-sm" required>
                                @foreach($statuses as $key => $meta)
                                <option value="{{ $key }}" {{ old('status', $lead->status) === $key ? 'selected' : '' }}>{{ $meta['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Paket Rekomendasi</label>
                            <select name="recommended_plan_id" class="form-control form-control-sm">
                                <option value="">-- Tidak Ada --</option>
                                @foreach($plans as $p)
                                <option value="{{ $p->id }}" {{ (string) old('recommended_plan_id', $lead->recommended_plan_id) === (string) $p->id ? 'selected' : '' }}>
                                    {{ $p->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">Jadwal Follow-Up Berikutnya</label>
                        <input type="date" name="next_follow_up_at" class="form-control form-control-sm" value="{{ old('next_follow_up_at', $lead->next_follow_up_at?->format('Y-m-d')) }}">
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">Catatan Internal</label>
                        <textarea name="notes" class="form-control form-control-sm" rows="3">{{ old('notes', $lead->notes) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Simpan Data Prospek
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Pusat Kirim Penawaran -->
    <div class="col-lg-7 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-paper-plane mr-1"></i> Kirim Pesan Penawaran (Email & WhatsApp Tanpa API)</h6>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs mb-3" id="outreachTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active font-weight-bold" id="wa-tab" data-toggle="tab" href="#waPane" role="tab" aria-controls="waPane" aria-selected="true">
                            <i class="fab fa-whatsapp text-success mr-1"></i> WhatsApp (Tanpa API)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold" id="email-tab" data-toggle="tab" href="#emailPane" role="tab" aria-controls="emailPane" aria-selected="false">
                            <i class="fas fa-envelope text-primary mr-1"></i> Email (SMTP)
                        </a>
                    </li>
                </ul>

                <div class="tab-content" id="outreachTabContent">
                    <!-- Tab WhatsApp -->
                    <div class="tab-pane fade show active" id="waPane" role="tabpanel" aria-labelledby="wa-tab">
                        @if(!$lead->whatsappPhone())
                        <div class="alert alert-warning small">
                            Nomor WhatsApp belum tersedia. Isi kolom <strong>No. WhatsApp / HP</strong> di sebelah kiri dan simpan terlebih dahulu.
                        </div>
                        @else
                        <div class="mb-2">
                            <span class="small font-weight-bold text-muted mr-2">Template Cepat:</span>
                            <button type="button" class="btn btn-outline-secondary btn-sm mr-1 mb-1 js-tpl-btn" data-channel="wa" data-template="intro">Perkenalan & Trial</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm mr-1 mb-1 js-tpl-btn" data-channel="wa" data-template="package">Penawaran Paket</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm mb-1 js-tpl-btn" data-channel="wa" data-template="followup">Follow-Up</button>
                        </div>

                        <form id="waOutreachForm" action="{{ route('superadmin.leads.send-whatsapp', $lead->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Tujuan WhatsApp</label>
                                <input type="text" class="form-control form-control-sm" value="{{ $lead->phone }} (wa.me/{{ $lead->whatsappPhone() }})" readonly>
                            </div>
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Paket yang Ditawarkan</label>
                                <select name="plan_id" id="waPlanSelect" class="form-control form-control-sm">
                                    <option value="">-- Umum / Trial 14 Hari --</option>
                                    @foreach($plans as $p)
                                    <option value="{{ $p->id }}" {{ (string) $lead->recommended_plan_id === (string) $p->id ? 'selected' : '' }}>
                                        {{ $p->name }} - Rp {{ number_format($p->price, 0, ',', '.') }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Isi Pesan WhatsApp *</label>
                                <textarea name="message" id="waMessageInput" class="form-control form-control-sm" rows="9" required>{{ $defaultMessage }}</textarea>
                                <small class="text-muted">Pesan dicatat ke riwayat lalu otomatis membuka WhatsApp Web/App tanpa memerlukan API berbayar.</small>
                            </div>
                            <div id="waFeedback" class="alert small py-2" style="display: none;"></div>
                            <button type="submit" id="waSubmitBtn" class="btn btn-success font-weight-bold">
                                <i class="fab fa-whatsapp mr-1"></i> Catat & Buka WhatsApp Web/App
                            </button>
                        </form>
                        @endif
                    </div>

                    <!-- Tab Email -->
                    <div class="tab-pane fade" id="emailPane" role="tabpanel" aria-labelledby="email-tab">
                        @if(empty($lead->email))
                        <div class="alert alert-warning small">
                            Alamat email belum tersedia. Isi kolom <strong>Email</strong> di sebelah kiri dan simpan terlebih dahulu.
                        </div>
                        @else
                        <div class="mb-2">
                            <span class="small font-weight-bold text-muted mr-2">Template Cepat:</span>
                            <button type="button" class="btn btn-outline-secondary btn-sm mr-1 mb-1 js-tpl-btn" data-channel="email" data-template="intro">Perkenalan & Trial</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm mr-1 mb-1 js-tpl-btn" data-channel="email" data-template="package">Penawaran Paket</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm mb-1 js-tpl-btn" data-channel="email" data-template="followup">Follow-Up</button>
                        </div>

                        <form action="{{ route('superadmin.leads.send-email', $lead->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Tujuan Email</label>
                                <input type="text" class="form-control form-control-sm" value="{{ $lead->email }}" readonly>
                            </div>
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Sertakan Kartu Paket (Opsional)</label>
                                <select name="plan_id" id="emailPlanSelect" class="form-control form-control-sm">
                                    <option value="">-- Tanpa Kartu Paket --</option>
                                    @foreach($plans as $p)
                                    <option value="{{ $p->id }}" {{ (string) $lead->recommended_plan_id === (string) $p->id ? 'selected' : '' }}>
                                        {{ $p->name }} - Rp {{ number_format($p->price, 0, ',', '.') }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Subjek Email *</label>
                                <input type="text" name="subject" id="emailSubjectInput" class="form-control form-control-sm" value="{{ $defaultSubject }}" required>
                            </div>
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Isi Pesan Penawaran *</label>
                                <textarea name="message" id="emailMessageInput" class="form-control form-control-sm" rows="8" required>{{ $defaultMessage }}</textarea>
                            </div>
                            <div class="custom-control custom-checkbox mb-3">
                                <input type="checkbox" class="custom-control-input" id="includeTrialCta" name="include_trial_cta" value="1" checked>
                                <label class="custom-control-label small font-weight-bold text-dark" for="includeTrialCta">
                                    Sertakan tombol "Coba Gratis 14 Hari Sekarang" pada template email
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary font-weight-bold">
                                <i class="fas fa-envelope mr-1"></i> Kirim Penawaran via Email
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Penawaran -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-history mr-1"></i> Riwayat Penawaran Terkirim ({{ $lead->outreachLogs->count() }})</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Kanal</th>
                        <th>Tujuan</th>
                        <th>Subjek & Cuplikan Pesan</th>
                        <th>Status</th>
                        <th>Pengirim</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lead->outreachLogs as $log)
                    <tr>
                        <td class="small text-nowrap">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge badge-{{ $log->channel === 'whatsapp' ? 'success' : 'primary' }}">
                                <i class="{{ $log->channel === 'whatsapp' ? 'fab fa-whatsapp' : 'fas fa-envelope' }} mr-1"></i>
                                {{ strtoupper($log->channel) }}
                            </span>
                        </td>
                        <td class="small">{{ $log->recipient ?? '-' }}</td>
                        <td class="small" style="max-width: 380px;">
                            @if($log->subject)
                            <div class="font-weight-bold text-dark">{{ $log->subject }}</div>
                            @endif
                            <div class="text-muted">{{ \Illuminate\Support\Str::limit($log->message, 120) }}</div>
                            @if($log->plan)
                            <span class="badge badge-light border mt-1">{{ $log->plan->name }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-{{ $log->status === 'failed' ? 'danger' : 'success' }}">
                                {{ $log->status === 'opened_wa' ? 'WA DIBUKA' : strtoupper($log->status) }}
                            </span>
                        </td>
                        <td class="small">{{ $log->sender?->name ?? 'System' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Belum ada penawaran yang dikirim ke calon customer ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(!$lead->convertedTenant)
<!-- Modal Konversi jadi Tenant -->
<div class="modal fade" id="convertLeadModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-user-check mr-1"></i> Konversi {{ $lead->laundry_name }} Menjadi Tenant</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">&times;</button>
            </div>
            <form action="{{ route('superadmin.leads.convert', $lead->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="small font-weight-bold text-dark">Email Login Owner *</label>
                            <input type="email" name="email" class="form-control form-control-sm" value="{{ old('email', $lead->email) }}" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="small font-weight-bold text-dark">No. WhatsApp / HP *</label>
                            <input type="text" name="phone" class="form-control form-control-sm" value="{{ old('phone', $lead->phone) }}" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="small font-weight-bold text-dark">Password Awal Owner *</label>
                            <input type="password" name="password" class="form-control form-control-sm" minlength="6" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Paket Awal</label>
                            <select name="plan_id" id="convertPlanSelect" class="form-control form-control-sm">
                                @foreach($plans as $p)
                                <option value="{{ $p->id }}" data-price="{{ (int) $p->price }}" {{ $defaultPlanId == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} - Rp {{ number_format($p->price, 0, ',', '.') }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Durasi Aktif (Hari) *</label>
                            <input type="number" name="days" class="form-control form-control-sm" value="30" min="1" max="3650" required>
                        </div>
                    </div>
                    <div class="custom-control custom-checkbox mb-2">
                        <input type="checkbox" class="custom-control-input" id="convVerifyEmail" name="mark_email_verified" value="1" checked>
                        <label class="custom-control-label small font-weight-bold text-dark" for="convVerifyEmail">
                            Langsung tandai email owner terverifikasi
                        </label>
                    </div>
                    <div class="custom-control custom-checkbox mb-3">
                        <input type="checkbox" class="custom-control-input" id="convRecordInvoice" name="record_invoice" value="1">
                        <label class="custom-control-label small font-weight-bold text-dark" for="convRecordInvoice">
                            Catat sebagai Invoice Lunas (jika langsung bayar paket berbayar)
                        </label>
                    </div>
                    <div id="convInvoiceBox" class="bg-light p-3 rounded border" style="display: none;">
                        <div class="form-row">
                            <div class="form-group col-md-4 mb-0">
                                <label class="small font-weight-bold text-dark">Nominal (Rp)</label>
                                <input type="number" name="invoice_amount" id="convertInvoiceAmount" class="form-control form-control-sm" value="{{ $defaultPlanPrice }}" min="0" step="1000">
                            </div>
                            <div class="form-group col-md-4 mb-0">
                                <label class="small font-weight-bold text-dark">Metode</label>
                                <select name="payment_method" class="form-control form-control-sm">
                                    <option value="manual_transfer">Transfer Bank Manual</option>
                                    <option value="cash">Tunai / Cash</option>
                                    <option value="qris_manual">QRIS Manual</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4 mb-0">
                                <label class="small font-weight-bold text-dark">Catatan Bayar</label>
                                <input type="text" name="payment_notes" class="form-control form-control-sm" placeholder="Ref transfer">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm font-weight-bold">Konversi & Buat Tenant</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('js')
<script>
    (function () {
        var plansData = @json($plansPayload);
        var leadName = @json($lead->laundry_name);
        var contactName = @json($lead->contact_name);
        var registerUrl = @json(route('register.show'));
        var landingUrl = @json(url('/'));

        function getPlanById(id) {
            return plansData.find(function (p) { return String(p.id) === String(id); }) || null;
        }

        function buildTemplate(type, plan) {
            var planSentence = plan && plan.slug !== 'trial'
                ? '\nPaket yang kami rekomendasikan: ' + plan.name + ' (' + plan.price_fmt + '/' + plan.interval + ').\n'
                : '';

            if (type === 'package' && plan) {
                return {
                    subject: 'Rekomendasi Paket ' + plan.name + ' Kucira untuk ' + leadName,
                    message: 'Halo Kak ' + contactName + ',\n\n'
                        + 'Untuk operasional ' + leadName + ', kami merekomendasikan paket ' + plan.name + ' seharga ' + plan.price_fmt + '/' + plan.interval + '.\n\n'
                        + 'Dengan Kucira, kasir bisa mencatat transaksi kiloan/satuan, cetak struk thermal 58mm/80mm, kirim nota ke WhatsApp pelanggan, serta memantau laporan laba rugi secara real-time.\n\n'
                        + 'Coba gratis 14 hari dulu di:\n' + registerUrl + '\n\n'
                        + 'Jika ingin diskusi kebutuhan outlet, silakan balas pesan ini. Terima kasih!\nSalam hangat,\nTim Kucira'
                };
            }

            if (type === 'followup') {
                return {
                    subject: 'Follow-Up Penawaran Kucira untuk ' + leadName,
                    message: 'Halo Kak ' + contactName + ',\n\n'
                        + 'Izin follow-up pesan kami sebelumnya terkait aplikasi kasir laundry Kucira untuk ' + leadName + '.\n'
                        + planSentence
                        + '\nApakah ada kendala atau pertanyaan seputar fitur dan harga? Kami siap bantu demo singkat atau setup awal akun trial gratis 14 hari di:\n'
                        + registerUrl + '\n\nTerima kasih atas waktunya!\nSalam hangat,\nTim Kucira'
                };
            }

            return {
                subject: 'Penawaran Aplikasi Kasir Laundry Kucira untuk ' + leadName + (plan && plan.slug !== 'trial' ? ' (' + plan.name + ')' : ''),
                message: 'Halo Kak ' + contactName + ',\n\n'
                    + 'Perkenalkan, kami dari tim Kucira, aplikasi kasir dan manajemen outlet laundry berbasis cloud yang membantu ' + leadName + ' mencatat order kiloan/satuan, cetak struk thermal 58mm/80mm, kirim nota ke WhatsApp pelanggan, serta memantau laporan laba rugi dan shift kasir dengan rapi.\n'
                    + planSentence
                    + '\nAnda bisa langsung mencoba gratis selama 14 hari tanpa biaya di awal melalui tautan berikut:\n'
                    + registerUrl + '\n\n'
                    + 'Informasi lengkap tersedia di:\n' + landingUrl + '\n\n'
                    + 'Jika ada pertanyaan, silakan balas pesan ini. Terima kasih!\nSalam hangat,\nTim Kucira'
            };
        }

        document.querySelectorAll('.js-tpl-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var channel = btn.getAttribute('data-channel');
                var type = btn.getAttribute('data-template');
                if (channel === 'wa') {
                    var waSel = document.getElementById('waPlanSelect');
                    var waPlan = waSel ? getPlanById(waSel.value) : null;
                    var waTpl = buildTemplate(type, waPlan);
                    var waInput = document.getElementById('waMessageInput');
                    if (waInput) waInput.value = waTpl.message;
                } else {
                    var emSel = document.getElementById('emailPlanSelect');
                    var emPlan = emSel ? getPlanById(emSel.value) : null;
                    var emTpl = buildTemplate(type, emPlan);
                    var subInput = document.getElementById('emailSubjectInput');
                    var msgInput = document.getElementById('emailMessageInput');
                    if (subInput) subInput.value = emTpl.subject;
                    if (msgInput) msgInput.value = emTpl.message;
                }
            });
        });

        // Submit WhatsApp via fetch: catat dulu di DB, lalu buka wa.me di tab baru
        var waForm = document.getElementById('waOutreachForm');
        if (waForm) {
            waForm.addEventListener('submit', function (e) {
                if (!window.fetch) return;
                e.preventDefault();

                var btn = document.getElementById('waSubmitBtn');
                var fb = document.getElementById('waFeedback');
                var formData = new FormData(waForm);

                if (btn) btn.disabled = true;
                if (fb) {
                    fb.style.display = 'none';
                    fb.className = 'alert small py-2';
                }

                fetch(waForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                })
                .then(function (res) {
                    return res.json().then(function (data) {
                        return { ok: res.ok, data: data };
                    });
                })
                .then(function (result) {
                    if (btn) btn.disabled = false;
                    if (!result.ok || !result.data.success) {
                        if (fb) {
                            fb.classList.add('alert-danger');
                            fb.textContent = (result.data && result.data.message) ? result.data.message : 'Gagal menyiapkan tautan WhatsApp.';
                            fb.style.display = '';
                        }
                        return;
                    }

                    var badge = document.getElementById('leadStatusBadge');
                    if (badge && result.data.lead_status_label) {
                        badge.textContent = result.data.lead_status_label;
                        badge.className = 'badge badge-' + (result.data.lead_status_badge || 'info') + ' ml-2 align-middle';
                    }

                    if (fb) {
                        fb.classList.add('alert-success');
                        fb.textContent = 'Pesan tercatat! Jika tab WhatsApp tidak terbuka otomatis, ';
                        var waLink = document.createElement('a');
                        waLink.href = result.data.wa_url;
                        waLink.target = '_blank';
                        waLink.rel = 'noopener';
                        waLink.className = 'font-weight-bold';
                        waLink.textContent = 'klik di sini untuk membuka WhatsApp';
                        fb.appendChild(waLink);
                        fb.appendChild(document.createTextNode('.'));
                        fb.style.display = '';
                    }

                    window.open(result.data.wa_url, '_blank', 'noopener');
                })
                .catch(function () {
                    if (btn) btn.disabled = false;
                    waForm.submit();
                });
            });
        }

        // Convert modal invoice toggle & price sync
        var convCb = document.getElementById('convRecordInvoice');
        var convBox = document.getElementById('convInvoiceBox');
        var convSel = document.getElementById('convertPlanSelect');
        var convAmt = document.getElementById('convertInvoiceAmount');
        if (convCb && convBox) {
            convCb.addEventListener('change', function () {
                convBox.style.display = convCb.checked ? '' : 'none';
            });
        }
        if (convSel && convAmt) {
            convSel.addEventListener('change', function () {
                var opt = convSel.options[convSel.selectedIndex];
                if (opt) convAmt.value = opt.getAttribute('data-price') || '0';
            });
        }
    })();
</script>
@endpush
