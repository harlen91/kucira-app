@extends('layouts.admin')

@section('title', 'Manajemen Stok Bahan')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Stok Bahan Operasional</h1>
    <a href="{{ route('inventories.create') }}" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Bahan Baru
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 font-weight-bold text-primary">
        Daftar Persediaan Toko
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered text-dark" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Bahan</th>
                        <th>Harga Beli (Satuan)</th>
                        <th>Stok Saat Ini</th>
                        <th>Satuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inventories as $inventory)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="font-weight-bold">{{ $inventory->name }}</td>
                        <td>Rp {{ number_format($inventory->unit_price, 0, ',', '.') }}</td>
                        <td class="h6 {{ $inventory->stock <= 2 ? 'text-danger font-weight-bold' : '' }}">
                            {{ $inventory->stock }}
                        </td>
                        <td>{{ $inventory->unit }}</td>
                        <td>
                            @if($inventory->stock <= 0)
                            <span class="badge badge-danger">Habis</span>
                            @elseif($inventory->stock <= 2)
                            <span class="badge badge-warning">Hampir Habis</span>
                            @else
                            <span class="badge badge-success">Tersedia</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('inventories.edit', $inventory->id) }}" class="btn btn-sm btn-info">Edit</a>
                            <form action="{{ route('inventories.destroy', $inventory->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data stok ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data inventori.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $inventories->links() }}
        </div>
    </div>
</div>
@endsection
