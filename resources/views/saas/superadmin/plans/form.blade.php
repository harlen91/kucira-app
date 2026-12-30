@extends('layouts.admin')

@section('title', $plan->exists ? 'Edit Paket: ' . $plan->name : 'Tambah Paket Langganan')

@section('content')
@php
    $isEdit = $plan->exists;
    $isTrial = $isEdit && $plan->slug === 'trial';
    $featuresText = old('features_text', is_array($plan->features) ? implode("\n", $plan->features) : '');
@endphp

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">{{ $isEdit ? 'Edit Paket: ' . $plan->name : 'Tambah Paket Langganan Baru' }}</h1>
        <p class="text-muted small mb-0">Isi angka <code>0</code> pada batas kuota untuk menandakan Unlimited (tanpa batas).</p>
    </div>
    <a href="{{ route('superadmin.plans.index') }}" class="btn btn-secondary btn-sm shadow-sm font-weight-bold">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
    </a>
</div>

@if($errors->any())
<div class="alert alert-danger border-0 shadow-sm">
    <ul class="mb-0 small">
        @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ $isEdit ? route('superadmin.plans.update', $plan->id) : route('superadmin.plans.store') }}" method="POST">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="small font-weight-bold text-dark">Nama Paket *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $plan->name) }}" required>
                </div>
                <div class="form-group col-md-6">
                    <label class="small font-weight-bold text-dark">Slug *</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $plan->slug) }}" {{ $isTrial ? 'readonly' : 'required' }} placeholder="contoh: business-plus">
                    @if($isTrial)
                    <small class="text-muted">Slug paket trial dikunci untuk menjaga alur pendaftaran otomatis.</small>
                    @endif
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="small font-weight-bold text-dark">Harga (Rp) *</label>
                    <input type="number" name="price" class="form-control" value="{{ old('price', (int) $plan->price) }}" min="0" step="1000" required>
                </div>
                <div class="form-group col-md-6">
                    <label class="small font-weight-bold text-dark">Interval Penagihan *</label>
                    <select name="interval" class="form-control" required>
                        <option value="monthly" {{ old('interval', $plan->interval) === 'monthly' ? 'selected' : '' }}>Bulanan (Monthly)</option>
                        <option value="yearly" {{ old('interval', $plan->interval) === 'yearly' ? 'selected' : '' }}>Tahunan (Yearly)</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="small font-weight-bold text-dark">Maksimal Outlet (0 = Unlimited) *</label>
                    <input type="number" name="max_outlets" class="form-control" value="{{ old('max_outlets', $plan->max_outlets) }}" min="0" required>
                </div>
                <div class="form-group col-md-4">
                    <label class="small font-weight-bold text-dark">Maksimal User/Kasir (0 = Unlimited) *</label>
                    <input type="number" name="max_users" class="form-control" value="{{ old('max_users', $plan->max_users) }}" min="0" required>
                </div>
                <div class="form-group col-md-4">
                    <label class="small font-weight-bold text-dark">Maksimal Transaksi/Bulan (0 = Unlimited) *</label>
                    <input type="number" name="max_transactions_monthly" class="form-control" value="{{ old('max_transactions_monthly', $plan->max_transactions_monthly) }}" min="0" required>
                </div>
            </div>

            <div class="form-group">
                <label class="small font-weight-bold text-dark">Daftar Fitur (1 baris = 1 poin fitur)</label>
                <textarea name="features_text" class="form-control" rows="7" placeholder="1 Outlet / Cabang&#10;Hingga 3 Akun Kasir&#10;Cetak Struk Thermal">{{ $featuresText }}</textarea>
            </div>

            <div class="custom-control custom-checkbox mb-4">
                <input type="checkbox" class="custom-control-input" id="planActive" name="is_active" value="1" {{ old('is_active', $plan->is_active) ? 'checked' : '' }} {{ $isTrial ? 'disabled' : '' }}>
                <label class="custom-control-label font-weight-bold small text-dark" for="planActive">
                    Paket Aktif (ditampilkan pada halaman langganan & landing page)
                </label>
                @if($isTrial)
                <input type="hidden" name="is_active" value="1">
                @endif
            </div>

            <button type="submit" class="btn btn-primary font-weight-bold">
                <i class="fas fa-save mr-1"></i> {{ $isEdit ? 'Simpan Perubahan Paket' : 'Buat Paket' }}
            </button>
        </form>
    </div>
</div>
@endsection
