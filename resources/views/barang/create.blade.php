@extends('layouts.app')
@section('title', 'Tambah Barang')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('barang.index') }}" style="color:#2E8B57">Data Barang</a></li>
    <li class="breadcrumb-item active">Tambah Barang</li>
@endsection

@section('content')
<div class="page-header">
    <h4><i class="fas fa-plus me-2"></i>Tambah Barang Baru</h4>
    <p class="text-muted mb-0">Isi formulir di bawah untuk menambahkan barang baru ke inventori</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header py-3" style="background:#fff">
                <h6 class="mb-0 fw-bold"><i class="fas fa-info-circle me-2" style="color:#2E8B57"></i>Informasi Barang</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 small">
                                @foreach($errors->all() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama') }}" placeholder="Nama barang" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategori as $k)
                                    <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Satuan <span class="text-danger">*</span></label>
                            <select name="satuan_id" class="form-select @error('satuan_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Satuan --</option>
                                @foreach($satuan as $s)
                                    <option value="{{ $s->id }}" {{ old('satuan_id') == $s->id ? 'selected' : '' }}>
                                        {{ $s->nama }} ({{ $s->singkatan }})
                                    </option>
                                @endforeach
                            </select>
                            @error('satuan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Supplier</label>
                            <select name="supplier_id" class="form-select">
                                <option value="">-- Pilih Supplier (Opsional) --</option>
                                @foreach($supplier as $s)
                                    <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>
                                        {{ $s->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold small">Ruang Dental</label>
                            <select name="ruang_dental_id" class="form-select">
                                <option value="">-- Pilih Ruang Dental (Opsional) --</option>
                                @foreach($cabang as $c)
                                    <optgroup label="{{ $c->nama }}">
                                        @foreach($c->ruangDental as $r)
                                            <option value="{{ $r->id }}" {{ old('ruang_dental_id') == $r->id ? 'selected' : '' }}>
                                                {{ $r->nama }} ({{ $r->kode }})
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            <div class="form-text">Tentukan barang ini digunakan di ruang mana</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Stok Awal <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror"
                                   step="0.01" min="0" value="{{ old('stok', 0) }}" required>
                            <div class="form-text">Mendukung desimal: 0.5, 1.25, dll</div>
                            @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Stok Minimum <span class="text-danger">*</span></label>
                            <input type="number" name="stok_minimum" class="form-control @error('stok_minimum') is-invalid @enderror"
                                   step="0.01" min="0" value="{{ old('stok_minimum', 0) }}" required>
                            <div class="form-text">Batas notifikasi stok menipis</div>
                            @error('stok_minimum')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Lokasi Rak</label>
                            <input type="text" name="lokasi_rak" class="form-control"
                                   placeholder="mis: A1, B2" value="{{ old('lokasi_rak') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Harga Beli (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga_beli" class="form-control @error('harga_beli') is-invalid @enderror"
                                       step="0.01" min="0" value="{{ old('harga_beli', 0) }}" required>
                            </div>
                            @error('harga_beli')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Harga Jual (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga_jual" class="form-control @error('harga_jual') is-invalid @enderror"
                                       step="0.01" min="0" value="{{ old('harga_jual', 0) }}" required>
                            </div>
                            @error('harga_jual')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Tanggal Kadaluarsa</label>
                            <input type="date" name="tanggal_kadaluarsa" class="form-control"
                                   value="{{ old('tanggal_kadaluarsa') }}">
                            <div class="form-text">Kosongkan jika tidak ada</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Foto Barang</label>
                            <input type="file" name="foto" class="form-control" accept="image/jpg,image/jpeg,image/png,image/webp"
                                   onchange="previewFoto(this)">
                            <div class="form-text">Max 2MB, format: JPG/PNG/WEBP</div>
                        </div>
                        <div class="col-md-6">
                            <div id="fotoPreview" class="d-none">
                                <label class="form-label fw-semibold small">Preview Foto</label>
                                <img id="previewImg" src="" class="rounded" style="max-height:100px;border:2px solid #e8f5ee;">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"
                                      placeholder="Deskripsi barang (opsional)">{{ old('deskripsi') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Simpan Barang
                        </button>
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="fas fa-lightbulb me-2 text-warning"></i>Petunjuk Pengisian</h6>
                <ul class="small text-muted mb-0">
                    <li class="mb-1">Kode barang akan digenerate otomatis</li>
                    <li class="mb-1">Stok mendukung nilai desimal (0.5, 1.25, dll)</li>
                    <li class="mb-1">Stok minimum digunakan untuk notifikasi menipis</li>
                    <li class="mb-1">Upload foto untuk memudahkan identifikasi barang</li>
                    <li class="mb-1">Harga beli digunakan untuk kalkulasi nilai inventori</li>
                </ul>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="fas fa-plus-circle me-2" style="color:#2E8B57"></i>Aksi Cepat</h6>
                <div class="d-grid gap-2">
                    <a href="{{ route('kategori.index') }}" class="btn btn-sm btn-outline-secondary" target="_blank">
                        <i class="fas fa-tags me-1"></i>Tambah Kategori Baru
                    </a>
                    <a href="{{ route('satuan.index') }}" class="btn btn-sm btn-outline-secondary" target="_blank">
                        <i class="fas fa-ruler me-1"></i>Tambah Satuan Baru
                    </a>
                    <a href="{{ route('supplier.index') }}" class="btn btn-sm btn-outline-secondary" target="_blank">
                        <i class="fas fa-truck me-1"></i>Tambah Supplier Baru
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewFoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('fotoPreview').classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
