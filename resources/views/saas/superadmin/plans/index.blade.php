@extends('layouts.admin')

@section('title', 'Kelola Paket Langganan SaaS')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Manajemen Paket Langganan</h1>
        <p class="text-muted small mb-0">Atur harga, kuota, fitur, dan status aktif paket. Perubahan otomatis tampil di landing page dan billing tenant.</p>
    </div>
    <div class="mt-2 mt-sm-0">
        <a href="{{ route('superadmin.plans.create') }}" class="btn btn-primary btn-sm shadow-sm font-weight-bold">
            <i class="fas fa-plus fa-sm mr-1"></i> Tambah Paket Baru
        </a>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Nama Paket</th>
                        <th>Harga</th>
                        <th>Kuota Outlet / User / Trx</th>
                        <th class="text-center">Tenant Aktif</th>
                        <th class="text-center">Fitur</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($plans as $plan)
                    <tr>
                        <td>
                            <div class="font-weight-bold text-dark">{{ $plan->name }}</div>
                            <div class="small text-muted">Slug: <code>{{ $plan->slug }}</code></div>
                        </td>
                        <td>
                            <div class="font-weight-bold text-primary">Rp {{ number_format($plan->price, 0, ',', '.') }}</div>
                            <div class="small text-muted">/{{ $plan->interval === 'yearly' ? 'tahun' : 'bulan' }}</div>
                        </td>
                        <td class="small">
                            <div>Outlet: <strong>{{ $plan->max_outlets === 0 ? 'Unlimited' : $plan->max_outlets }}</strong></div>
                            <div>User: <strong>{{ $plan->max_users === 0 ? 'Unlimited' : $plan->max_users }}</strong></div>
                            <div>Trx/bln: <strong>{{ $plan->max_transactions_monthly === 0 ? 'Unlimited' : number_format($plan->max_transactions_monthly, 0, ',', '.') }}</strong></div>
                        </td>
                        <td class="text-center font-weight-bold">{{ $plan->active_tenants_count }}</td>
                        <td class="text-center">{{ is_array($plan->features) ? count($plan->features) : 0 }} poin</td>
                        <td class="text-center">
                            <span class="badge badge-{{ $plan->is_active ? 'success' : 'secondary' }}">
                                {{ $plan->is_active ? 'AKTIF' : 'NONAKTIF' }}
                            </span>
                        </td>
                        <td class="text-right">
                            <a href="{{ route('superadmin.plans.edit', $plan->id) }}" class="btn btn-outline-primary btn-sm mr-1">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>
                            @if($plan->slug !== 'trial')
                            <form action="{{ route('superadmin.plans.toggle-active', $plan->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-{{ $plan->is_active ? 'warning' : 'success' }} btn-sm">
                                    {{ $plan->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            @else
                            <span class="badge badge-light border text-muted py-2 px-2">Paket Wajib</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada paket langganan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
