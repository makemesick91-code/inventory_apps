@extends('layouts.app')
@section('title', 'Edit Barang')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('barang.index') }}" style="color:#2E8B57">Data Barang</a></li>
    <li class="breadcrumb-item active">Edit Barang</li>
@endsection

@section('content')
<div class="page-header">
    <h4><i class="fas fa-edit me-2"></i>Edit Barang</h4>
    <p class="text-muted mb-0">Kode: <strong>{{ $barang->kode }}</strong></p>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Form Edit Barang -->
        <div class="card mb-3">
            <div class="card-header py-3" style="background:#fff">
                <h6 class="mb-0 fw-bold"><i class="fas fa-info-circle me-2" style="color:#2E8B57"></i>Informasi Barang</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('barang.update', $barang) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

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
                                   value="{{ old('nama', $barang->nama) }}" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategori as $k)
                                    <option value="{{ $k->id }}" {{ old('kategori_id', $barang->kategori_id) == $k->id ? 'selected' : '' }}>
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
                                    <option value="{{ $s->id }}" {{ old('satuan_id', $barang->satuan_id) == $s->id ? 'selected' : '' }}>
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
                                    <option value="{{ $s->id }}" {{ old('supplier_id', $barang->supplier_id) == $s->id ? 'selected' : '' }}>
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
                                            <option value="{{ $r->id }}" {{ old('ruang_dental_id', $barang->ruang_dental_id) == $r->id ? 'selected' : '' }}>
                                                {{ $r->nama }} ({{ $r->kode }})
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Stok Minimum <span class="text-danger">*</span></label>
                            <input type="number" name="stok_minimum" class="form-control @error('stok_minimum') is-invalid @enderror"
                                   step="0.01" min="0" value="{{ old('stok_minimum', $barang->stok_minimum) }}" required>
                            @error('stok_minimum')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Lokasi Rak</label>
                            <input type="text" name="lokasi_rak" class="form-control"
                                   placeholder="mis: A1, B2" value="{{ old('lokasi_rak', $barang->lokasi_rak) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Stok Saat Ini</label>
                            <div class="form-control bg-light fw-bold {{ $barang->stok <= 0 ? 'text-danger' : ($barang->isStokMenipis() ? 'text-warning' : 'text-success') }}">
                                {{ number_format($barang->stok, 2) }} {{ $barang->satuan?->singkatan }}
                            </div>
                            <div class="form-text">Ubah stok via form adjustment di bawah</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Harga Beli (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga_beli" class="form-control @error('harga_beli') is-invalid @enderror"
                                       step="0.01" min="0" value="{{ old('harga_beli', $barang->harga_beli) }}" required>
                            </div>
                            @error('harga_beli')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Harga Jual (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga_jual" class="form-control @error('harga_jual') is-invalid @enderror"
                                       step="0.01" min="0" value="{{ old('harga_jual', $barang->harga_jual) }}" required>
                            </div>
                            @error('harga_jual')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Tanggal Kadaluarsa</label>
                            <input type="date" name="tanggal_kadaluarsa" class="form-control"
                                   value="{{ old('tanggal_kadaluarsa', $barang->tanggal_kadaluarsa?->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Foto Barang</label>
                            <input type="file" name="foto" class="form-control" accept="image/jpg,image/jpeg,image/png,image/webp"
                                   onchange="previewFoto(this)">
                            <div class="form-text">Kosongkan jika tidak ingin mengubah foto</div>
                        </div>
                        @if($barang->foto)
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Foto Saat Ini</label>
                            <div>
                                <img id="previewImg" src="{{ Storage::url($barang->foto) }}" class="rounded"
                                     style="max-height:100px;border:2px solid #e8f5ee;">
                            </div>
                        </div>
                        @else
                        <div class="col-md-6">
                            <div id="fotoPreview" class="d-none">
                                <label class="form-label fw-semibold small">Preview Foto</label>
                                <img id="previewImg" src="" class="rounded" style="max-height:100px;border:2px solid #e8f5ee;">
                            </div>
                        </div>
                        @endif
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"
                                      placeholder="Deskripsi barang (opsional)">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('barang.show', $barang) }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Adjustment Stok -->
        @if(!auth()->user()->isStaffKlinik())
        <div class="card border-warning">
            <div class="card-header py-3" style="background:#fff8e1">
                <h6 class="mb-0 fw-bold text-warning">
                    <i class="fas fa-balance-scale me-2"></i>Adjustment Stok Manual
                </h6>
            </div>
            <div class="card-body">
                <p class="small text-muted mb-3">
                    Gunakan fitur ini untuk mengoreksi stok secara manual (misal: hasil opname fisik).
                    Perubahan akan tercatat dalam riwayat mutasi.
                </p>
                <form action="{{ route('barang.adjustment', $barang) }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Stok Baru <span class="text-danger">*</span></label>
                            <input type="number" name="stok_baru" class="form-control" step="0.01" min="0"
                                   placeholder="Jumlah stok yang benar" required>
                            <div class="form-text">Stok saat ini: <strong>{{ number_format($barang->stok, 2) }}</strong></div>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold small">Keterangan <span class="text-danger">*</span></label>
                            <input type="text" name="keterangan" class="form-control"
                                   placeholder="Alasan adjustment (mis: hasil opname fisik)" required>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-warning"
                                onclick="return confirm('Yakin melakukan adjustment stok? Tindakan ini akan dicatat dalam log.')">
                            <i class="fas fa-balance-scale me-1"></i>Lakukan Adjustment
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="fas fa-box me-2" style="color:#2E8B57"></i>Info Barang</h6>
                <table class="table table-sm mb-0">
                    <tr><td class="text-muted small">Kode</td><td class="fw-semibold small">{{ $barang->kode }}</td></tr>
                    <tr><td class="text-muted small">Dibuat</td><td class="small">{{ $barang->created_at->format('d/m/Y') }}</td></tr>
                    <tr><td class="text-muted small">Diupdate</td><td class="small">{{ $barang->updated_at->format('d/m/Y H:i') }}</td></tr>
                    <tr>
                        <td class="text-muted small">Stok</td>
                        <td>
                            <span class="fw-bold {{ $barang->stok <= 0 ? 'text-danger' : ($barang->isStokMenipis() ? 'text-warning' : 'text-success') }}">
                                {{ number_format($barang->stok, 2) }} {{ $barang->satuan?->singkatan }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="fas fa-link me-2" style="color:#2E8B57"></i>Navigasi Cepat</h6>
                <div class="d-grid gap-2">
                    <a href="{{ route('barang.show', $barang) }}" class="btn btn-sm btn-outline-info">
                        <i class="fas fa-eye me-1"></i>Lihat Detail
                    </a>
                    <a href="{{ route('stok-masuk.index', ['barang_id' => $barang->id]) }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-arrow-circle-down me-1"></i>Stok Masuk
                    </a>
                    <a href="{{ route('stok-keluar.index', ['barang_id' => $barang->id]) }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-arrow-circle-up me-1"></i>Stok Keluar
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
            const img = document.getElementById('previewImg');
            if (img) {
                img.src = e.target.result;
            }
            const preview = document.getElementById('fotoPreview');
            if (preview) preview.classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
