@extends('layouts.admin')

@section('title', 'Tutup Shift')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow mb-4 animated--grow-in">
            <div class="card-header py-3 bg-danger text-white text-center border-0">
                <h6 class="m-0 font-weight-bold">Tutup Shift Kasir</h6>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-info border-0 shadow-sm py-3 mb-4">
                    <p class="mb-1 text-center font-weight-bold"><i class="fas fa-info-circle mr-1"></i> Rekapitulasi Kas (Sistem)</p>
                    <div class="d-flex justify-content-between p-2">
                        <span>Modal Awal:</span>
                        <span class="font-weight-bold">Rp {{ number_format($activeShift->start_balance, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between p-2">
                        <span>Uang Masuk (Sistem):</span>
                        <span class="font-weight-bold text-success">Rp {{ number_format($totalCashSystem - $activeShift->start_balance, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between p-2 border-top border-info pt-2 h5 font-weight-bold text-primary mt-2">
                        <span>Total Harus Ada:</span>
                        <span>Rp {{ number_format($totalCashSystem, 0, ',', '.') }}</span>
                    </div>
                </div>

                <form action="{{ route('shifts.close') }}" method="POST">
                    @csrf
                    <div class="form-group text-dark">
                        <label class="font-weight-bold">Jumlah Uang Fisik (Di Laci)</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input type="number" name="end_balance_actual" class="form-control form-control-lg text-center" 
                                placeholder="Hitung uang tunai di laci Anda" required autofocus>
                        </div>
                        <small class="text-muted text-center d-block mt-2 font-italic border-top pt-2 mt-3">Sistem akan menghitung selisih uang secara otomatis setelah Anda menekan tombol di bawah.</small>
                    </div>
                    <button type="submit" class="btn btn-danger btn-lg btn-block shadow font-weight-bold py-3 mt-4" 
                        onclick="return confirm('Apakah Anda yakin data uang fisik sudah benar dan ingin menutup shift hari ini?')">
                        <i class="fas fa-power-off mr-2"></i> TUTUP KAS & SELESAI
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
