@extends('layouts.admin')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tambah Pengguna Baru</h1>
    <a href="{{ route('users.index') }}" class="btn btn-secondary shadow-sm">Kembali</a>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Pengguna</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required>
                    </div>
                    <div class="form-group">
                        <label>Email (Username)</label>
                        <input type="email" name="email" class="form-control" placeholder="example@laundry.com" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Min 6 Karakter" required>
                    </div>
                    <div class="form-group">
                        <label>Role / Hak Akses</label>
                        <select name="role" class="form-control" required>
                            <option value="kasir">Kasir (Hanya POS & Riwayat)</option>
                            <option value="admin">Admin (Akses Penuh)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block shadow-sm">Simpan Pengguna</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
