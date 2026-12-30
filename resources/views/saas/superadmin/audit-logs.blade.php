@extends('layouts.admin')

@section('title', 'Audit Log Aktivitas SuperAdmin')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Audit Log Aktivitas SuperAdmin</h1>
        <p class="text-muted small mb-0">Jejak audit lengkap untuk setiap aksi sensitif (impersonate, suspend, ubah paket, invoice manual, dan pengumuman).</p>
    </div>
    <a href="{{ route('superadmin.dashboard') }}" class="btn btn-secondary btn-sm shadow-sm font-weight-bold">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Dashboard
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 bg-white">
        <form method="GET" action="{{ route('superadmin.audit-logs.index') }}" class="form-inline flex-wrap">
            <input type="text" name="search" class="form-control form-control-sm mr-2 mb-2" placeholder="Cari deskripsi / aksi / IP..." value="{{ request('search') }}" style="min-width: 200px;">
            <select name="action" class="form-control form-control-sm mr-2 mb-2">
                <option value="">-- Semua Aksi --</option>
                @foreach($actions as $act)
                <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>{{ $act }}</option>
                @endforeach
            </select>
            <select name="admin_id" class="form-control form-control-sm mr-2 mb-2">
                <option value="">-- Semua Admin --</option>
                @foreach($admins as $adm)
                <option value="{{ $adm->id }}" {{ (string) request('admin_id') === (string) $adm->id ? 'selected' : '' }}>{{ $adm->name }}</option>
                @endforeach
            </select>
            <select name="tenant_id" class="form-control form-control-sm mr-2 mb-2">
                <option value="">-- Semua Tenant --</option>
                @foreach($tenants as $tn)
                <option value="{{ $tn->id }}" {{ (string) request('tenant_id') === (string) $tn->id ? 'selected' : '' }}>{{ $tn->name }}</option>
                @endforeach
            </select>
            <input type="date" name="start_date" class="form-control form-control-sm mr-2 mb-2" value="{{ request('start_date') }}">
            <input type="date" name="end_date" class="form-control form-control-sm mr-2 mb-2" value="{{ request('end_date') }}">
            <button type="submit" class="btn btn-primary btn-sm mr-2 mb-2">Filter</button>
            @if(request()->hasAny(['search', 'action', 'admin_id', 'tenant_id', 'start_date', 'end_date']))
            <a href="{{ route('superadmin.audit-logs.index') }}" class="btn btn-link btn-sm mb-2">Reset</a>
            @endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-striped table-bordered mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Admin</th>
                        <th>Aksi</th>
                        <th>Deskripsi & Metadata</th>
                        <th>Tenant</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td class="small text-nowrap">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                        <td class="small font-weight-bold">{{ $log->admin?->name ?? 'System' }}</td>
                        <td>
                            @php
                                $badgeClass = str_contains($log->action, 'suspend') || str_contains($log->action, 'delete') || str_contains($log->action, 'failed')
                                    ? 'danger'
                                    : (str_contains($log->action, 'impersonat') ? 'warning' : (str_contains($log->action, 'paid') || str_contains($log->action, 'extend') || str_contains($log->action, 'created') ? 'success' : 'info'));
                            @endphp
                            <span class="badge badge-{{ $badgeClass }}">{{ $log->action }}</span>
                        </td>
                        <td class="small">
                            <div>{{ $log->description }}</div>
                            @if(!empty($log->metadata))
                            <div class="text-muted mt-1" style="font-size: 0.72rem;">
                                <code>{{ json_encode($log->metadata, JSON_UNESCAPED_UNICODE) }}</code>
                            </div>
                            @endif
                        </td>
                        <td class="small">
                            @if($log->tenant)
                            <a href="{{ route('superadmin.tenants.show', $log->tenant->id) }}">{{ $log->tenant->name }}</a>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $log->ip_address ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada catatan aktivitas audit log.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
