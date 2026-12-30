@extends('layouts.admin')

@section('title', 'Kelola Seluruh Tenant SaaS')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Manajemen Tenant Laundry</h1>
        <p class="text-muted small mb-0">Kelola seluruh outlet laundry, kuota, perpanjangan manual, dan status langganan.</p>
    </div>
    <div class="mt-2 mt-sm-0">
        <button type="button" class="btn btn-primary btn-sm shadow-sm font-weight-bold mr-1" data-toggle="modal" data-target="#createTenantModal">
            <i class="fas fa-plus fa-sm mr-1"></i> Tambah Tenant Manual
        </button>
        <a href="{{ route('superadmin.tenants.export', request()->query()) }}" class="btn btn-outline-success btn-sm shadow-sm font-weight-bold mr-1">
            <i class="fas fa-file-csv fa-sm mr-1"></i> Export CSV
        </a>
        <a href="{{ route('superadmin.dashboard') }}" class="btn btn-secondary btn-sm shadow-sm font-weight-bold">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Dashboard
        </a>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger border-0 shadow-sm">
    <div class="font-weight-bold mb-1">Periksa kembali data yang dikirim:</div>
    <ul class="mb-0 small">
        @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3 bg-white">
        <form method="GET" action="{{ route('superadmin.tenants') }}" class="form-inline flex-wrap">
            <input type="text" name="search" class="form-control form-control-sm mr-2 mb-2" placeholder="Cari nama / slug / email / HP..." value="{{ request('search') }}" style="min-width: 220px;">
            <select name="status" class="form-control form-control-sm mr-2 mb-2">
                <option value="">-- Semua Status --</option>
                <option value="trial" {{ request('status') === 'trial' ? 'selected' : '' }}>Trial</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
            <select name="plan_id" class="form-control form-control-sm mr-2 mb-2">
                <option value="">-- Semua Paket --</option>
                @foreach($plans as $p)
                <option value="{{ $p->id }}" {{ (string) request('plan_id') === (string) $p->id ? 'selected' : '' }}>
                    {{ $p->name }}
                </option>
                @endforeach
            </select>
            <div class="custom-control custom-checkbox mr-3 mb-2">
                <input type="checkbox" class="custom-control-input" id="filterExpiring" name="expiring" value="1" {{ request()->boolean('expiring') ? 'checked' : '' }}>
                <label class="custom-control-label small" for="filterExpiring">Jatuh tempo &le; 7 hari</label>
            </div>
            <button type="submit" class="btn btn-primary btn-sm mr-2 mb-2">Filter</button>
            @if(request()->hasAny(['search', 'status', 'plan_id', 'expiring']))
            <a href="{{ route('superadmin.tenants') }}" class="btn btn-link btn-sm mb-2">Reset</a>
            @endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Laundry</th>
                        <th>Kontak & Email</th>
                        <th>Paket Aktif</th>
                        <th>Status & Sisa Hari</th>
                        <th class="text-center">User / Trx</th>
                        <th>Aksi Manajemen</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tenants as $t)
                    <tr>
                        <td>{{ ($tenants->currentPage() - 1) * $tenants->perPage() + $loop->iteration }}</td>
                        <td>
                            <a href="{{ route('superadmin.tenants.show', $t->id) }}" class="font-weight-bold text-primary">
                                {{ $t->name }}
                            </a>
                            <div class="small text-muted">Slug: {{ $t->slug }}</div>
                        </td>
                        <td class="small">
                            <div><i class="fas fa-envelope mr-1 text-muted"></i> {{ $t->email ?? '-' }}</div>
                            <div><i class="fas fa-phone mr-1 text-muted"></i> {{ $t->phone ?? '-' }}</div>
                        </td>
                        <td>
                            <span class="badge badge-info">{{ $t->activeSubscription?->plan?->name ?? ($t->getCurrentPlan()->name ?? 'Trial') }}</span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $t->status === 'active' ? 'success' : ($t->status === 'trial' ? 'warning' : 'danger') }} mb-1">
                                {{ strtoupper($t->status) }}
                            </span>
                            <div class="small font-weight-bold">
                                {{ $t->getRemainingDays() }} hari tersisa
                            </div>
                        </td>
                        <td class="text-center small">
                            <div><strong>{{ $t->users_count }}</strong> user</div>
                            <div class="text-muted">{{ $t->transactions_count }} trx</div>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group" aria-label="Aksi tenant {{ $t->name }}">
                                <a href="{{ route('superadmin.tenants.show', $t->id) }}" class="btn btn-outline-primary" title="Detail Tenant 360">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <form action="{{ route('superadmin.impersonate', $t->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm" title="Login sebagai Owner Laundry">
                                        <i class="fas fa-sign-in-alt mr-1"></i> Masuk
                                    </button>
                                </form>

                                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#extendModal{{ $t->id }}" title="Perpanjang Masa Aktif">
                                    <i class="fas fa-calendar-plus"></i>
                                </button>

                                <form action="{{ route('superadmin.toggle-suspend', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status suspend tenant ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-{{ $t->status === 'suspended' ? 'warning' : 'danger' }}" title="{{ $t->status === 'suspended' ? 'Aktifkan Kembali' : 'Suspend Tenant' }}">
                                        <i class="fas fa-{{ $t->status === 'suspended' ? 'unlock' : 'ban' }}"></i>
                                    </button>
                                </form>
                            </div>

                            <!-- Modal Perpanjang Manual -->
                            <div class="modal fade" id="extendModal{{ $t->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header bg-success text-white">
                                            <h5 class="modal-title font-weight-bold">Perpanjang Langganan: {{ $t->name }}</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">&times;</button>
                                        </div>
                                        <form action="{{ route('superadmin.extend', $t->id) }}" method="POST">
                                            @csrf
                                            @php
                                                $defaultPlanId = $t->activeSubscription?->plan_id ?? $plans->firstWhere('slug', 'basic')?->id ?? $plans->first()?->id;
                                                $defaultPlanPrice = (int) ($plans->firstWhere('id', $defaultPlanId)?->price ?? 0);
                                            @endphp
                                            <div class="modal-body text-left">
                                                <div class="form-group">
                                                    <label class="font-weight-bold small text-dark">Pilih Paket:</label>
                                                    <select name="plan_id" class="form-control js-extend-plan-select" data-target-prefix="extend{{ $t->id }}" required>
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
                                                    <input type="checkbox" class="custom-control-input js-toggle-invoice-box" id="recordInvoice{{ $t->id }}" name="record_invoice" value="1" data-box="#invoiceFieldsExtend{{ $t->id }}" checked>
                                                    <label class="custom-control-label font-weight-bold small text-dark" for="recordInvoice{{ $t->id }}">
                                                        Catat sebagai Invoice Lunas (Transfer Manual)
                                                    </label>
                                                </div>
                                                <div id="invoiceFieldsExtend{{ $t->id }}" class="bg-light p-3 rounded border">
                                                    <div class="form-group">
                                                        <label class="font-weight-bold small text-dark">Nominal Pembayaran (Rp):</label>
                                                        <input type="number" name="invoice_amount" id="invoiceAmountextend{{ $t->id }}" class="form-control form-control-sm" value="{{ $defaultPlanPrice }}" min="0" step="1000">
                                                        <small class="text-muted">Otomatis mengikuti harga paket, bisa disesuaikan jika ada diskon.</small>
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
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada data tenant yang cocok.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $tenants->links() }}
        </div>
    </div>
</div>

<!-- Modal Tambah Tenant Manual -->
<div class="modal fade" id="createTenantModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-store mr-1"></i> Tambah Tenant Baru (Manual Onboarding)</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">&times;</button>
            </div>
            <form action="{{ route('superadmin.tenants.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Nama Laundry *</label>
                            <input type="text" name="laundry_name" class="form-control form-control-sm" value="{{ old('laundry_name') }}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Nama Owner *</label>
                            <input type="text" name="owner_name" class="form-control form-control-sm" value="{{ old('owner_name') }}" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="small font-weight-bold text-dark">Email Login Owner *</label>
                            <input type="email" name="email" class="form-control form-control-sm" value="{{ old('email') }}" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="small font-weight-bold text-dark">No. WhatsApp / Telepon *</label>
                            <input type="text" name="phone" class="form-control form-control-sm" value="{{ old('phone') }}" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="small font-weight-bold text-dark">Password Awal *</label>
                            <input type="password" name="password" class="form-control form-control-sm" minlength="6" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">Alamat Outlet</label>
                        <input type="text" name="address" class="form-control form-control-sm" value="{{ old('address') }}">
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Paket Awal</label>
                            <select name="plan_id" class="form-control form-control-sm js-extend-plan-select" data-target-prefix="createTenant">
                                @foreach($plans as $p)
                                <option value="{{ $p->id }}" data-price="{{ (int) $p->price }}" {{ $p->slug === 'trial' ? 'selected' : '' }}>
                                    {{ $p->name }} - Rp {{ number_format($p->price, 0, ',', '.') }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Durasi Aktif (Hari) *</label>
                            <input type="number" name="days" class="form-control form-control-sm" value="14" min="1" max="3650" required>
                        </div>
                    </div>
                    <div class="custom-control custom-checkbox mb-2">
                        <input type="checkbox" class="custom-control-input" id="markEmailVerified" name="mark_email_verified" value="1" checked>
                        <label class="custom-control-label small font-weight-bold text-dark" for="markEmailVerified">
                            Langsung tandai email owner terverifikasi
                        </label>
                    </div>
                    <div class="custom-control custom-checkbox mb-3">
                        <input type="checkbox" class="custom-control-input js-toggle-invoice-box" id="createRecordInvoice" name="record_invoice" value="1" data-box="#invoiceFieldsCreate">
                        <label class="custom-control-label small font-weight-bold text-dark" for="createRecordInvoice">
                            Catat sebagai Invoice Lunas (jika langsung bayar paket berbayar)
                        </label>
                    </div>
                    <div id="invoiceFieldsCreate" class="bg-light p-3 rounded border mb-3" style="display: none;">
                        <div class="form-row">
                            <div class="form-group col-md-4 mb-0">
                                <label class="small font-weight-bold text-dark">Nominal (Rp)</label>
                                <input type="number" name="invoice_amount" id="invoiceAmountcreateTenant" class="form-control form-control-sm" value="0" min="0" step="1000">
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
                    <div class="form-group mb-0">
                        <label class="small font-weight-bold text-dark">Catatan Internal CRM (Hanya SuperAdmin)</label>
                        <textarea name="admin_notes" class="form-control form-control-sm" rows="2" placeholder="Asal lead, kontak PIC, kesepakatan khusus...">{{ old('admin_notes') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm font-weight-bold">Buat Tenant</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    (function () {
        document.querySelectorAll('.js-toggle-invoice-box').forEach(function (cb) {
            cb.addEventListener('change', function () {
                var box = document.querySelector(cb.getAttribute('data-box'));
                if (box) {
                    box.style.display = cb.checked ? '' : 'none';
                }
            });
        });

        document.querySelectorAll('.js-extend-plan-select').forEach(function (sel) {
            sel.addEventListener('change', function () {
                var selected = sel.options[sel.selectedIndex];
                var price = selected ? selected.getAttribute('data-price') : '0';
                var target = document.getElementById('invoiceAmount' + sel.getAttribute('data-target-prefix'));
                if (target) {
                    target.value = price || '0';
                }
            });
        });
    })();
</script>
@endpush
