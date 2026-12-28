@extends('layouts.admin')

@section('title', 'Profil Saya')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Profil Saya</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Profile Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Akun</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Menampilkan Error Validasi -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group row">
                        <div class="col-sm-6 mb-3 mb-sm-0">
                            <label>Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-sm-6">
                            <label>Email Address</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Role</label>
                        <input type="text" class="form-control" value="{{ strtoupper($user->role) }}" disabled>
                        <small class="text-muted text-info font-italic">*Role hanya dapat diubah oleh Administrator melalui menu Kelola Pengguna.</small>
                    </div>

                    <hr>

                    <h6 class="font-weight-bold text-primary mb-3">Ganti Password (Opsional)</h6>
                    <div class="form-group row">
                        <div class="col-sm-6 mb-3 mb-sm-0">
                            <label>Password Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Isi jika ingin diubah">
                        </div>
                        <div class="col-sm-6">
                            <label>Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary shadow-sm px-4">
                            <i class="fas fa-save fa-sm text-white-50"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Info Column -->
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Status Profil</h6>
            </div>
            <div class="card-body text-center">
                <div class="mb-4">
                    <img class="img-profile rounded-circle" style="width: 150px;"
                        src="{{ asset('assets/img/undraw_profile.svg') }}">
                </div>
                <h5>{{ $user->name }}</h5>
                <p class="text-muted">{{ $user->email }}</p>
                <span class="badge badge-{{ $user->role == 'admin' ? 'danger' : 'info' }} p-2">
                    ROLE: {{ strtoupper($user->role) }}
                </span>
                <hr>
                <div class="text-left">
                    <small>Terdaftar Sejak: {{ $user->created_at->format('d M Y') }}</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
