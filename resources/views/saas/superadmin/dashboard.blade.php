@extends('layouts.admin')

@section('title', 'SuperAdmin Platform Dashboard')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">SuperAdmin SaaS Platform Analytics</h1>
            <p class="text-muted small mb-0">Ringkasan performa bisnis dan pertumbuhan langganan Kucira.</p>
        </div>
        <div>
            <a href="{{ route('superadmin.tenants') }}" class="btn btn-primary btn-sm shadow-sm font-weight-bold">
                <i class="fas fa-store fa-sm mr-1"></i> Kelola Seluruh Tenant
            </a>
        </div>
    </div>

    <!-- Row Metrik SaaS Utama -->
    <div class="row">
        <!-- MRR Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Monthly Recurring Revenue (MRR)
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">
                                Rp {{ number_format($mrr, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-sync fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Revenue Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Pendapatan Platform
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">
                                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Tenants Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Tenant Berbayar Aktif
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">
                                {{ $activeTenants }} <span class="small text-muted font-weight-normal">/ {{ $totalTenants }}
                                    Total</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-store-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Trial Tenants Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Tenant Dalam Masa Trial
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">
                                {{ $trialTenants }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-hourglass-half fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Pendaftaran Tenant Terbaru -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user-plus mr-1"></i> Pendaftaran Tenant
                        Terbaru</h6>
                    <a href="{{ route('superadmin.tenants') }}" class="small font-weight-bold">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Nama Laundry</th>
                                    <th>Status</th>
                                    <th>Paket</th>
                                    <th>Terdaftar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTenants as $t)
                                    <tr>
                                        <td class="font-weight-bold">{{ $t->name }}</td>
                                        <td>
                                            <span
                                                class="badge badge-{{ $t->status === 'active' ? 'success' : ($t->status === 'trial' ? 'warning' : 'danger') }}">
                                                {{ strtoupper($t->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $t->getCurrentPlan()->name ?? 'Trial' }}</td>
                                        <td class="small">{{ $t->created_at->diffForHumans() }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">Belum ada data tenant.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaksi Langganan Terbaru -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-receipt mr-1"></i> Pembayaran Invoice
                        SaaS Terbaru</h6>
                    <a href="{{ route('superadmin.invoices') }}" class="small font-weight-bold">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Invoice</th>
                                    <th>Tenant</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentInvoices as $inv)
                                    <tr>
                                        <td class="font-weight-bold small">{{ $inv->invoice_no }}</td>
                                        <td>{{ $inv->tenant->name }}</td>
                                        <td class="font-weight-bold text-success">Rp
                                            {{ number_format($inv->amount, 0, ',', '.') }}</td>
                                        <td>
                                            <span
                                                class="badge badge-{{ $inv->payment_status === 'paid' ? 'success' : 'warning' }}">
                                                {{ strtoupper($inv->payment_status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">Belum ada transaksi
                                            pembayaran.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
