@extends('layouts.admin')

@section('title', 'Manajemen Shift')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        @if(!$activeShift)
        <div class="card shadow mb-4 animated--grow-in">
            <div class="card-header py-3 bg-primary text-white text-center">
                <h6 class="m-0 font-weight-bold">Buka Kas (Mulai Shift)</h6>
            </div>
            <div class="card-body p-4 text-center">
                <p class="text-gray-600">Anda belum membuka shift hari ini. Silakan isi modal awal di laci kasir untuk mulai bertransaksi.</p>
                <form action="{{ route('shifts.open') }}" method="POST" class="mt-4">
                    @csrf
                    <div class="form-group text-dark">
                        <label class="font-weight-bold">Modal Awal Laci (Tunai)</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input type="number" name="start_balance" class="form-control form-control-lg text-center" placeholder="0" required autofocus>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg btn-block shadow font-weight-bold py-3 mt-4">
                        <i class="fas fa-play-circle mr-2"></i> BUKA KAS SEKARANG
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="card shadow border-left-success mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Status Shift Saat Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800 italic">SEDANG AKTIF</div>
                        <div class="small text-gray-500 mt-1">Dibuka pada: {{ date('d M Y, H:i', strtotime($activeShift->opened_at)) }}</div>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('shifts.close.form') }}" class="btn btn-danger shadow-sm font-weight-bold">
                            <i class="fas fa-sign-out-alt mr-2"></i> TUTUP SHIFT
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <div class="card shadow">
            <div class="card-header py-3 font-weight-bold text-primary">
                10 Riwayat Shift Terakhir
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover text-dark small mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Modal</th>
                                <th>Saldo</th>
                                <th>Selisih</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($history as $item)
                            <tr>
                                <td>{{ date('d/m/y', strtotime($item->opened_at)) }}</td>
                                <td>Rp{{ number_format($item->start_balance, 0, ',', '.') }}</td>
                                <td>Rp{{ number_format($item->end_balance_actual, 0, ',', '.') }}</td>
                                <td class="{{ $item->end_balance_actual != $item->end_balance_system ? 'text-danger font-weight-bold' : 'text-success' }}">
                                    {{ $item->end_balance_actual - $item->end_balance_system >= 0 ? '+' : '' }}
                                    Rp{{ number_format($item->end_balance_actual - $item->end_balance_system, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
