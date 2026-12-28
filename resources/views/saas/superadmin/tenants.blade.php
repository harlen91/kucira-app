@extends('layouts.admin')

@section('title', 'Kelola Seluruh Tenant SaaS')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Manajemen Tenant Laundry</h1>
        <p class="text-muted small mb-0">Daftar seluruh outlet laundry yang berlangganan pada platform Anda.</p>
    </div>
    <div>
        <a href="{{ route('superadmin.dashboard') }}" class="btn btn-secondary btn-sm shadow-sm font-weight-bold">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
    <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3 bg-white d-flex flex-wrap justify-content-between align-items-center">
        <form method="GET" action="{{ route('superadmin.tenants') }}" class="form-inline my-1">
            <input type="text" name="search" class="form-control form-control-sm mr-2" placeholder="Cari laundry / email..." value="{{ request('search') }}">
            <select name="status" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                <option value="">-- Semua Status --</option>
                <option value="trial" {{ request('status') === 'trial' ? 'selected' : '' }}>Trial</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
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
                        <th>User Staf</th>
                        <th>Aksi Manajemen</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tenants as $t)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong class="text-dark">{{ $t->name }}</strong>
                            <div class="small text-muted">Slug: {{ $t->slug }}</div>
                        </td>
                        <td class="small">
                            <div><i class="fas fa-envelope mr-1 text-muted"></i> {{ $t->email ?? '-' }}</div>
                            <div><i class="fas fa-phone mr-1 text-muted"></i> {{ $t->phone ?? '-' }}</div>
                        </td>
                        <td>
                            <span class="badge badge-info">{{ $t->getCurrentPlan()->name ?? 'Trial' }}</span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $t->status === 'active' ? 'success' : ($t->status === 'trial' ? 'warning' : 'danger') }} mb-1">
                                {{ strtoupper($t->status) }}
                            </span>
                            <div class="small font-weight-bold">
                                {{ $t->getRemainingDays() }} hari tersisa
                            </div>
                        </td>
                        <td class="text-center font-weight-bold">
                            {{ $t->users->count() }}
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <!-- Impersonate / Login as Tenant -->
                                <form action="{{ route('superadmin.impersonate', $t->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm" title="Login sebagai Owner Laundry">
                                        <i class="fas fa-sign-in-alt mr-1"></i> Masuk
                                    </button>
                                </form>

                                <!-- Button Modal Perpanjang Manual -->
                                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#extendModal{{ $t->id }}" title="Perpanjang Masa Aktif">
                                    <i class="fas fa-calendar-plus"></i>
                                </button>

                                <!-- Toggle Suspend -->
                                <form action="{{ route('superadmin.toggle-suspend', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status suspend tenant ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-{{ $t->status === 'suspended' ? 'warning' : 'danger' }}" title="{{ $t->status === 'suspended' ? 'Aktifkan Kembali' : 'Suspend Tenant' }}">
                                        <i class="fas fa-{{ $t->status === 'suspended' ? 'unlock' : 'ban' }}"></i>
                                    </button>
                                </form>
                            </div>

                            <!-- Modal Perpanjang Manual -->
                            <div class="modal fade" id="extendModal{{ $t->id }}" tabindex="-1" role="dialog">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header bg-success text-white">
                                            <h5 class="modal-title font-weight-bold">Perpanjang Langganan: {{ $t->name }}</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                        </div>
                                        <form action="{{ route('superadmin.extend', $t->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body text-left">
                                                <div class="form-group">
                                                    <label class="font-weight-bold small text-dark">Pilih Paket:</label>
                                                    <select name="plan_id" class="form-control" required>
                                                        @foreach($plans as $p)
                                                        <option value="{{ $p->id }}" {{ $t->getCurrentPlan()?->id == $p->id ? 'selected' : '' }}>
                                                            {{ $p->name }} - Rp {{ number_format($p->price, 0, ',', '.') }}/bln
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label class="font-weight-bold small text-dark">Jumlah Hari Tambahan:</label>
                                                    <input type="number" name="days" class="form-control" value="30" min="1" required>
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
@endsection
