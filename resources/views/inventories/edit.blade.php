@extends('layouts.admin')

@section('title', 'Edit Stok')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Bahan Operasional</h1>
    <a href="{{ route('inventories.index') }}" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 font-weight-bold text-primary">
        Form Edit Stok
    </div>
    <div class="card-body">
        <form action="{{ route('inventories.update', $inventory->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group text-dark">
                        <label>Nama Bahan / Barang</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $inventory->name) }}" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group text-dark">
                        <label>Jumlah Stok</label>
                        <input type="number" step="0.1" name="stock" class="form-control" value="{{ old('stock', $inventory->stock) }}" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group text-dark">
                        <label>Satuan</label>
                        <input type="text" name="unit" class="form-control" value="{{ old('unit', $inventory->unit) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group text-dark">
                        <label>Harga Beli (per Satuan)</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input type="number" name="unit_price" class="form-control" value="{{ old('unit_price', $inventory->unit_price) }}" required>
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary px-4 shadow-sm font-weight-bold">UPDATE DATA STOK</button>
        </form>
    </div>
</div>
@endsection
