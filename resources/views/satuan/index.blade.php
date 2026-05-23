@extends('layouts.app')
@section('title', 'Master Satuan')
@section('breadcrumb')
    <li class="breadcrumb-item active">Satuan</li>
@endsection

@section('content')
<div class="page-header"><h4><i class="fas fa-ruler me-2"></i>Master Satuan Barang</h4></div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header py-3" style="background:#fff">
                <h6 class="mb-0 fw-bold"><i class="fas fa-plus me-2" style="color:#2E8B57"></i>Tambah Satuan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('satuan.store') }}" method="POST">
                    @csrf
                    @if($errors->any())
                        <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Satuan <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" placeholder="mis: Box, Liter" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Singkatan <span class="text-danger">*</span></label>
                        <input type="text" name="singkatan" class="form-control" value="{{ old('singkatan') }}" placeholder="mis: box, ltr" required maxlength="10">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan') }}">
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
                            <tr><th>Nama Satuan</th><th>Singkatan</th><th>Keterangan</th><th class="text-center">Digunakan</th><th width="80">Aksi</th></tr>
                        </thead>
                        <tbody>
                            @forelse($satuan as $s)
                            <tr>
                                <td class="fw-semibold">{{ $s->nama }}</td>
                                <td><span class="badge" style="background:#e8f5ee;color:#1e6b3e">{{ $s->singkatan }}</span></td>
                                <td class="text-muted small">{{ $s->keterangan ?? '-' }}</td>
                                <td class="text-center"><span class="badge bg-secondary">{{ $s->barang_count }}</span></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-xs btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editSatuan{{ $s->id }}"><i class="fas fa-edit"></i></button>
                                        <form action="{{ route('satuan.destroy', $s) }}" method="POST" class="form-delete">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <div class="modal fade" id="editSatuan{{ $s->id }}" tabindex="-1">
                                <div class="modal-dialog"><div class="modal-content">
                                    <div class="modal-header"><h6 class="modal-title fw-bold">Edit Satuan</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <form action="{{ route('satuan.update', $s) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3"><label class="form-label small fw-semibold">Nama</label><input type="text" name="nama" class="form-control" value="{{ $s->nama }}" required></div>
                                            <div class="mb-3"><label class="form-label small fw-semibold">Singkatan</label><input type="text" name="singkatan" class="form-control" value="{{ $s->singkatan }}" required></div>
                                            <div class="mb-3"><label class="form-label small fw-semibold">Keterangan</label><input type="text" name="keterangan" class="form-control" value="{{ $s->keterangan }}"></div>
                                        </div>
                                        <div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary btn-sm">Simpan</button></div>
                                    </form>
                                </div></div>
                            </div>
                            @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada satuan</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">{{ $satuan->links() }}</div>
        </div>
    </div>
</div>
@endsection
@push('styles')<style>.btn-xs{padding:.2rem .4rem;font-size:.75rem}</style>@endpush
