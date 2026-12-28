@extends('layouts.admin')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Riwayat Transaksi</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Transaksi</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status Cucian</th>
                        <th>Status Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $trx)
                    <tr>
                        <td>{{ $trx->invoice_no }}</td>
                        <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $trx->customer->name }}</td>
                        <td>Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge badge-{{ $trx->status == 'Antrean' ? 'secondary' : ($trx->status == 'Proses' ? 'primary' : ($trx->status == 'Selesai' ? 'success' : 'info')) }}">
                                {{ $trx->status }}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $trx->payment_status == 'Lunas' ? 'success' : ($trx->payment_status == 'DP (Sebagian)' ? 'info' : 'danger') }}">
                                {{ $trx->payment_status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('transactions.show', $trx->id) }}" class="btn btn-sm btn-info">Detail / Update</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection
