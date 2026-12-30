@extends('layouts.admin')

@section('title', 'Seluruh Invoice SaaS')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Riwayat Pembayaran SaaS Platform</h1>
        <p class="text-muted small mb-0">Filter, export CSV, dan verifikasi pembayaran transfer manual secara aman.</p>
    </div>
    <div class="mt-2 mt-sm-0">
        <a href="{{ route('superadmin.invoices.export', request()->query()) }}" class="btn btn-outline-success btn-sm shadow-sm font-weight-bold mr-1">
            <i class="fas fa-file-csv fa-sm mr-1"></i> Export CSV
        </a>
        <a href="{{ route('superadmin.dashboard') }}" class="btn btn-secondary btn-sm shadow-sm font-weight-bold">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Dashboard
        </a>
    </div>
</div>

<!-- Ringkasan Nominal Terfilter -->
<div class="row mb-3">
    <div class="col-md-4 mb-3">
        <div class="card border-left-success shadow-sm h-100 py-2">
            <div class="card-body py-2">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Lunas (Terfilter)</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($paidTotal, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-left-warning shadow-sm h-100 py-2">
            <div class="card-body py-2">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Pending (Terfilter)</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($pendingTotal, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-left-primary shadow-sm h-100 py-2">
            <div class="card-body py-2">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Jumlah Invoice</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $filteredCount }} Transaksi</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 bg-white">
        <form method="GET" action="{{ route('superadmin.invoices') }}" class="form-inline flex-wrap">
            <input type="text" name="search" class="form-control form-control-sm mr-2 mb-2" placeholder="No. invoice / tenant / email..." value="{{ request('search') }}" style="min-width: 210px;">
            <select name="status" class="form-control form-control-sm mr-2 mb-2">
                <option value="">-- Semua Status --</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
            </select>
            <select name="plan_id" class="form-control form-control-sm mr-2 mb-2">
                <option value="">-- Semua Paket --</option>
                @foreach($plans as $p)
                <option value="{{ $p->id }}" {{ (string) request('plan_id') === (string) $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                @endforeach
            </select>
            <input type="date" name="start_date" class="form-control form-control-sm mr-2 mb-2" value="{{ request('start_date') }}" title="Tanggal mulai">
            <input type="date" name="end_date" class="form-control form-control-sm mr-2 mb-2" value="{{ request('end_date') }}" title="Tanggal selesai">
            <button type="submit" class="btn btn-primary btn-sm mr-2 mb-2">Filter</button>
            @if(request()->hasAny(['search', 'status', 'plan_id', 'start_date', 'end_date']))
            <a href="{{ route('superadmin.invoices') }}" class="btn btn-link btn-sm mb-2">Reset</a>
            @endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-bordered mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>No. Invoice</th>
                        <th>Tenant Laundry</th>
                        <th>Paket</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Metode & Catatan</th>
                        <th>Dibuat / Lunas</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                    <tr>
                        <td class="font-weight-bold small">{{ $inv->invoice_no }}</td>
                        <td>
                            <a href="{{ route('superadmin.tenants.show', $inv->tenant_id) }}" class="font-weight-bold">
                                {{ $inv->tenant?->name ?? '-' }}
                            </a>
                        </td>
                        <td class="small">{{ $inv->plan?->name ?? '-' }}</td>
                        <td class="font-weight-bold text-success">Rp {{ number_format($inv->amount, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge badge-{{ $inv->payment_status === 'paid' ? 'success' : ($inv->payment_status === 'pending' ? 'warning' : 'danger') }}">
                                {{ strtoupper($inv->payment_status) }}
                            </span>
                        </td>
                        <td class="small">
                            <div>{{ $inv->payment_method ? str_replace('_', ' ', strtoupper($inv->payment_method)) : '-' }}</div>
                            @if($inv->notes)
                            <div class="text-muted">{{ $inv->notes }}</div>
                            @endif
                        </td>
                        <td class="small">
                            <div>Buat: {{ $inv->created_at?->format('d/m/Y H:i') }}</div>
                            <div class="text-muted">Lunas: {{ $inv->paid_at ? $inv->paid_at->format('d/m/Y H:i') : '-' }}</div>
                        </td>
                        <td class="text-right">
                            @if($inv->payment_status === 'pending')
                            <button type="button" class="btn btn-success btn-sm mr-1 mb-1" data-toggle="modal" data-target="#markPaidModal{{ $inv->id }}">
                                <i class="fas fa-check mr-1"></i> Lunas
                            </button>
                            <form action="{{ route('superadmin.invoices.mark-failed', $inv->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tandai invoice {{ $inv->invoice_no }} sebagai gagal?')">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm mb-1" title="Tandai Gagal">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>

                            <div class="modal fade" id="markPaidModal{{ $inv->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content text-left">
                                        <div class="modal-header bg-success text-white">
                                            <h5 class="modal-title font-weight-bold">Konfirmasi Lunas: {{ $inv->invoice_no }}</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">&times;</button>
                                        </div>
                                        <form action="{{ route('superadmin.invoices.mark-paid', $inv->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <p class="small text-muted">
                                                    Konfirmasi pembayaran manual untuk <strong>{{ $inv->tenant?->name }}</strong> sejumlah <strong>Rp {{ number_format($inv->amount, 0, ',', '.') }}</strong>. Langganan akan langsung diaktifkan atau diperpanjang.
                                                </p>
                                                <div class="form-group">
                                                    <label class="small font-weight-bold text-dark">Metode Pembayaran</label>
                                                    <select name="payment_method" class="form-control form-control-sm">
                                                        <option value="manual_transfer">Transfer Bank Manual</option>
                                                        <option value="cash">Tunai / Cash</option>
                                                        <option value="qris_manual">QRIS Manual</option>
                                                        <option value="other">Lainnya</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label class="small font-weight-bold text-dark">Durasi Tambahan (Hari)</label>
                                                    <input type="number" name="days" class="form-control form-control-sm" value="30" min="1" max="3650" required>
                                                </div>
                                                <div class="form-group mb-0">
                                                    <label class="small font-weight-bold text-dark">Catatan / Referensi Transfer</label>
                                                    <input type="text" name="notes" class="form-control form-control-sm" placeholder="Contoh: BCA 30 Des 2026 a.n. Owner">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-success btn-sm font-weight-bold">Konfirmasi Lunas & Aktifkan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @else
                            <span class="small text-muted">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada transaksi invoice yang sesuai filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $invoices->links() }}
        </div>
    </div>
</div>
@endsection
