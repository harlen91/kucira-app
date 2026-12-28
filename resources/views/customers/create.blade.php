@extends('layouts.admin')

@section('title', 'Tambah Pelanggan')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tambah Pelanggan Baru</h1>
    <a href="{{ route('customers.index') }}" class="btn btn-secondary shadow-sm">Kembali</a>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Pelanggan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('customers.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Nama Pelanggan" required>
                    </div>
                    <div class="form-group">
                        <label>No Telepon / WhatsApp</label>
                        <input type="text" name="phone" class="form-control" placeholder="0812..." required>
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Alamat Lengkap"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block shadow-sm">Simpan Pelanggan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
