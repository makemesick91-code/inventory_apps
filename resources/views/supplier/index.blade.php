@extends('layouts.app')
@section('title', 'Master Supplier')
@section('breadcrumb')
    <li class="breadcrumb-item active">Supplier</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div><h4><i class="fas fa-truck me-2"></i>Master Supplier</h4></div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSupplierModal">
        <i class="fas fa-plus me-1"></i>Tambah Supplier
    </button>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Kode</th><th>Nama Supplier</th><th>Kontak Person</th><th>Telepon</th><th>Email</th><th>Status</th><th width="80">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($supplier as $s)
                    <tr>
                        <td><span class="badge" style="background:#e8f5ee;color:#1e6b3e;font-size:0.8rem">{{ $s->kode }}</span></td>
                        <td>
                            <div class="fw-semibold">{{ $s->nama }}</div>
                            @if($s->alamat)<div class="text-muted small">{{ Str::limit($s->alamat, 40) }}</div>@endif
                        </td>
                        <td class="small">{{ $s->kontak_person ?? '-' }}</td>
                        <td class="small">{{ $s->telepon ?? '-' }}</td>
                        <td class="small">{{ $s->email ?? '-' }}</td>
                        <td>
                            @if($s->is_active)
                                <span class="badge badge-normal">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <button class="btn btn-xs btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editSupplier{{ $s->id }}" title="Edit"><i class="fas fa-edit"></i></button>
                                <form action="{{ route('supplier.destroy', $s) }}" method="POST" class="form-delete">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <!-- Edit Modal -->
                    <div class="modal fade" id="editSupplier{{ $s->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg"><div class="modal-content">
                            <div class="modal-header"><h6 class="modal-title fw-bold">Edit Supplier</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                            <form action="{{ route('supplier.update', $s) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-6"><label class="form-label small fw-semibold">Nama Supplier</label><input type="text" name="nama" class="form-control" value="{{ $s->nama }}" required></div>
                                        <div class="col-md-6"><label class="form-label small fw-semibold">Kontak Person</label><input type="text" name="kontak_person" class="form-control" value="{{ $s->kontak_person }}"></div>
                                        <div class="col-md-6"><label class="form-label small fw-semibold">Telepon</label><input type="text" name="telepon" class="form-control" value="{{ $s->telepon }}"></div>
                                        <div class="col-md-6"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" class="form-control" value="{{ $s->email }}"></div>
                                        <div class="col-12"><label class="form-label small fw-semibold">Alamat</label><textarea name="alamat" class="form-control" rows="2">{{ $s->alamat }}</textarea></div>
                                        <div class="col-12"><label class="form-label small fw-semibold">Keterangan</label><textarea name="keterangan" class="form-control" rows="2">{{ $s->keterangan }}</textarea></div>
                                        <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $s->is_active ? 'checked' : '' }}><label class="form-check-label small">Aktif</label></div></div>
                                    </div>
                                </div>
                                <div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary btn-sm">Simpan</button></div>
                            </form>
                        </div></div>
                    </div>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data supplier</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $supplier->links() }}</div>
</div>

<!-- Add Supplier Modal -->
<div class="modal fade" id="addSupplierModal" tabindex="-1">
    <div class="modal-dialog modal-lg"><div class="modal-content">
        <div class="modal-header"><h6 class="modal-title fw-bold">Tambah Supplier</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <form action="{{ route('supplier.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                @if($errors->any())<div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>@endif
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label small fw-semibold">Nama Supplier <span class="text-danger">*</span></label><input type="text" name="nama" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Kontak Person</label><input type="text" name="kontak_person" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Telepon</label><input type="text" name="telepon" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" class="form-control"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Alamat</label><textarea name="alamat" class="form-control" rows="2"></textarea></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Keterangan</label><textarea name="keterangan" class="form-control" rows="2"></textarea></div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save me-1"></i>Simpan</button></div>
        </form>
    </div></div>
</div>
@endsection
@push('styles')<style>.btn-xs{padding:.2rem .4rem;font-size:.75rem}</style>@endpush
