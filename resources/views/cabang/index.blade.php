@extends('layouts.app')
@section('title', 'Master Cabang')
@section('breadcrumb')
    <li class="breadcrumb-item active">Cabang</li>
@endsection

@section('content')
<div class="page-header"><h4><i class="fas fa-hospital me-2"></i>Master Cabang Klinik</h4></div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header py-3" style="background:#fff">
                <h6 class="mb-0 fw-bold"><i class="fas fa-plus me-2" style="color:#2E8B57"></i>Tambah Cabang</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('cabang.store') }}" method="POST">
                    @csrf
                    @if($errors->any())
                        <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Cabang <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" placeholder="mis: Cabang Makassar" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat cabang">{{ old('alamat') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Telepon</label>
                        <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}" placeholder="mis: 0411-123456">
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save me-1"></i>Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Kode</th><th>Nama Cabang</th><th>Telepon</th><th class="text-center">Ruang Dental</th><th>Status</th><th width="80">Aksi</th></tr>
                        </thead>
                        <tbody>
                            @forelse($cabang as $c)
                            <tr>
                                <td><span class="badge" style="background:#e8f5ee;color:#1e6b3e;font-size:0.8rem">{{ $c->kode }}</span></td>
                                <td>
                                    <div class="fw-semibold">{{ $c->nama }}</div>
                                    @if($c->alamat)<div class="text-muted small">{{ Str::limit($c->alamat, 40) }}</div>@endif
                                </td>
                                <td class="small">{{ $c->telepon ?? '-' }}</td>
                                <td class="text-center"><span class="badge bg-secondary">{{ $c->ruang_dental_count }}</span></td>
                                <td>
                                    @if($c->is_active)
                                        <span class="badge badge-normal">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-xs btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editCabang{{ $c->id }}"><i class="fas fa-edit"></i></button>
                                        <form action="{{ route('cabang.destroy', $c) }}" method="POST" class="form-delete">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <div class="modal fade" id="editCabang{{ $c->id }}" tabindex="-1">
                                <div class="modal-dialog"><div class="modal-content">
                                    <div class="modal-header"><h6 class="modal-title fw-bold">Edit Cabang</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <form action="{{ route('cabang.update', $c) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3"><label class="form-label small fw-semibold">Nama Cabang</label><input type="text" name="nama" class="form-control" value="{{ $c->nama }}" required></div>
                                            <div class="mb-3"><label class="form-label small fw-semibold">Alamat</label><textarea name="alamat" class="form-control" rows="2">{{ $c->alamat }}</textarea></div>
                                            <div class="mb-3"><label class="form-label small fw-semibold">Telepon</label><input type="text" name="telepon" class="form-control" value="{{ $c->telepon }}"></div>
                                            <div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $c->is_active ? 'checked' : '' }}><label class="form-check-label small">Aktif</label></div>
                                        </div>
                                        <div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary btn-sm">Simpan</button></div>
                                    </form>
                                </div></div>
                            </div>
                            @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data cabang</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">{{ $cabang->links() }}</div>
        </div>
    </div>
</div>
@endsection
@push('styles')<style>.btn-xs{padding:.2rem .4rem;font-size:.75rem}</style>@endpush
