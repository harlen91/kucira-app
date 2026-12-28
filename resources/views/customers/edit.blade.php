@extends('layouts.admin')

@section('title', 'Edit Pelanggan')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Pelanggan</h1>
    <a href="{{ route('customers.index') }}" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Edit Pelanggan</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('customers.update', $customer->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $customer->name) }}" required>
            </div>
            <div class="form-group text-dark">
                <label>Nomor Telepon</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $customer->phone) }}" required>
            </div>
            <div class="form-group text-dark">
                <label>Alamat</label>
                <textarea name="address" class="form-control" rows="3" required>{{ old('address', $customer->address) }}</textarea>
            </div>
            <div class="form-group text-dark">
                <label>Poin Terkumpul</label>
                <input type="number" class="form-control" value="{{ $customer->points }}" disabled>
                <small class="text-muted font-italic text-info">*Poin otomatis bertambah saat transaksi selesai.</small>
            </div>
            <button type="submit" class="btn btn-primary px-4 mt-3">UPDATE PELANGGAN</button>
        </form>
    </div>
</div>
@endsection
