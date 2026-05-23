@extends('layouts.app')
@section('title', 'Master Ruang Dental')
@section('breadcrumb')
    <li class="breadcrumb-item active">Ruang Dental</li>
@endsection

@section('content')
<div class="page-header"><h4><i class="fas fa-door-open me-2"></i>Master Ruang Dental</h4></div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header py-3" style="background:#fff">
                <h6 class="mb-0 fw-bold"><i class="fas fa-plus me-2" style="color:#2E8B57"></i>Tambah Ruang Dental</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('ruang-dental.store') }}" method="POST">
                    @csrf
                    @if($errors->any())
                        <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Cabang <span class="text-danger">*</span></label>
                        <select name="cabang_id" class="form-select" required>
                            <option value="">-- Pilih Cabang --</option>
                            @foreach($cabang as $c)
                                <option value="{{ $c->id }}" {{ old('cabang_id') == $c->id ? 'selected' : '' }}>{{ $c->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Ruang <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" placeholder="mis: Dental Chair 1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Deskripsi</label>
                        <input type="text" name="deskripsi" class="form-control" value="{{ old('deskripsi') }}" placeholder="Keterangan ruang">
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save me-1"></i>Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Filter -->
        <div class="card mb-3">
            <div class="card-body py-2">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-6">
                        <label class="form-label small mb-1">Filter Cabang</label>
                        <select name="cabang_id" class="form-select form-select-sm">
                            <option value="">Semua Cabang</option>
                            @foreach($cabang as $c)
                                <option value="{{ $c->id }}" {{ request('cabang_id') == $c->id ? 'selected' : '' }}>{{ $c->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 d-flex gap-2">
                        <button type="submit" class="btn btn-sm btn-primary flex-fill"><i class="fas fa-search me-1"></i>Filter</button>
                        <a href="{{ route('ruang-dental.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Kode</th><th>Nama Ruang</th><th>Cabang</th><th>Deskripsi</th><th class="text-center">Barang</th><th>Status</th><th width="80">Aksi</th></tr>
                        </thead>
                        <tbody>
                            @forelse($ruangDental as $r)
                            <tr>
                                <td><span class="badge" style="background:#e8f5ee;color:#1e6b3e;font-size:0.8rem">{{ $r->kode }}</span></td>
                                <td class="fw-semibold">{{ $r->nama }}</td>
                                <td>
                                    <span class="badge" style="background:#fff3cd;color:#856404;font-size:0.78rem">
                                        {{ $r->cabang?->nama }}
                                    </span>
                                </td>
                                <td class="small text-muted">{{ $r->deskripsi ?? '-' }}</td>
                                <td class="text-center"><span class="badge bg-secondary">{{ $r->barang_count }}</span></td>
                                <td>
                                    @if($r->is_active)
                                        <span class="badge badge-normal">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-xs btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editRuang{{ $r->id }}"><i class="fas fa-edit"></i></button>
                                        <form action="{{ route('ruang-dental.destroy', $r) }}" method="POST" class="form-delete">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <div class="modal fade" id="editRuang{{ $r->id }}" tabindex="-1">
                                <div class="modal-dialog"><div class="modal-content">
                                    <div class="modal-header"><h6 class="modal-title fw-bold">Edit Ruang Dental</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <form action="{{ route('ruang-dental.update', $r) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Cabang</label>
                                                <select name="cabang_id" class="form-select" required>
                                                    @foreach($cabang as $c)
                                                        <option value="{{ $c->id }}" {{ $r->cabang_id == $c->id ? 'selected' : '' }}>{{ $c->nama }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3"><label class="form-label small fw-semibold">Nama Ruang</label><input type="text" name="nama" class="form-control" value="{{ $r->nama }}" required></div>
                                            <div class="mb-3"><label class="form-label small fw-semibold">Deskripsi</label><input type="text" name="deskripsi" class="form-control" value="{{ $r->deskripsi }}"></div>
                                            <div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $r->is_active ? 'checked' : '' }}><label class="form-check-label small">Aktif</label></div>
                                        </div>
                                        <div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary btn-sm">Simpan</button></div>
                                    </form>
                                </div></div>
                            </div>
                            @empty
                            <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data ruang dental</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">{{ $ruangDental->links() }}</div>
        </div>
    </div>
</div>
@endsection
@push('styles')<style>.btn-xs{padding:.2rem .4rem;font-size:.75rem}</style>@endpush
