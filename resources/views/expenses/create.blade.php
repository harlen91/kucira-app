@extends('layouts.admin')

@section('title', 'Tambah Pengeluaran')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tambah Pengeluaran</h1>
    <a href="{{ route('expenses.index') }}" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Tambah Pengeluaran</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('expenses.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Tanggal Operasional</label>
                <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group text-dark">
                <label>Deskripsi Pengeluaran</label>
                <input type="text" name="description" class="form-control" placeholder="Contoh: Beli Deterjen, Bayar Listrik, Gaji Karyawan" required>
            </div>
            <div class="form-group text-dark">
                <label>Jumlah (Rupiah)</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Rp</span>
                    </div>
                    <input type="number" name="amount" class="form-control" placeholder="0" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary px-4 mt-3 shadow-sm font-weight-bold">SIMPAN PENGELUARAN</button>
        </form>
    </div>
</div>
@endsection
