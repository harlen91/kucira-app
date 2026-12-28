@extends('layouts.admin')

@section('title', 'Laporan Transaksi')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Laporan Transaksi</h1>
</div>

<!-- Filter Panel -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Filter Laporan</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('reports.index') }}" method="GET">
            <div class="row items-center">
                <div class="col-md-3">
                    <div class="form-group mb-0">
                        <label class="small font-weight-bold">Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-control" value="{{ $start_date }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group mb-0">
                        <label class="small font-weight-bold">Tanggal Selesai</label>
                        <input type="date" name="end_date" class="form-control" value="{{ $end_date }}">
                    </div>
                </div>
                <div class="col-md-6 d-flex align-items-end mt-3 mt-md-0">
                    <button type="submit" class="btn btn-primary shadow-sm mr-2">
                        <i class="fas fa-filter fa-sm text-white-50 mr-1"></i> Filter
                    </button>
                    
                    <a href="{{ route('reports.pdf', ['start_date' => $start_date, 'end_date' => $end_date]) }}" class="btn btn-danger shadow-sm mr-2">
                        <i class="fas fa-file-pdf fa-sm text-white-50 mr-1"></i> PDF
                    </a>
                    
                    <a href="{{ route('reports.excel', ['start_date' => $start_date, 'end_date' => $end_date]) }}" class="btn btn-success shadow-sm">
                        <i class="fas fa-file-excel fa-sm text-white-50 mr-1"></i> Excel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Table Preview -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Pratinjau Data ({{ $transactions->count() }} Transaksi)</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    <tr>
                        <td>{{ $trx->invoice_no }}</td>
                        <td>{{ $trx->created_at->format('d/m/Y') }}</td>
                        <td>{{ $trx->customer->name }}</td>
                        <td>Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                        <td>{{ $trx->status }}</td>
                        <td>
                            <span class="badge badge-{{ $trx->payment_status == 'Lunas' ? 'success' : 'danger' }}">
                                {{ $trx->payment_status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted small">Tidak ada transaksi ditemukan pada rentang tanggal ini.</td>
                    </tr>
                    @endforelse
                </tbody>
                @if($transactions->isNotEmpty())
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-right">Total Pendapatan (Lunas)</th>
                        <th colspan="3" class="text-primary h5 font-weight-bold">
                            Rp {{ number_format($revenue, 0, ',', '.') }}
                        </th>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-right text-muted small">Total Biaya Bahan Baku (HPP)</th>
                        <th colspan="3" class="text-warning h5 font-weight-bold">
                            - Rp {{ number_format($total_material_cost, 0, ',', '.') }}
                        </th>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-right text-muted small">Total Pengeluaran Operasional</th>
                        <th colspan="3" class="text-danger h5 font-weight-bold">
                            - Rp {{ number_format($total_expenses, 0, ',', '.') }}
                        </th>
                    </tr>
                    <tr class="bg-light">
                        <th colspan="3" class="text-right">Laba Bersih Akhir</th>
                        <th colspan="3" class="text-success h4 font-weight-bold">
                            Rp {{ number_format($net_profit, 0, ',', '.') }}
                        </th>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
