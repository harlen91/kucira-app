@extends('layouts.admin')

@section('title', 'Edit Pengeluaran')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Pengeluaran</h1>
    <a href="{{ route('expenses.index') }}" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Edit Pengeluaran</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('expenses.update', $expense->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Tanggal Operasional</label>
                <input type="date" name="date" class="form-control" value="{{ old('date', $expense->date) }}" required>
            </div>
            <div class="form-group text-dark">
                <label>Deskripsi Pengeluaran</label>
                <input type="text" name="description" class="form-control" value="{{ old('description', $expense->description) }}" required>
            </div>
            <div class="form-group text-dark">
                <label>Jumlah (Rupiah)</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Rp</span>
                    </div>
                    <input type="number" name="amount" class="form-control" value="{{ old('amount', $expense->amount) }}" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary px-4 mt-3 shadow-sm font-weight-bold">UPDATE PENGELUARAN</button>
        </form>
    </div>
</div>
@endsection
