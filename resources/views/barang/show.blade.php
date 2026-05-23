@extends('layouts.app')
@section('title', 'Detail Barang - ' . $barang->nama)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('barang.index') }}" style="color:#2E8B57">Data Barang</a></li>
    <li class="breadcrumb-item active">Detail Barang</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <h4><i class="fas fa-box me-2"></i>Detail Barang</h4>
        <p class="text-muted mb-0">Informasi lengkap dan riwayat mutasi barang</p>
    </div>
    <div class="d-flex gap-2">
        @if(!auth()->user()->isStaffKlinik())
        <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning">
            <i class="fas fa-edit me-1"></i>Edit
        </a>
        @endif
        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="row g-3">
    <!-- Foto & Status -->
    <div class="col-md-4 col-lg-3">
        <div class="card text-center">
            <div class="card-body">
                @if($barang->foto)
                    <img src="{{ Storage::url($barang->foto) }}" class="rounded mb-3" style="max-width:100%;max-height:180px;object-fit:contain;">
                @else
                    <div style="width:120px;height:120px;background:#e8f5ee;border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:3rem;">
                        <i class="fas fa-box text-muted"></i>
                    </div>
                @endif
                <h6 class="fw-bold mb-1">{{ $barang->nama }}</h6>
                <div class="text-muted small mb-2">{{ $barang->kode }}</div>
                @if($barang->stok <= 0)
                    <span class="badge badge-habis fs-6">Stok Habis</span>
                @elseif($barang->isStokMenipis())
                    <span class="badge badge-menipis fs-6">Stok Menipis</span>
                @else
                    <span class="badge badge-normal fs-6">Stok Normal</span>
                @endif
                <hr>
                <div class="display-6 fw-bold {{ $barang->stok <= 0 ? 'text-danger' : ($barang->isStokMenipis() ? 'text-warning' : 'text-success') }}">
                    {{ number_format($barang->stok, 2) }}
                </div>
                <div class="text-muted small">{{ $barang->satuan?->nama ?? 'Satuan' }}</div>
            </div>
        </div>
    </div>

    <!-- Info Detail -->
    <div class="col-md-8 col-lg-9">
        <div class="card mb-3">
            <div class="card-header py-3" style="background:#fff">
                <h6 class="mb-0 fw-bold"><i class="fas fa-info-circle me-2" style="color:#2E8B57"></i>Informasi Barang</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted small" width="40%">Kode</td>
                                <td class="fw-semibold small">{{ $barang->kode }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Kategori</td>
                                <td><span class="badge" style="background:#e8f5ee;color:#1e6b3e">{{ $barang->kategori?->nama ?? '-' }}</span></td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Satuan</td>
                                <td class="small">{{ $barang->satuan?->nama }} ({{ $barang->satuan?->singkatan }})</td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Supplier</td>
                                <td class="small">{{ $barang->supplier?->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Cabang</td>
                                <td class="small">
                                    @if($barang->ruangDental?->cabang)
                                        <span class="badge" style="background:#e8f5ee;color:#1e6b3e">
                                            <i class="fas fa-building me-1"></i>{{ $barang->ruangDental->cabang->nama }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Ruang Dental</td>
                                <td class="small">
                                    @if($barang->ruangDental)
                                        <span class="badge" style="background:#e8f5ee;color:#1e6b3e">
                                            <i class="fas fa-door-open me-1"></i>{{ $barang->ruangDental->nama }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Lokasi Rak</td>
                                <td class="small">{{ $barang->lokasi_rak ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted small" width="40%">Stok</td>
                                <td class="fw-bold small {{ $barang->stok <= 0 ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($barang->stok, 2) }} {{ $barang->satuan?->singkatan }}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Stok Min</td>
                                <td class="small">{{ number_format($barang->stok_minimum, 2) }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Harga Beli</td>
                                <td class="small fw-semibold">Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Harga Jual</td>
                                <td class="small fw-semibold">Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Kadaluarsa</td>
                                <td class="small">
                                    @if($barang->tanggal_kadaluarsa)
                                        <span class="{{ $barang->tanggal_kadaluarsa->isPast() ? 'text-danger fw-bold' : '' }}">
                                            {{ $barang->tanggal_kadaluarsa->format('d MMMM Y') }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    @if($barang->deskripsi)
                    <div class="col-12">
                        <label class="form-label small text-muted">Deskripsi</label>
                        <p class="small mb-0">{{ $barang->deskripsi }}</p>
                    </div>
                    @endif
                </div>

                <!-- Nilai Stok -->
                <div class="row g-2 mt-2">
                    <div class="col-md-4">
                        <div class="p-3 rounded" style="background:#e8f5ee">
                            <div class="small text-muted">Nilai Stok (Harga Beli)</div>
                            <div class="fw-bold" style="color:#1e6b3e">
                                Rp {{ number_format($barang->stok * $barang->harga_beli, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded" style="background:#fff8e1">
                            <div class="small text-muted">Nilai Stok (Harga Jual)</div>
                            <div class="fw-bold" style="color:#e0a800">
                                Rp {{ number_format($barang->stok * $barang->harga_jual, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded" style="background:#f0f4f0">
                            <div class="small text-muted">Margin per Satuan</div>
                            <div class="fw-bold text-primary">
                                Rp {{ number_format($barang->harga_jual - $barang->harga_beli, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Riwayat Mutasi -->
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center" style="background:#fff">
                <h6 class="mb-0 fw-bold"><i class="fas fa-exchange-alt me-2" style="color:#2E8B57"></i>Riwayat Mutasi Terbaru</h6>
                <a href="{{ route('mutasi.index', ['barang_id' => $barang->id]) }}" class="btn btn-sm btn-outline-secondary">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                @if($mutasi->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-inbox fs-2 d-block mb-2"></i>
                        Belum ada riwayat mutasi
                    </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                                <th>Stok Sebelum</th>
                                <th>Stok Sesudah</th>
                                <th>Referensi</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mutasi as $m)
                            <tr>
                                <td class="small">{{ $m->tanggal->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($m->tipe === 'masuk')
                                        <span class="badge bg-success">Masuk</span>
                                    @elseif($m->tipe === 'keluar')
                                        <span class="badge bg-danger">Keluar</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Adjustment</span>
                                    @endif
                                </td>
                                <td class="fw-semibold {{ $m->tipe === 'masuk' ? 'text-success' : 'text-danger' }}">
                                    {{ $m->tipe === 'masuk' ? '+' : '-' }}{{ number_format($m->jumlah, 2) }}
                                </td>
                                <td class="small">{{ number_format($m->stok_sebelum, 2) }}</td>
                                <td class="small fw-semibold">{{ number_format($m->stok_sesudah, 2) }}</td>
                                <td class="small text-muted">{{ $m->referensi ?? '-' }}</td>
                                <td class="small">{{ $m->user?->name ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
