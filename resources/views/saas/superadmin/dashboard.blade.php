@extends('layouts.admin')

@section('title', 'SuperAdmin Platform Dashboard')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">SuperAdmin SaaS Platform Analytics</h1>
            <p class="text-muted small mb-0">Ringkasan performa bisnis, konversi tenant, dan antrean tindak lanjut Kucira.</p>
        </div>
        <div class="mt-2 mt-sm-0">
            <a href="{{ route('superadmin.leads.index') }}" class="btn btn-outline-primary btn-sm shadow-sm font-weight-bold mr-1">
                <i class="fas fa-user-tie fa-sm mr-1"></i> Calon Customer
            </a>
            <a href="{{ route('superadmin.tenants') }}" class="btn btn-primary btn-sm shadow-sm font-weight-bold mr-1">
                <i class="fas fa-store fa-sm mr-1"></i> Kelola Tenant
            </a>
            <a href="{{ route('superadmin.plans.index') }}" class="btn btn-outline-primary btn-sm shadow-sm font-weight-bold mr-1">
                <i class="fas fa-layer-group fa-sm mr-1"></i> Paket
            </a>
            <a href="{{ route('superadmin.audit-logs.index') }}" class="btn btn-outline-secondary btn-sm shadow-sm font-weight-bold">
                <i class="fas fa-clipboard-list fa-sm mr-1"></i> Audit Log
            </a>
        </div>
    </div>

    <!-- Row Metrik SaaS Utama -->
    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Monthly Recurring Revenue (MRR)
                            </div>
                            <div class="h4 mb-1 font-weight-bold text-gray-800">
                                Rp {{ number_format($mrr, 0, ',', '.') }}
                            </div>
                            <div class="small text-muted">
                                ARR: <strong>Rp {{ number_format($arr, 0, ',', '.') }}</strong>/tahun
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-sync fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Pendapatan Bulan Ini
                            </div>
                            <div class="h4 mb-1 font-weight-bold text-gray-800">
                                Rp {{ number_format($revenueThisMonth, 0, ',', '.') }}
                            </div>
                            <div class="small text-muted">
                                Total kumulatif: Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                                @if($revenueGrowthPct !== null)
                                    <span class="badge badge-{{ $revenueGrowthPct >= 0 ? 'success' : 'danger' }} ml-1">
                                        {{ $revenueGrowthPct >= 0 ? '+' : '' }}{{ $revenueGrowthPct }}% MoM
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wallet fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Tenant Berbayar Aktif
                            </div>
                            <div class="h4 mb-1 font-weight-bold text-gray-800">
                                {{ $activeTenants }} <span class="small text-muted font-weight-normal">/ {{ $totalTenants }} Total</span>
                            </div>
                            <div class="small text-muted">
                                Trial: {{ $trialTenants }} | Expired: {{ $expiredTenants }} | Suspended: {{ $suspendedTenants }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-store-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Konversi Trial ke Berbayar
                            </div>
                            <div class="h4 mb-1 font-weight-bold text-gray-800">
                                {{ number_format($conversionRate, 1, ',', '.') }}%
                            </div>
                            <div class="small text-muted">
                                Proporsi tenant yang aktif/pernah membayar
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Invoice Menunggu Bayar
                            </div>
                            <div class="h4 mb-1 font-weight-bold text-gray-800">
                                {{ $pendingInvoicesCount }} Invoice
                            </div>
                            <div class="small text-muted">
                                Nilai: Rp {{ number_format($pendingInvoicesAmount, 0, ',', '.') }}
                                <a href="{{ route('superadmin.invoices', ['status' => 'pending']) }}" class="ml-1 font-weight-bold">Tinjau</a>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-invoice-dollar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Jatuh Tempo &le; 7 Hari
                            </div>
                            <div class="h4 mb-1 font-weight-bold text-gray-800">
                                {{ $expiringSoonTenants->count() }} Tenant
                            </div>
                            <div class="small text-muted">
                                Perlu pengingat perpanjangan
                                <a href="{{ route('superadmin.tenants', ['expiring' => 1]) }}" class="ml-1 font-weight-bold">Lihat</a>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-hourglass-end fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row Grafik Analytics -->
    <div class="row">
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-area mr-1"></i> Tren Pendapatan SaaS (6 Bulan Terakhir)
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 290px;">
                        <canvas id="saasRevenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-pie mr-1"></i> Distribusi Tenant per Paket
                    </h6>
                </div>
                <div class="card-body d-flex flex-column justify-content-center">
                    @if(count($planDistributionCounts) > 0)
                        <div style="height: 230px; position: relative;">
                            <canvas id="planDistributionChart"></canvas>
                        </div>
                        <div class="mt-3 small">
                            @php
                                $palette = ['#0F5257', '#B45309', '#155E75', '#166534', '#52605D'];
                            @endphp
                            @foreach($planDistributionLabels as $idx => $label)
                                <span class="mr-3 d-inline-block mb-1">
                                    <i class="fas fa-circle mr-1" style="color: {{ $palette[$idx % count($palette)] }};"></i>
                                    {{ $label }} (<strong>{{ $planDistributionCounts[$idx] }}</strong>)
                                </span>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-muted py-5">Belum ada tenant aktif atau trial.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Antrean Jatuh Tempo <= 7 Hari -->
    @if($expiringSoonTenants->isNotEmpty())
    <div class="card shadow mb-4 border-left-warning">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-warning">
                <i class="fas fa-bell mr-1"></i> Antrean Jatuh Tempo (&le; 7 Hari)
            </h6>
            <a href="{{ route('superadmin.tenants', ['expiring' => 1]) }}" class="small font-weight-bold">Filter di Manajemen Tenant</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Nama Laundry</th>
                            <th>Paket</th>
                            <th>Status</th>
                            <th>Sisa Hari</th>
                            <th class="text-right">Tindak Lanjut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($expiringSoonTenants->take(8) as $exp)
                        @php
                            $waPhone = $exp->whatsappPhone();
                            $waText = rawurlencode("Halo {$exp->name}, masa aktif Kucira Anda tersisa {$exp->getRemainingDays()} hari lagi. Hubungi kami jika ingin memperpanjang langganan.");
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('superadmin.tenants.show', $exp->id) }}" class="font-weight-bold">
                                    {{ $exp->name }}
                                </a>
                            </td>
                            <td>{{ $exp->activeSubscription?->plan?->name ?? 'Trial' }}</td>
                            <td>
                                <span class="badge badge-{{ $exp->status === 'active' ? 'success' : 'warning' }}">
                                    {{ strtoupper($exp->status) }}
                                </span>
                            </td>
                            <td class="font-weight-bold text-danger">{{ $exp->getRemainingDays() }} hari</td>
                            <td class="text-right">
                                @if($waPhone)
                                <a href="https://wa.me/{{ $waPhone }}?text={{ $waText }}" target="_blank" rel="noopener" class="btn btn-success btn-sm mr-1">
                                    <i class="fab fa-whatsapp mr-1"></i> WA
                                </a>
                                @endif
                                <a href="{{ route('superadmin.tenants.show', $exp->id) }}" class="btn btn-outline-primary btn-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <!-- Pendaftaran Tenant Terbaru -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user-plus mr-1"></i> Pendaftaran Tenant Terbaru</h6>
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
                                        <td>
                                            <a href="{{ route('superadmin.tenants.show', $t->id) }}" class="font-weight-bold">
                                                {{ $t->name }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $t->status === 'active' ? 'success' : ($t->status === 'trial' ? 'warning' : 'danger') }}">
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
                    <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-receipt mr-1"></i> Pembayaran Invoice SaaS Terbaru</h6>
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
                                        <td>
                                            <a href="{{ route('superadmin.tenants.show', $inv->tenant_id) }}">
                                                {{ $inv->tenant?->name ?? '-' }}
                                            </a>
                                        </td>
                                        <td class="font-weight-bold text-success">Rp {{ number_format($inv->amount, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge badge-{{ $inv->payment_status === 'paid' ? 'success' : ($inv->payment_status === 'pending' ? 'warning' : 'danger') }}">
                                                {{ strtoupper($inv->payment_status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">Belum ada transaksi pembayaran.</td>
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

@push('js')
<script src="{{ asset('assets/vendor/chart.js/Chart.min.js') }}"></script>
<script>
    (function () {
        var revenueCanvas = document.getElementById('saasRevenueChart');
        if (revenueCanvas) {
            new Chart(revenueCanvas, {
                type: 'line',
                data: {
                    labels: @json($revenueChartLabels),
                    datasets: [{
                        label: 'Pendapatan Lunas',
                        lineTension: 0.3,
                        backgroundColor: 'rgba(15, 82, 87, 0.12)',
                        borderColor: '#0F5257',
                        pointRadius: 4,
                        pointBackgroundColor: '#0F5257',
                        pointBorderColor: '#FFFFFF',
                        pointHoverRadius: 5,
                        pointHoverBackgroundColor: '#B45309',
                        pointHoverBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        data: @json($revenueChartData)
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        xAxes: [{
                            gridLines: { display: false, drawBorder: false }
                        }],
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                maxTicksLimit: 5,
                                callback: function (val) { return 'Rp' + Number(val).toLocaleString('id-ID'); }
                            },
                            gridLines: { color: '#E2DDD2', zeroLineColor: '#E2DDD2', drawBorder: false, borderDash: [2] }
                        }]
                    },
                    legend: { display: false },
                    tooltips: {
                        backgroundColor: '#FFFFFF',
                        titleFontColor: '#475552',
                        bodyFontColor: '#16211F',
                        borderColor: '#E2DDD2',
                        borderWidth: 1,
                        xPadding: 12,
                        yPadding: 12,
                        displayColors: false,
                        callbacks: {
                            label: function (item) {
                                return 'Pendapatan: Rp' + Number(item.yLabel).toLocaleString('id-ID');
                            }
                        }
                    }
                }
            });
        }

        var planCanvas = document.getElementById('planDistributionChart');
        if (planCanvas) {
            new Chart(planCanvas, {
                type: 'doughnut',
                data: {
                    labels: @json($planDistributionLabels),
                    datasets: [{
                        data: @json($planDistributionCounts),
                        backgroundColor: ['#0F5257', '#B45309', '#155E75', '#166534', '#52605D'],
                        hoverBorderColor: '#FFFFFF',
                        borderWidth: 2
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    legend: { display: false },
                    cutoutPercentage: 65,
                    tooltips: {
                        backgroundColor: '#FFFFFF',
                        bodyFontColor: '#16211F',
                        borderColor: '#E2DDD2',
                        borderWidth: 1
                    }
                }
            });
        }
    })();
</script>
@endpush
