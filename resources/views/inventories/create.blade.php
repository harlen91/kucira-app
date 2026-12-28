@extends('layouts.admin')

@section('title', 'Tambah Stok')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tambah Bahan Operasional</h1>
    <a href="{{ route('inventories.index') }}" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 font-weight-bold text-primary">
        Form Tambah Stok
    </div>
    <div class="card-body">
        <form action="{{ route('inventories.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group text-dark">
                        <label>Nama Bahan / Barang</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Deterjen Liquid, Plastik Jumbo" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group text-dark">
                        <label>Jumlah Stok</label>
                        <input type="number" step="0.1" name="stock" class="form-control" placeholder="0" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group text-dark">
                        <label>Satuan</label>
                        <input type="text" name="unit" class="form-control" placeholder="Liter, Pcs, Kantong" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group text-dark">
                        <label>Harga Beli (per Satuan)</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input type="number" name="unit_price" class="form-control" placeholder="0" required>
                        </div>
                        <small class="text-muted">Guna menghitung Laba Bersih otomatis.</small>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary px-4 shadow-sm font-weight-bold">SIMPAN DATA STOK</button>
        </form>
    </div>
</div>
@endsection
