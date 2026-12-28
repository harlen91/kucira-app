@extends('layouts.admin')

@section('title', 'Detail Transaksi ' . $transaction->invoice_no)

@push('css')
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            .print-only {
                display: block !important;
            }

            .card {
                border: none !important;
                shadow: none !important;
            }
        }
    </style>
@endpush

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4 no-print">
        <h1 class="h3 mb-0 text-gray-800">Detail Transaksi</h1>
        <div class="btn-toolbar" role="toolbar">
            <!-- Cetak Struk Dropdown -->
            <div class="btn-group mr-2 shadow-sm">
                <a href="{{ route('transactions.print', [$transaction->id, 'autoprint' => '1']) }}" target="_blank"
                    class="btn btn-primary font-weight-bold">
                    <i class="fas fa-print fa-sm mr-1"></i> Cetak Struk
                </a>
                <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    <span class="sr-only">Toggle Dropdown</span>
                </button>
                <div class="dropdown-menu dropdown-menu-right shadow border-0">
                    <h6 class="dropdown-header font-weight-bold text-primary">Pilihan Format Cetak</h6>
                    <a class="dropdown-item py-2"
                        href="{{ route('transactions.print', [$transaction->id, 'format' => '58mm', 'autoprint' => '1']) }}"
                        target="_blank">
                        <i class="fas fa-receipt text-secondary mr-2"></i> Struk Thermal 58mm (Mini/Bluetooth)
                    </a>
                    <a class="dropdown-item py-2"
                        href="{{ route('transactions.print', [$transaction->id, 'format' => '80mm', 'autoprint' => '1']) }}"
                        target="_blank">
                        <i class="fas fa-receipt text-primary mr-2"></i> Struk Thermal 80mm (Desktop POS)
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item py-2" href="{{ route('transactions.print-label', $transaction->id) }}"
                        target="_blank">
                        <i class="fas fa-tags text-warning mr-2"></i> Label Tag Pakaian / Hanger
                    </a>
                    <a class="dropdown-item py-2" href="{{ route('transactions.print-a4', $transaction->id) }}"
                        target="_blank">
                        <i class="fas fa-file-invoice text-info mr-2"></i> Faktur Standar A4 / B2B
                    </a>
                </div>
            </div>

            <!-- Tombol WhatsApp -->
            <a href="{{ route('transactions.whatsapp', $transaction->id) }}" target="_blank"
                class="btn btn-success font-weight-bold shadow-sm mr-2">
                <i class="fab fa-whatsapp fa-sm mr-1"></i> Kirim WA
            </a>

            <a href="{{ route('transactions.index') }}" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Invoice #{{ $transaction->invoice_no }}</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-sm-6">
                            <h6 class="mb-3">Dari (Laundry):</h6>
                            <div><strong>{{ $currentTenant->name ?? 'Kucira' }}</strong></div>
                            <div>Admin / Karyawan: {{ $transaction->user->name }}</div>
                            <div>Tanggal: {{ $transaction->created_at->format('d M Y H:i') }}</div>
                        </div>
                        <div class="col-sm-6 text-sm-right">
                            <h6 class="mb-3">Kepada (Pelanggan):</h6>
                            <div><strong>{{ $transaction->customer->name }}</strong></div>
                            <div>Telepon: {{ $transaction->customer->phone }}</div>
                            <div>Alamat: {{ $transaction->customer->address }}</div>
                        </div>
                    </div>

                    <div class="table-responsive-sm">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="center">#</th>
                                    <th>Item / Layanan</th>
                                    <th class="right">Harga</th>
                                    <th class="center">Qty</th>
                                    <th class="right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaction->details as $detail)
                                    <tr>
                                        <td class="center">{{ $loop->iteration }}</td>
                                        <td class="left strong">{{ $detail->service->name }}</td>
                                        <td class="right">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                        <td class="center">{{ $detail->qty }} {{ $detail->service->unit }}</td>
                                        <td class="right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row mt-4">
                        <div class="col-lg-5 col-sm-6">
                            <div
                                class="alert alert-{{ $transaction->payment_status == 'Lunas' ? 'success' : 'warning' }} border-0 shadow-sm">
                                <div class="font-weight-bold">Status Pembayaran: {{ $transaction->payment_status }}</div>
                                <div class="small">Status Cucian: <span
                                        class="badge badge-info">{{ $transaction->status }}</span></div>
                                @if ($transaction->shelf_location)
                                    <div class="mt-2 text-primary font-weight-bold">
                                        <i class="fas fa-box"></i> LOKASI RAK: {{ $transaction->shelf_location }}
                                    </div>
                                @endif
                            </div>

                            @if ($transaction->payment_status != 'Lunas' && $transaction->status != 'Diambil')
                                <div class="card border-left-danger shadow-sm mb-3 no-print">
                                    <div class="card-body p-3">
                                        <div class="small font-weight-bold text-danger mb-2">PELUNASAN TAGIHAN</div>
                                        <p class="small text-dark mb-2">Sisa yang harus dibayar: <strong>Rp
                                                {{ number_format($transaction->total_price - $transaction->down_payment, 0, ',', '.') }}</strong>
                                        </p>
                                        <form action="{{ route('transactions.pay-full', $transaction->id) }}"
                                            method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm btn-block font-weight-bold"
                                                onclick="return confirm('Apakah pelanggan sudah membayar sisa tagihan secara penuh?')">
                                                LUNASKAN SEKARANG
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="col-lg-4 col-sm-5 ml-auto">
                            <table class="table table-clear text-dark">
                                <tbody>
                                    <tr>
                                        <td class="left"><strong>Total Tagihan</strong></td>
                                        <td class="right"><strong>Rp
                                                {{ number_format($transaction->total_price, 0, ',', '.') }}</strong></td>
                                    </tr>
                                    @if ($transaction->down_payment > 0)
                                        <tr>
                                            <td class="left text-info">Uang Muka (DP)</td>
                                            <td class="right text-info">- Rp
                                                {{ number_format($transaction->down_payment, 0, ',', '.') }}</td>
                                        </tr>
                                    @endif
                                    <tr class="bg-light">
                                        <td class="left font-weight-bold">Total Bayar (Sistem)</td>
                                        <td class="right font-weight-bold text-primary">Rp
                                            {{ number_format($transaction->paid_amount, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="left">Kembalian</td>
                                        <td class="right">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Update Status Form (No Print) -->
        <div class="col-lg-4 no-print">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Update Status & Kontrol Akurasi</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group text-dark">
                            <label class="font-weight-bold small">Status Cucian</label>
                            <select name="status" class="form-control">
                                <option value="Antrean" {{ $transaction->status == 'Antrean' ? 'selected' : '' }}>Antrean
                                </option>
                                <option value="Proses" {{ $transaction->status == 'Proses' ? 'selected' : '' }}>Proses
                                </option>
                                <option value="Selesai" {{ $transaction->status == 'Selesai' ? 'selected' : '' }}>Selesai
                                    (Di Rak)</option>
                                <option value="Diambil" {{ $transaction->status == 'Diambil' ? 'selected' : '' }}>Berakhir
                                    (Diambil Pelanggan)</option>
                            </select>
                        </div>

                        <div class="form-group text-dark">
                            <label class="font-weight-bold small">Lokasi Rak Penempatan</label>
                            <input type="text" name="shelf_location" class="form-control"
                                placeholder="Contoh: Rak A-1" value="{{ $transaction->shelf_location }}">
                            <small class="text-muted">Isi saat status cucian sudah 'Selesai'.</small>
                        </div>

                        <div class="form-group text-dark">
                            <label class="font-weight-bold small">Status Pembayaran</label>
                            <select name="payment_status" class="form-control">
                                <option value="Belum Lunas"
                                    {{ $transaction->payment_status == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas
                                </option>
                                <option value="DP (Sebagian)"
                                    {{ $transaction->payment_status == 'DP (Sebagian)' ? 'selected' : '' }}>DP (Sebagian)
                                </option>
                                <option value="Lunas" {{ $transaction->payment_status == 'Lunas' ? 'selected' : '' }}>
                                    Lunas (Sudah Bayar Penuh)</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block shadow-sm font-weight-bold py-2">SIMPAN
                            PERUBAHAN</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
