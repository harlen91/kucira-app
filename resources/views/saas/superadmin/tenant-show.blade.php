@extends('layouts.admin')

@section('title', 'Detail Tenant: ' . $tenant->name)

@section('content')
@php
    $waPhone = $tenant->whatsappPhone();
    $waText = rawurlencode("Halo {$tenant->name}, kami dari tim Kucira.");
    $trxLimit = $currentPlan?->max_transactions_monthly ?? 0;
    $userLimit = $currentPlan?->max_users ?? 0;
    $trxPct = $trxLimit > 0 ? min(100, (int) round(($monthlyTransactionsCount / $trxLimit) * 100)) : 0;
    $userPct = $userLimit > 0 ? min(100, (int) round(($usersCount / $userLimit) * 100)) : 0;
    $defaultPlanId = $tenant->activeSubscription?->plan_id ?? $plans->firstWhere('slug', 'basic')?->id ?? $plans->first()?->id;
    $defaultPlanPrice = (int) ($plans->firstWhere('id', $defaultPlanId)?->price ?? 0);
@endphp

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <a href="{{ route('superadmin.tenants') }}" class="small font-weight-bold text-muted d-inline-block mb-1">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Tenant
        </a>
        <h1 class="h3 mb-1 text-gray-800">
            {{ $tenant->name }}
            <span class="badge badge-{{ $tenant->status === 'active' ? 'success' : ($tenant->status === 'trial' ? 'warning' : 'danger') }} ml-2 align-middle" style="font-size: 0.7rem;">
                {{ strtoupper($tenant->status) }}
            </span>
        </h1>
        <p class="text-muted small mb-0">
            Slug: <code>{{ $tenant->slug }}</code> | Paket: <strong>{{ $currentPlan?->name ?? 'Trial' }}</strong> | Sisa masa aktif: <strong>{{ $tenant->getRemainingDays() }} hari</strong>
        </p>
    </div>
    <div class="mt-2 mt-sm-0">
        @if($waPhone)
        <a href="https://wa.me/{{ $waPhone }}?text={{ $waText }}" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm font-weight-bold mr-1">
            <i class="fab fa-whatsapp mr-1"></i> WhatsApp
        </a>
        @endif
        <button type="button" class="btn btn-success btn-sm font-weight-bold mr-1" data-toggle="modal" data-target="#extendTenantModal">
            <i class="fas fa-calendar-plus mr-1"></i> Perpanjang
        </button>
        <form action="{{ route('superadmin.impersonate', $tenant->id) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-primary btn-sm font-weight-bold mr-1">
                <i class="fas fa-sign-in-alt mr-1"></i> Masuk sebagai Owner
            </button>
        </form>
        <form action="{{ route('superadmin.toggle-suspend', $tenant->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Ubah status suspend tenant ini?')">
            @csrf
            <button type="submit" class="btn btn-{{ $tenant->status === 'suspended' ? 'warning' : 'danger' }} btn-sm font-weight-bold">
                <i class="fas fa-{{ $tenant->status === 'suspended' ? 'unlock' : 'ban' }} mr-1"></i>
                {{ $tenant->status === 'suspended' ? 'Aktifkan' : 'Suspend' }}
            </button>
        </form>
    </div>
</div>

<!-- Row Kuota & Profil -->
<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-tachometer-alt mr-1"></i> Pemakaian Kuota Paket</h6>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <div class="d-flex justify-content-between small font-weight-bold mb-1">
                        <span>Transaksi Bulan Ini</span>
                        <span>{{ $monthlyTransactionsCount }} / {{ $trxLimit > 0 ? $trxLimit : 'Unlimited' }}</span>
                    </div>
                    @if($trxLimit > 0)
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-{{ $trxPct >= 90 ? 'danger' : ($trxPct >= 70 ? 'warning' : 'primary') }}" role="progressbar" style="width: {{ $trxPct }}%;" aria-valuenow="{{ $trxPct }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    @else
                    <span class="badge badge-success">Tanpa Batas</span>
                    @endif
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between small font-weight-bold mb-1">
                        <span>Akun User / Staf</span>
                        <span>{{ $usersCount }} / {{ $userLimit > 0 ? $userLimit : 'Unlimited' }}</span>
                    </div>
                    @if($userLimit > 0)
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-{{ $userPct >= 90 ? 'danger' : ($userPct >= 70 ? 'warning' : 'info') }}" role="progressbar" style="width: {{ $userPct }}%;" aria-valuenow="{{ $userPct }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    @else
                    <span class="badge badge-success">Tanpa Batas</span>
                    @endif
                </div>

                <div class="row text-center border-top pt-3">
                    <div class="col-4">
                        <div class="h5 font-weight-bold text-dark mb-0">{{ $totalTransactionsCount }}</div>
                        <div class="small text-muted">Total Trx</div>
                    </div>
                    <div class="col-4 border-left">
                        <div class="h5 font-weight-bold text-dark mb-0">{{ $customersCount }}</div>
                        <div class="small text-muted">Pelanggan</div>
                    </div>
                    <div class="col-4 border-left">
                        <div class="h5 font-weight-bold text-dark mb-0">{{ $servicesCount }}</div>
                        <div class="small text-muted">Layanan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-edit mr-1"></i> Profil & Catatan Internal CRM</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('superadmin.tenants.update', $tenant->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Nama Laundry *</label>
                            <input type="text" name="name" class="form-control form-control-sm" value="{{ old('name', $tenant->name) }}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Email Outlet</label>
                            <input type="email" name="email" class="form-control form-control-sm" value="{{ old('email', $tenant->email) }}">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">No. Telepon / WhatsApp</label>
                            <input type="text" name="phone" class="form-control form-control-sm" value="{{ old('phone', $tenant->phone) }}">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Alamat</label>
                            <input type="text" name="address" class="form-control form-control-sm" value="{{ old('address', $tenant->address) }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">Catatan Internal SuperAdmin (CRM)</label>
                        <textarea name="admin_notes" class="form-control form-control-sm" rows="3" placeholder="Catatan follow-up, kendala teknis, atau kesepakatan harga khusus...">{{ old('admin_notes', $tenant->admin_notes) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Daftar User & Verifikasi Email -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-users mr-1"></i> Daftar User & Status Verifikasi Email</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Verifikasi Email</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tenant->users as $u)
                    <tr>
                        <td class="font-weight-bold">{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td><span class="badge badge-info">{{ strtoupper($u->role) }}</span></td>
                        <td>
                            @if($u->hasVerifiedEmail())
                            <span class="badge badge-success"><i class="fas fa-check mr-1"></i> Terverifikasi</span>
                            <div class="small text-muted">{{ $u->email_verified_at->format('d/m/Y H:i') }}</div>
                            @else
                            <span class="badge badge-warning">Belum Diverifikasi</span>
                            @endif
                        </td>
                        <td class="text-right">
                            @if(!$u->hasVerifiedEmail())
                            <form action="{{ route('superadmin.tenants.users.verify', [$tenant->id, $u->id]) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm mr-1">
                                    <i class="fas fa-check-double mr-1"></i> Verifikasi Manual
                                </button>
                            </form>
                            <form action="{{ route('superadmin.tenants.users.resend-verification', [$tenant->id, $u->id]) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-envelope mr-1"></i> Kirim Ulang
                                </button>
                            </form>
                            @else
                            <span class="small text-muted">Lengkap</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Belum ada user pada tenant ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Riwayat Langganan & Invoice -->
<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-history mr-1"></i> Riwayat Langganan</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-striped mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Paket</th>
                                <th>Status</th>
                                <th>Berakhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tenant->subscriptions as $sub)
                            <tr>
                                <td class="font-weight-bold small">{{ $sub->plan?->name ?? '-' }}</td>
                                <td>
                                    <span class="badge badge-{{ $sub->status === 'active' ? 'success' : ($sub->status === 'trial' ? 'warning' : 'secondary') }}">
                                        {{ strtoupper($sub->status) }}
                                    </span>
                                </td>
                                <td class="small">{{ $sub->expires_at ? $sub->expires_at->format('d/m/Y') : 'Unlimited' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">Belum ada riwayat langganan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-receipt mr-1"></i> Riwayat Invoice SaaS</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-striped mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Invoice</th>
                                <th>Paket</th>
                                <th>Nominal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tenant->invoices as $inv)
                            <tr>
                                <td class="small font-weight-bold">{{ $inv->invoice_no }}</td>
                                <td class="small">{{ $inv->plan?->name ?? '-' }}</td>
                                <td class="small font-weight-bold">Rp {{ number_format($inv->amount, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge badge-{{ $inv->payment_status === 'paid' ? 'success' : ($inv->payment_status === 'pending' ? 'warning' : 'danger') }}">
                                        {{ strtoupper($inv->payment_status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">Belum ada invoice untuk tenant ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Audit Log Tenant -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-clipboard-list mr-1"></i> Audit Log Tenant Ini</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Admin</th>
                        <th>Aksi</th>
                        <th>Deskripsi</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($auditLogs as $log)
                    <tr>
                        <td class="small">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                        <td class="small">{{ $log->admin?->name ?? 'System' }}</td>
                        <td><span class="badge badge-secondary">{{ $log->action }}</span></td>
                        <td class="small">{{ $log->description }}</td>
                        <td class="small text-muted">{{ $log->ip_address ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Belum ada log aktivitas untuk tenant ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Perpanjang Langganan -->
<div class="modal fade" id="extendTenantModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title font-weight-bold">Perpanjang Langganan: {{ $tenant->name }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">&times;</button>
            </div>
            <form action="{{ route('superadmin.extend', $tenant->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold small text-dark">Pilih Paket:</label>
                        <select name="plan_id" id="detailPlanSelect" class="form-control" required>
                            @foreach($plans as $p)
                            <option value="{{ $p->id }}" data-price="{{ (int) $p->price }}" {{ $defaultPlanId == $p->id ? 'selected' : '' }}>
                                {{ $p->name }} - Rp {{ number_format($p->price, 0, ',', '.') }}/bln
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold small text-dark">Jumlah Hari Tambahan:</label>
                        <input type="number" name="days" class="form-control" value="30" min="1" max="3650" required>
                    </div>
                    <hr>
                    <div class="custom-control custom-checkbox mb-3">
                        <input type="checkbox" class="custom-control-input" id="detailRecordInvoice" name="record_invoice" value="1" checked>
                        <label class="custom-control-label font-weight-bold small text-dark" for="detailRecordInvoice">
                            Catat sebagai Invoice Lunas (Transfer Manual)
                        </label>
                    </div>
                    <div id="detailInvoiceBox" class="bg-light p-3 rounded border">
                        <div class="form-group">
                            <label class="font-weight-bold small text-dark">Nominal Pembayaran (Rp):</label>
                            <input type="number" name="invoice_amount" id="detailInvoiceAmount" class="form-control form-control-sm" value="{{ $defaultPlanPrice }}" min="0" step="1000">
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold small text-dark">Metode Pembayaran:</label>
                            <select name="payment_method" class="form-control form-control-sm">
                                <option value="manual_transfer">Transfer Bank Manual</option>
                                <option value="cash">Tunai / Cash</option>
                                <option value="qris_manual">QRIS Manual</option>
                                <option value="other">Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group mb-0">
                            <label class="font-weight-bold small text-dark">Catatan / Referensi Transfer:</label>
                            <input type="text" name="payment_notes" class="form-control form-control-sm" placeholder="Contoh: Transfer BCA a.n. Budi">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm font-weight-bold">Simpan Perpanjangan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    (function () {
        var cb = document.getElementById('detailRecordInvoice');
        var box = document.getElementById('detailInvoiceBox');
        var sel = document.getElementById('detailPlanSelect');
        var amt = document.getElementById('detailInvoiceAmount');

        if (cb && box) {
            cb.addEventListener('change', function () {
                box.style.display = cb.checked ? '' : 'none';
            });
        }
        if (sel && amt) {
            sel.addEventListener('change', function () {
                var opt = sel.options[sel.selectedIndex];
                if (opt) {
                    amt.value = opt.getAttribute('data-price') || '0';
                }
            });
        }
    })();
</script>
@endpush
