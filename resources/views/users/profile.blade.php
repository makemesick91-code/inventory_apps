@extends('layouts.app')
@section('title', 'Profil Saya')
@section('breadcrumb')
    <li class="breadcrumb-item active">Profil Saya</li>
@endsection

@section('content')
<div class="page-header"><h4><i class="fas fa-user me-2"></i>Profil Saya</h4></div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center py-4">
                @if($user->foto)
                    <img src="{{ Storage::url($user->foto) }}" class="rounded-circle mb-3" width="100" height="100" style="object-fit:cover;border:3px solid #2E8B57">
                @else
                    <div style="width:100px;height:100px;background:#2E8B57;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:2.5rem;color:#fff;font-weight:700">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                <p class="text-muted small mb-2">{{ $user->email }}</p>
                <span class="badge" style="background:#e8f5ee;color:#1e6b3e;font-size:0.85rem">{{ $user->role?->name }}</span>
                <hr class="my-3">
                <div class="text-start small">
                    <div class="d-flex gap-2 mb-2"><i class="fas fa-phone text-muted mt-1"></i><span>{{ $user->telepon ?? 'Belum diisi' }}</span></div>
                    <div class="d-flex gap-2 mb-2"><i class="fas fa-calendar text-muted mt-1"></i><span>Bergabung {{ $user->created_at->format('d F Y') }}</span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header py-3" style="background:#fff">
                <h6 class="mb-0 fw-bold">Edit Profil</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    @if($errors->any())
                        <div class="alert alert-danger py-2"><ul class="mb-0 small">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                    @endif
                    @if(session('success'))
                        <div class="alert alert-success py-2 small">{{ session('success') }}</div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">No. Telepon</label>
                            <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $user->telepon) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Foto Profil</label>
                            <input type="file" name="foto" class="form-control" accept="image/jpg,image/jpeg,image/png">
                            <small class="text-muted">Max 1MB. Format: JPG/PNG</small>
                        </div>
                        <div class="col-12"><hr class="my-1"><p class="text-muted small mb-2">Ganti Password (kosongkan jika tidak ingin mengubah)</p></div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Password Baru</label>
                            <input type="password" name="password" class="form-control" minlength="8">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
