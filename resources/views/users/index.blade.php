@extends('layouts.app')
@section('title', 'Manajemen User')
@section('breadcrumb')
    <li class="breadcrumb-item active">Manajemen User</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div><h4><i class="fas fa-users-cog me-2"></i>Manajemen User</h4></div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="fas fa-user-plus me-1"></i>Tambah User
    </button>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Role</th><th>Status</th><th>Dibuat</th><th width="100">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($u->foto)
                                    <img src="{{ Storage::url($u->foto) }}" class="rounded-circle" width="32" height="32" style="object-fit:cover">
                                @else
                                    <div style="width:32px;height:32px;background:#2E8B57;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700">{{ strtoupper(substr($u->name,0,1)) }}</div>
                                @endif
                                <span class="fw-semibold">{{ $u->name }}</span>
                            </div>
                        </td>
                        <td class="small text-muted">{{ $u->email }}</td>
                        <td class="small">{{ $u->telepon ?? '-' }}</td>
                        <td>
                            @if($u->role?->slug === 'super-admin')
                                <span class="badge" style="background:#ffeef0;color:#dc3545">{{ $u->role?->name }}</span>
                            @elseif($u->role?->slug === 'admin-gudang')
                                <span class="badge" style="background:#e8f5ee;color:#1e6b3e">{{ $u->role?->name }}</span>
                            @else
                                <span class="badge" style="background:#fff8e1;color:#856404">{{ $u->role?->name }}</span>
                            @endif
                        </td>
                        <td>
                            @if($u->is_active)
                                <span class="badge badge-normal">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $u->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <button class="btn btn-xs btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editUser{{ $u->id }}"><i class="fas fa-edit"></i></button>
                                @if($u->id !== auth()->id())
                                <form action="{{ route('users.destroy', $u) }}" method="POST" class="form-delete">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    <!-- Edit Modal -->
                    <div class="modal fade" id="editUser{{ $u->id }}" tabindex="-1">
                        <div class="modal-dialog"><div class="modal-content">
                            <div class="modal-header"><h6 class="modal-title fw-bold">Edit User</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                            <form action="{{ route('users.update', $u) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-12"><label class="form-label small fw-semibold">Nama</label><input type="text" name="name" class="form-control" value="{{ $u->name }}" required></div>
                                        <div class="col-12"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" class="form-control" value="{{ $u->email }}" required></div>
                                        <div class="col-md-6"><label class="form-label small fw-semibold">Role</label>
                                            <select name="role_id" class="form-select" required>
                                                @foreach($roles as $r)<option value="{{ $r->id }}" {{ $u->role_id == $r->id ? 'selected' : '' }}>{{ $r->name }}</option>@endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6"><label class="form-label small fw-semibold">Telepon</label><input type="text" name="telepon" class="form-control" value="{{ $u->telepon }}"></div>
                                        <div class="col-12"><label class="form-label small fw-semibold">Password Baru <small class="text-muted fw-normal">(kosongkan jika tidak diubah)</small></label><input type="password" name="password" class="form-control"></div>
                                        <div class="col-12"><input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi password baru"></div>
                                        <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $u->is_active ? 'checked' : '' }}><label class="form-check-label small">Akun Aktif</label></div></div>
                                    </div>
                                </div>
                                <div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary btn-sm">Simpan</button></div>
                            </form>
                        </div></div>
                    </div>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada user</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $users->links() }}</div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h6 class="modal-title fw-bold">Tambah User</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                @if($errors->any())<div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>@endif
                <div class="row g-3">
                    <div class="col-12"><label class="form-label small fw-semibold">Nama <span class="text-danger">*</span></label><input type="text" name="name" class="form-control" required></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label><input type="email" name="email" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Role <span class="text-danger">*</span></label>
                        <select name="role_id" class="form-select" required><option value="">-- Pilih Role --</option>@foreach($roles as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach</select>
                    </div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Telepon</label><input type="text" name="telepon" class="form-control"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Password <span class="text-danger">*</span></label><input type="password" name="password" class="form-control" required minlength="8"></div>
                    <div class="col-12"><input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi password" required></div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save me-1"></i>Simpan</button></div>
        </form>
    </div></div>
</div>
@endsection
@push('styles')<style>.btn-xs{padding:.2rem .4rem;font-size:.75rem}</style>@endpush
