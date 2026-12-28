@extends('layouts.admin')

@section('title', 'Tambah Layanan')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tambah Layanan Baru</h1>
    <a href="{{ route('services.index') }}" class="btn btn-secondary shadow-sm">Kembali</a>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Layanan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('services.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Nama Layanan</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Cuci Komplit" required>
                    </div>
                    <div class="form-group">
                        <label>Satuan</label>
                        <select name="unit" class="form-control" required>
                            <option value="kg">Kilogram (kg)</option>
                            <option value="pcs">Pcs / Satuan</option>
                            <option value="meter">Meter</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Harga per Satuan</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input type="number" name="price" class="form-control" placeholder="0" required>
                        </div>
                    </div>
                    <hr>
                    <h6 class="font-weight-bold text-dark mb-3">Pemakaian Bahan Baku (Opsional)</h6>
                    <p class="small text-muted mb-3">Tentukan berapa banyak bahan yang berkurang otomatis saat 1 unit layanan ini diproses.</p>
                    
                    @forelse($inventories as $inventory)
                    <div class="form-group row align-items-center">
                        <label class="col-sm-6 col-form-label small font-weight-bold text-dark">{{ $inventory->name }} ({{ $inventory->unit }})</label>
                        <div class="col-sm-6">
                            <div class="input-group input-group-sm">
                                <input type="number" step="0.01" name="inventories[{{ $inventory->id }}]" class="form-control" placeholder="0">
                                <div class="input-group-append">
                                    <span class="input-group-text">{{ $inventory->unit }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="alert alert-light border small">Tidak ada data inventori tersedia.</div>
                    @endforelse

                    <hr class="mt-4">
                    <button type="submit" class="btn btn-primary btn-block shadow-sm py-2 font-weight-bold">Simpan Layanan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
