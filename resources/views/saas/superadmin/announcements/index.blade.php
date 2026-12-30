@extends('layouts.admin')

@section('title', 'Pengumuman Broadcast ke Tenant')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Pengumuman Tenant (Broadcast Banner)</h1>
        <p class="text-muted small mb-0">Publikasikan informasi maintenance, fitur baru, atau promo langsung ke dashboard tenant sesuai target.</p>
    </div>
    <button type="button" class="btn btn-primary btn-sm shadow-sm font-weight-bold mt-2 mt-sm-0" data-toggle="modal" data-target="#createAnnouncementModal">
        <i class="fas fa-plus fa-sm mr-1"></i> Buat Pengumuman
    </button>
</div>

<div class="card shadow mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Judul & Pesan</th>
                        <th>Tipe</th>
                        <th>Target</th>
                        <th>Jadwal Tayang</th>
                        <th class="text-center">Ditutup</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($announcements as $ann)
                    <tr>
                        <td style="max-width: 300px;">
                            <div class="font-weight-bold text-dark">{{ $ann->title }}</div>
                            <div class="small text-muted">{{ \Illuminate\Support\Str::limit($ann->message, 100) }}</div>
                        </td>
                        <td>
                            <span class="badge badge-{{ $ann->type }}">{{ strtoupper($ann->type) }}</span>
                        </td>
                        <td class="small">
                            @if($ann->target_audience === 'plan')
                                Paket: <strong>{{ $ann->targetPlan?->name ?? '-' }}</strong>
                            @else
                                {{ strtoupper($ann->target_audience) }}
                            @endif
                        </td>
                        <td class="small">
                            <div>Mulai: {{ $ann->starts_at ? $ann->starts_at->format('d/m/Y H:i') : 'Segera' }}</div>
                            <div class="text-muted">Akhir: {{ $ann->ends_at ? $ann->ends_at->format('d/m/Y H:i') : 'Tanpa batas' }}</div>
                        </td>
                        <td class="text-center small font-weight-bold">{{ $ann->dismissed_by_users_count }} user</td>
                        <td class="text-center">
                            <span class="badge badge-{{ $ann->is_active ? 'success' : 'secondary' }}">
                                {{ $ann->is_active ? 'AKTIF' : 'NONAKTIF' }}
                            </span>
                        </td>
                        <td class="text-right">
                            <button type="button" class="btn btn-outline-primary btn-sm mr-1 mb-1" data-toggle="modal" data-target="#editAnnouncementModal{{ $ann->id }}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('superadmin.announcements.toggle-active', $ann->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-{{ $ann->is_active ? 'warning' : 'success' }} btn-sm mr-1 mb-1" title="{{ $ann->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <i class="fas fa-power-off"></i>
                                </button>
                            </form>
                            <form action="{{ route('superadmin.announcements.destroy', $ann->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengumuman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm mb-1" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>

                            <!-- Modal Edit -->
                            <div class="modal fade" id="editAnnouncementModal{{ $ann->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content text-left">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title font-weight-bold">Edit Pengumuman</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">&times;</button>
                                        </div>
                                        <form action="{{ route('superadmin.announcements.update', $ann->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label class="small font-weight-bold text-dark">Judul *</label>
                                                    <input type="text" name="title" class="form-control form-control-sm" value="{{ $ann->title }}" required>
                                                </div>
                                                <div class="form-group">
                                                    <label class="small font-weight-bold text-dark">Pesan *</label>
                                                    <textarea name="message" class="form-control form-control-sm" rows="3" required>{{ $ann->message }}</textarea>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-6">
                                                        <label class="small font-weight-bold text-dark">Tipe</label>
                                                        <select name="type" class="form-control form-control-sm">
                                                            @foreach(['info', 'warning', 'success', 'danger'] as $tp)
                                                            <option value="{{ $tp }}" {{ $ann->type === $tp ? 'selected' : '' }}>{{ strtoupper($tp) }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label class="small font-weight-bold text-dark">Target Audience</label>
                                                        <select name="target_audience" class="form-control form-control-sm js-audience-select" data-plan-wrap="#editPlanWrap{{ $ann->id }}">
                                                            @foreach(['all' => 'Semua Tenant', 'trial' => 'Trial', 'active' => 'Active', 'expired' => 'Expired', 'plan' => 'Paket Tertentu'] as $val => $label)
                                                            <option value="{{ $val }}" {{ $ann->target_audience === $val ? 'selected' : '' }}>{{ $label }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-group" id="editPlanWrap{{ $ann->id }}" style="{{ $ann->target_audience === 'plan' ? '' : 'display:none;' }}">
                                                    <label class="small font-weight-bold text-dark">Pilih Paket Target</label>
                                                    <select name="target_plan_id" class="form-control form-control-sm">
                                                        <option value="">-- Pilih Paket --</option>
                                                        @foreach($plans as $p)
                                                        <option value="{{ $p->id }}" {{ $ann->target_plan_id == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-6">
                                                        <label class="small font-weight-bold text-dark">Mulai Tayang</label>
                                                        <input type="datetime-local" name="starts_at" class="form-control form-control-sm" value="{{ $ann->starts_at?->format('Y-m-d\TH:i') }}">
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label class="small font-weight-bold text-dark">Berakhir</label>
                                                        <input type="datetime-local" name="ends_at" class="form-control form-control-sm" value="{{ $ann->ends_at?->format('Y-m-d\TH:i') }}">
                                                    </div>
                                                </div>
                                                <div class="custom-control custom-checkbox mb-2">
                                                    <input type="checkbox" class="custom-control-input" id="editActive{{ $ann->id }}" name="is_active" value="1" {{ $ann->is_active ? 'checked' : '' }}>
                                                    <label class="custom-control-label small" for="editActive{{ $ann->id }}">Aktif</label>
                                                </div>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="editDismiss{{ $ann->id }}" name="is_dismissible" value="1" {{ $ann->is_dismissible ? 'checked' : '' }}>
                                                    <label class="custom-control-label small" for="editDismiss{{ $ann->id }}">Izinkan tenant menutup banner ini</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary btn-sm font-weight-bold">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada pengumuman.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $announcements->links() }}
        </div>
    </div>
</div>

<!-- Modal Buat Pengumuman -->
<div class="modal fade" id="createAnnouncementModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-bullhorn mr-1"></i> Buat Pengumuman Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">&times;</button>
            </div>
            <form action="{{ route('superadmin.announcements.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">Judul *</label>
                        <input type="text" name="title" class="form-control form-control-sm" required>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">Pesan *</label>
                        <textarea name="message" class="form-control form-control-sm" rows="3" required></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Tipe</label>
                            <select name="type" class="form-control form-control-sm">
                                <option value="info">INFO</option>
                                <option value="warning">WARNING</option>
                                <option value="success">SUCCESS</option>
                                <option value="danger">DANGER</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Target Audience</label>
                            <select name="target_audience" class="form-control form-control-sm js-audience-select" data-plan-wrap="#createPlanWrap">
                                <option value="all">Semua Tenant</option>
                                <option value="trial">Trial</option>
                                <option value="active">Active</option>
                                <option value="expired">Expired</option>
                                <option value="plan">Paket Tertentu</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group" id="createPlanWrap" style="display: none;">
                        <label class="small font-weight-bold text-dark">Pilih Paket Target</label>
                        <select name="target_plan_id" class="form-control form-control-sm">
                            <option value="">-- Pilih Paket --</option>
                            @foreach($plans as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Mulai Tayang (Opsional)</label>
                            <input type="datetime-local" name="starts_at" class="form-control form-control-sm">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="small font-weight-bold text-dark">Berakhir (Opsional)</label>
                            <input type="datetime-local" name="ends_at" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="custom-control custom-checkbox mb-2">
                        <input type="checkbox" class="custom-control-input" id="createActive" name="is_active" value="1" checked>
                        <label class="custom-control-label small" for="createActive">Langsung aktifkan pengumuman</label>
                    </div>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="createDismiss" name="is_dismissible" value="1" checked>
                        <label class="custom-control-label small" for="createDismiss">Izinkan tenant menutup banner ini</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm font-weight-bold">Terbitkan Pengumuman</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    (function () {
        document.querySelectorAll('.js-audience-select').forEach(function (sel) {
            sel.addEventListener('change', function () {
                var wrap = document.querySelector(sel.getAttribute('data-plan-wrap'));
                if (wrap) {
                    wrap.style.display = sel.value === 'plan' ? '' : 'none';
                }
            });
        });
    })();
</script>
@endpush
