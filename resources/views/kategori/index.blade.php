@extends('layouts.app')
@section('title', 'Master Kategori')
@section('breadcrumb')
    <li class="breadcrumb-item active">Kategori Barang</li>
@endsection

@section('content')
<div class="page-header"><h4><i class="fas fa-tags me-2"></i>Master Kategori Barang</h4></div>

<div class="row g-3">
    <!-- Form Tambah -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header py-3" style="background:#fff">
                <h6 class="mb-0 fw-bold"><i class="fas fa-plus me-2" style="color:#2E8B57"></i>Tambah Kategori</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('kategori.store') }}" method="POST">
                    @csrf
                    @if($errors->any())
                        <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Kode <span class="text-danger">*</span></label>
                        <input type="text" name="kode" class="form-control" value="{{ old('kode') }}" placeholder="mis: BT, APD" required style="text-transform:uppercase" maxlength="20">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="2">{{ old('deskripsi') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save me-1"></i>Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Daftar Kategori -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Kode</th><th>Nama Kategori</th><th>Deskripsi</th><th class="text-center">Jumlah Barang</th><th>Status</th><th width="100">Aksi</th></tr>
                        </thead>
                        <tbody>
                            @forelse($kategori as $k)
                            <tr>
                                <td><span class="badge" style="background:#e8f5ee;color:#1e6b3e;font-size:0.8rem">{{ $k->kode }}</span></td>
                                <td class="fw-semibold">{{ $k->nama }}</td>
                                <td class="text-muted small">{{ $k->deskripsi ?? '-' }}</td>
                                <td class="text-center"><span class="badge bg-secondary">{{ $k->barang_count }}</span></td>
                                <td>
                                    @if($k->is_active)
                                        <span class="badge badge-normal">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-xs btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $k->id }}" title="Edit"><i class="fas fa-edit"></i></button>
                                        <form action="{{ route('kategori.destroy', $k) }}" method="POST" class="form-delete">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal{{ $k->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header"><h6 class="modal-title fw-bold">Edit Kategori</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                        <form action="{{ route('kategori.update', $k) }}" method="POST">
                                            @csrf @method('PUT')
                                            <div class="modal-body">
                                                <div class="mb-3"><label class="form-label small fw-semibold">Nama</label><input type="text" name="nama" class="form-control" value="{{ $k->nama }}" required></div>
                                                <div class="mb-3"><label class="form-label small fw-semibold">Kode</label><input type="text" name="kode" class="form-control" value="{{ $k->kode }}" required></div>
                                                <div class="mb-3"><label class="form-label small fw-semibold">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="2">{{ $k->deskripsi }}</textarea></div>
                                                <div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $k->is_active ? 'checked' : '' }}><label class="form-check-label small">Aktif</label></div>
                                            </div>
                                            <div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary btn-sm">Simpan</button></div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada kategori</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">{{ $kategori->links() }}</div>
        </div>
    </div>
</div>
@endsection
@push('styles')<style>.btn-xs{padding:.2rem .4rem;font-size:.75rem}</style>@endpush
