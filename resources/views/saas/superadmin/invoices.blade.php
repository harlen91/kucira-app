@extends('layouts.admin')

@section('title', 'Seluruh Invoice SaaS')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Riwayat Pembayaran SaaS Platform</h1>
        <p class="text-muted small mb-0">Seluruh transaksi invoice langganan dari seluruh tenant.</p>
    </div>
    <div>
        <a href="{{ route('superadmin.dashboard') }}" class="btn btn-secondary btn-sm shadow-sm font-weight-bold">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 bg-white">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-receipt mr-2"></i> Daftar Invoice Transaksi</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-bordered mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>No. Invoice</th>
                        <th>Tenant Laundry</th>
                        <th>Paket Langganan</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Tanggal Dibuat</th>
                        <th>Tanggal Lunas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                    <tr>
                        <td class="font-weight-bold">{{ $inv->invoice_no }}</td>
                        <td>{{ $inv->tenant->name }}</td>
                        <td>{{ $inv->plan->name }}</td>
                        <td class="font-weight-bold text-success">Rp {{ number_format($inv->amount, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge badge-{{ $inv->payment_status === 'paid' ? 'success' : ($inv->payment_status === 'pending' ? 'warning' : 'danger') }}">
                                {{ strtoupper($inv->payment_status) }}
                            </span>
                        </td>
                        <td class="small">{{ $inv->created_at->format('d/m/Y H:i') }}</td>
                        <td class="small">{{ $inv->paid_at ? $inv->paid_at->format('d/m/Y H:i') : '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada transaksi invoice.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $invoices->links() }}
        </div>
    </div>
</div>
@endsection
