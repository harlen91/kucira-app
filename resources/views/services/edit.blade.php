@extends('layouts.admin')

@section('title', 'Edit Layanan')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Layanan</h1>
    <a href="{{ route('services.index') }}" class="btn btn-secondary shadow-sm">Kembali</a>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('services.update', $service->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Nama Layanan</label>
                        <input type="text" name="name" class="form-control" value="{{ $service->name }}" required>
                    </div>
                    <div class="form-group">
                        <label>Satuan</label>
                        <select name="unit" class="form-control" required>
                            <option value="kg" {{ $service->unit == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                            <option value="pcs" {{ $service->unit == 'pcs' ? 'selected' : '' }}>Pcs / Satuan</option>
                            <option value="meter" {{ $service->unit == 'meter' ? 'selected' : '' }}>Meter</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Harga per Satuan</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input type="number" name="price" class="form-control" value="{{ $service->price }}" required>
                        </div>
                    </div>
                    <hr>
                    <h6 class="font-weight-bold text-dark mb-3">Pemakaian Bahan Baku (Opsional)</h6>
                    <p class="small text-muted mb-3">Tentukan berapa banyak bahan yang berkurang otomatis saat 1 unit layanan ini diproses.</p>
                    
                    @php
                        $mappedInventories = $service->inventories->pluck('pivot.usage_qty', 'id')->toArray();
                    @endphp

                    @forelse($inventories as $inventory)
                    <div class="form-group row align-items-center">
                        <label class="col-sm-6 col-form-label small font-weight-bold text-dark">{{ $inventory->name }} ({{ $inventory->unit }})</label>
                        <div class="col-sm-6">
                            <div class="input-group input-group-sm">
                                <input type="number" step="0.01" name="inventories[{{ $inventory->id }}]" 
                                       class="form-control" 
                                       value="{{ $mappedInventories[$inventory->id] ?? '' }}"
                                       placeholder="0">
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
                    <button type="submit" class="btn btn-info btn-block shadow-sm py-2 font-weight-bold">Update Layanan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
