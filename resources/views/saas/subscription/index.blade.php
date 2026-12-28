@extends('layouts.admin')

@section('title', 'Langganan & Tagihan SaaS')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Paket Langganan & Tagihan</h1>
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

<!-- Status Paket Saat Ini -->
<div class="row mb-4">
    <div class="col-lg-8">
        <div class="card shadow border-left-primary h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Status Akun Laundry Anda
                        </div>
                        <div class="h4 mb-1 font-weight-bold text-gray-800">
                            {{ $tenant->name }} 
                            <span class="badge badge-{{ $tenant->status === 'active' ? 'success' : ($tenant->status === 'trial' ? 'warning' : 'danger') }} ml-2">
                                {{ strtoupper($tenant->status) }}
                            </span>
                        </div>
                        <div class="text-muted small mb-3">
                            Paket Saat Ini: <strong class="text-dark">{{ $currentPlan->name ?? 'Free Trial' }}</strong>
                            @if($tenant->status === 'trial' && $tenant->trial_ends_at)
                                (Berakhir pada: {{ $tenant->trial_ends_at->format('d M Y') }} - <strong>{{ $tenant->getRemainingDays() }} hari lagi</strong>)
                            @elseif($activeSubscription && $activeSubscription->expires_at)
                                (Masa aktif hingga: {{ $activeSubscription->expires_at->format('d M Y') }} - <strong>{{ $tenant->getRemainingDays() }} hari lagi</strong>)
                            @endif
                        </div>

                        <!-- Progress Kuota Transaksi Bulanan -->
                        <div class="mt-3">
                            <div class="d-flex justify-content-between small font-weight-bold mb-1">
                                <span>Pemakaian Transaksi Bulan Ini</span>
                                <span>
                                    {{ $monthlyTransactionsCount }} / 
                                    {{ ($currentPlan->max_transactions_monthly ?? 0) === 0 ? 'Unlimited' : $currentPlan->max_transactions_monthly }}
                                </span>
                            </div>
                            @php
                                $maxTrx = $currentPlan->max_transactions_monthly ?? 0;
                                $percent = $maxTrx > 0 ? min(100, round(($monthlyTransactionsCount / $maxTrx) * 100)) : 10;
                            @endphp
                            <div class="progress progress-sm mr-2">
                                <div class="progress-bar bg-{{ $percent > 85 ? 'danger' : 'info' }}" role="progressbar" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto d-none d-md-block pl-3">
                        <i class="fas fa-crown fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mt-3 mt-lg-0">
        <div class="card shadow h-100">
            <div class="card-header py-3 bg-light">
                <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-users-cog mr-2"></i> Batas Pengguna & Cabang</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2 small">
                    <span>Jumlah Akun Staf / Kasir:</span>
                    <strong>{{ $usersCount }} / {{ ($currentPlan->max_users ?? 0) === 0 ? 'Unlimited' : $currentPlan->max_users }}</strong>
                </div>
                <div class="d-flex justify-content-between small">
                    <span>Maksimal Cabang:</span>
                    <strong>1 / {{ ($currentPlan->max_outlets ?? 0) === 0 ? 'Unlimited' : $currentPlan->max_outlets }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pilihan Upgrade / Perpanjang Paket -->
<div class="card shadow mb-4">
    <div class="card-header py-3 bg-primary text-white d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold"><i class="fas fa-arrow-circle-up mr-2"></i> Pilih Paket untuk Upgrade / Perpanjang Langganan</h6>
    </div>
    <div class="card-body p-4">
        <div class="row">
            @foreach($plans as $plan)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border-{{ $plan->slug === 'pro' ? 'primary' : 'secondary' }} shadow-sm">
                    <div class="card-header text-center bg-{{ $plan->slug === 'pro' ? 'primary text-white' : 'light' }} py-3">
                        <h5 class="font-weight-bold mb-0">{{ $plan->name }}</h5>
                        <div class="h4 font-weight-bold mt-2 mb-0">
                            Rp {{ number_format($plan->price, 0, ',', '.') }}
                            <small class="small">/bln</small>
                        </div>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <ul class="list-unstyled small mb-4 flex-grow-1">
                            @if($plan->features)
                                @foreach($plan->features as $feat)
                                <li class="mb-2"><i class="fas fa-check text-success mr-2"></i> {{ $feat }}</li>
                                @endforeach
                            @endif
                        </ul>

                        <form action="{{ route('subscription.checkout') }}" method="POST">
                            @csrf
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <button type="submit" class="btn btn-{{ $plan->slug === 'pro' ? 'primary' : 'outline-primary' }} btn-block font-weight-bold py-2 shadow-sm">
                                <i class="fas fa-shopping-cart mr-1"></i> Pilih Paket Ini
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Riwayat Tagihan / Invoice SaaS -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-history mr-2"></i> Riwayat Invoice & Pembayaran Langganan</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" width="100%">
                <thead class="bg-light">
                    <tr>
                        <th>No. Invoice</th>
                        <th>Paket</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                    <tr>
                        <td class="font-weight-bold">{{ $inv->invoice_no }}</td>
                        <td>{{ $inv->plan->name }}</td>
                        <td>Rp {{ number_format($inv->amount, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge badge-{{ $inv->payment_status === 'paid' ? 'success' : ($inv->payment_status === 'pending' ? 'warning' : 'danger') }}">
                                {{ strtoupper($inv->payment_status) }}
                            </span>
                        </td>
                        <td>{{ $inv->created_at->format('d M Y H:i') }}</td>
                        <td>
                            @if($inv->payment_status === 'pending')
                            <a href="{{ route('subscription.pay', $inv->id) }}" class="btn btn-sm btn-primary font-weight-bold">
                                Bayar Sekarang
                            </a>
                            @else
                            <span class="text-success small font-weight-bold"><i class="fas fa-check-circle"></i> Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Belum ada riwayat tagihan berbayar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
