@extends('layouts.admin')

@section('title', 'Kelola Calon Customer (Leads CRM)')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Calon Customer (Leads CRM)</h1>
        <p class="text-muted small mb-0">Kelola prospek outlet laundry dan kirim penawaran langsung melalui Email SMTP atau WhatsApp (Tanpa API).</p>
    </div>
    <div class="mt-2 mt-sm-0">
        <button type="button" class="btn btn-primary btn-sm shadow-sm font-weight-bold mr-1" data-toggle="modal" data-target="#createLeadModal">
            <i class="fas fa-plus fa-sm mr-1"></i> Tambah Calon Customer
        </button>
        <a href="{{ route('superadmin.leads.export', request()->query()) }}" class="btn btn-outline-success btn-sm shadow-sm font-weight-bold mr-1">
            <i class="fas fa-file-csv fa-sm mr-1"></i> Export CSV
        </a>
        <a href="{{ route('superadmin.dashboard') }}" class="btn btn-secondary btn-sm shadow-sm font-weight-bold">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Dashboard
        </a>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger border-0 shadow-sm">
    <div class="font-weight-bold mb-1">Periksa kembali data yang dikirim:</div>
    <ul class="mb-0 small">
        @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- KPI Ringkas Pipeline -->
<div class="row mb-3">
    <div class="col-xl col-md-4 col-sm-6 mb-3">
        <div class="card border-left-primary shadow-sm h-100 py-2">
            <div class="card-body py-2">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Prospek</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl col-md-4 col-sm-6 mb-3">
        <div class="card border-left-info shadow-sm h-100 py-2">
            <div class="card-body py-2">
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Prospek Baru</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['new'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl col-md-4 col-sm-6 mb-3">
        <div class="card border-left-warning shadow-sm h-100 py-2">
            <div class="card-body py-2">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Dalam Follow-Up</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['in_progress'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl col-md-6 col-sm-6 mb-3">
        <div class="card border-left-success shadow-sm h-100 py-2">
            <div class="card-body py-2">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Terkonversi</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['converted'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl col-md-6 col-sm-12 mb-3">
        <div class="card border-left-danger shadow-sm h-100 py-2">
            <div class="card-body py-2">
                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Perlu Follow-Up</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    {{ $stats['follow_up_due'] }}
                    @if($stats['follow_up_due'] > 0)
                    <a href="{{ route('superadmin.leads.index', ['follow_up_due' => 1]) }}" class="small font-weight-bold ml-1">Lihat</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 bg-white">
        <form method="GET" action="{{ route('superadmin.leads.index') }}" class="form-inline flex-wrap">
            <input type="text" name="search" class="form-control form-control-sm mr-2 mb-2" placeholder="Cari laundry / kontak / email / HP..." value="{{ request('search') }}" style="min-width: 230px;">
            <select name="status" class="form-control form-control-sm mr-2 mb-2">
                <option value="">-- Semua Status --</option>
                @foreach($statuses as $key => $meta)
                <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $meta['label'] }}</option>
                @endforeach
            </select>
            <select name="source" class="form-control form-control-sm mr-2 mb-2">
                <option value="">-- Semua Sumber --</option>
                @foreach($sources as $key => $label)
                <option value="{{ $key }}" {{ request('source') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <div class="custom-control custom-checkbox mr-3 mb-2">
                <input type="checkbox" class="custom-control-input" id="filterFollowUp" name="follow_up_due" value="1" {{ request()->boolean('follow_up_due') ? 'checked' : '' }}>
                <label class="custom-control-label small" for="filterFollowUp">Perlu follow-up hari ini</label>
            </div>
            <button type="submit" class="btn btn-primary btn-sm mr-2 mb-2">Filter</button>
            @if(request()->hasAny(['search', 'status', 'source', 'follow_up_due']))
            <a href="{{ route('superadmin.leads.index') }}" class="btn btn-link btn-sm mb-2">Reset</a>
            @endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Calon Laundry</th>
                        <th>Kontak PIC</th>
                        <th>Sumber & Paket</th>
                        <th>Status</th>
                        <th>Follow-Up & Outreach</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                    <tr>
                        <td>
                            <a href="{{ route('superadmin.leads.show', $lead->id) }}" class="font-weight-bold text-primary">
                                {{ $lead->laundry_name }}
                            </a>
                            <div class="small text-muted">{{ $lead->city ?? 'Kota belum diisi' }}</div>
                        </td>
                        <td class="small">
                            <div class="font-weight-bold text-dark">{{ $lead->contact_name }}</div>
                            <div><i class="fas fa-envelope mr-1 text-muted"></i> {{ $lead->email ?? '-' }}</div>
                            <div><i class="fab fa-whatsapp mr-1 text-success"></i> {{ $lead->phone ?? '-' }}</div>
                        </td>
                        <td class="small">
                            <div>{{ $lead->sourceLabel() }}</div>
                            @if($lead->recommendedPlan)
                            <span class="badge badge-info mt-1">{{ $lead->recommendedPlan->name }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-{{ $lead->statusBadge() }}">{{ $lead->statusLabel() }}</span>
                            @if($lead->convertedTenant)
                            <div class="small mt-1">
                                <a href="{{ route('superadmin.tenants.show', $lead->convertedTenant->id) }}" class="font-weight-bold">Lihat Tenant</a>
                            </div>
                            @endif
                        </td>
                        <td class="small">
                            <div>
                                Jadwal:
                                @if($lead->next_follow_up_at)
                                    <strong class="{{ $lead->next_follow_up_at->isPast() && !in_array($lead->status, ['converted', 'lost']) ? 'text-danger' : '' }}">
                                        {{ $lead->next_follow_up_at->format('d/m/Y') }}
                                    </strong>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                            <div class="text-muted">
                                Dihubungi: {{ $lead->last_contacted_at ? $lead->last_contacted_at->diffForHumans() : 'Belum' }}
                                ({{ $lead->outreach_logs_count }}x)
                            </div>
                        </td>
                        <td class="text-right text-nowrap">
                            <a href="{{ route('superadmin.leads.show', $lead->id) }}" class="btn btn-primary btn-sm mr-1 mb-1">
                                <i class="fas fa-paper-plane mr-1"></i> Penawaran
                            </a>
                            <form action="{{ route('superadmin.leads.destroy', $lead->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data calon customer {{ $lead->laundry_name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm mb-1" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data calon customer yang sesuai filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $leads->links() }}
        </div>
    </div>
</div>

<!-- Modal Tambah Calon Customer -->
<div class="modal fade" id="createLeadModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-user-tie mr-1"></i> Tambah Calon Customer</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">&times;</button>
            </div>
            <form action="{{ route('superadmin.leads.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Nama Usaha Laundry *</label>
                            <input type="text" name="laundry_name" class="form-control form-control-sm" value="{{ old('laundry_name') }}" required placeholder="Contoh: Laundry Harum Sejati">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Nama Kontak / Owner *</label>
                            <input type="text" name="contact_name" class="form-control form-control-sm" value="{{ old('contact_name') }}" required placeholder="Contoh: Pak Andi">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="small font-weight-bold text-dark">Nomor WhatsApp / HP</label>
                            <input type="text" name="phone" class="form-control form-control-sm" value="{{ old('phone') }}" placeholder="0812xxxxxxxx">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="small font-weight-bold text-dark">Alamat Email</label>
                            <input type="email" name="email" class="form-control form-control-sm" value="{{ old('email') }}" placeholder="owner@laundry.com">
                        </div>
                        <div class="form-group col-md-4">
                            <label class="small font-weight-bold text-dark">Kota</label>
                            <input type="text" name="city" class="form-control form-control-sm" value="{{ old('city') }}" placeholder="Contoh: Medan">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="small font-weight-bold text-dark">Sumber Prospek *</label>
                            <select name="source" class="form-control form-control-sm" required>
                                @foreach($sources as $key => $label)
                                <option value="{{ $key }}" {{ old('source', 'manual') === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="small font-weight-bold text-dark">Status Pipeline *</label>
                            <select name="status" class="form-control form-control-sm" required>
                                @foreach($statuses as $key => $meta)
                                <option value="{{ $key }}" {{ old('status', 'new') === $key ? 'selected' : '' }}>{{ $meta['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="small font-weight-bold text-dark">Paket Rekomendasi</label>
                            <select name="recommended_plan_id" class="form-control form-control-sm">
                                <option value="">-- Pilih Paket --</option>
                                @foreach($plans as $p)
                                <option value="{{ $p->id }}" {{ (string) old('recommended_plan_id') === (string) $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} (Rp {{ number_format($p->price, 0, ',', '.') }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">Jadwal Follow-Up Berikutnya</label>
                        <input type="date" name="next_follow_up_at" class="form-control form-control-sm" value="{{ old('next_follow_up_at') }}">
                    </div>
                    <div class="form-group mb-0">
                        <label class="small font-weight-bold text-dark">Catatan Internal</label>
                        <textarea name="notes" class="form-control form-control-sm" rows="3" placeholder="Kebutuhan outlet, jumlah cabang, atau catatan hasil obrolan...">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm font-weight-bold">Simpan Calon Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
