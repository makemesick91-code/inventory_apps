@extends('layouts.app')
@section('title', 'Riwayat Mutasi Stok')
@section('breadcrumb')
    <li class="breadcrumb-item active">Riwayat Mutasi</li>
@endsection

@section('content')
<div class="page-header">
    <h4><i class="fas fa-exchange-alt me-2"></i>Riwayat Mutasi Stok</h4>
    <p class="text-muted mb-0">Riwayat lengkap semua perubahan stok barang</p>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="barang_id" class="form-select form-select-sm">
                    <option value="">Semua Barang</option>
                    @foreach($barang as $b)
                        <option value="{{ $b->id }}" {{ request('barang_id') == $b->id ? 'selected' : '' }}>{{ $b->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="tipe" class="form-select form-select-sm">
                    <option value="">Semua Tipe</option>
                    <option value="masuk" {{ request('tipe') == 'masuk' ? 'selected' : '' }}>Masuk</option>
                    <option value="keluar" {{ request('tipe') == 'keluar' ? 'selected' : '' }}>Keluar</option>
                    <option value="adjustment" {{ request('tipe') == 'adjustment' ? 'selected' : '' }}>Adjustment</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="tanggal_dari" class="form-control form-control-sm" value="{{ request('tanggal_dari') }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="tanggal_sampai" class="form-control form-control-sm" value="{{ request('tanggal_sampai') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill"><i class="fas fa-search me-1"></i>Filter</button>
                <a href="{{ route('mutasi.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Barang</th>
                        <th class="text-center">Tipe</th>
                        <th class="text-end">Jumlah</th>
                        <th class="text-end">Stok Sebelum</th>
                        <th class="text-end">Stok Sesudah</th>
                        <th>Referensi</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mutasi as $m)
                    <tr>
                        <td class="small text-muted">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="fw-semibold small">{{ $m->barang?->nama }}</div>
                            <div class="text-muted" style="font-size:0.72rem">{{ $m->barang?->kode }}</div>
                        </td>
                        <td class="text-center">
                            @if($m->tipe === 'masuk')
                                <span class="badge" style="background:#e8f5ee;color:#1e6b3e"><i class="fas fa-arrow-down me-1"></i>Masuk</span>
                            @elseif($m->tipe === 'keluar')
                                <span class="badge" style="background:#ffeef0;color:#dc3545"><i class="fas fa-arrow-up me-1"></i>Keluar</span>
                            @else
                                <span class="badge" style="background:#fff8e1;color:#856404"><i class="fas fa-sliders-h me-1"></i>Adj.</span>
                            @endif
                        </td>
                        <td class="text-end fw-bold">{{ number_format($m->jumlah, 2) }} <small class="text-muted fw-normal">{{ $m->barang?->satuan?->singkatan }}</small></td>
                        <td class="text-end text-muted small">{{ number_format($m->stok_sebelum, 2) }}</td>
                        <td class="text-end small fw-semibold" style="color:#2E8B57">{{ number_format($m->stok_sesudah, 2) }}</td>
                        <td class="small text-muted">{{ $m->referensi ?? '-' }}</td>
                        <td class="small">{{ $m->user?->name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data mutasi stok</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $mutasi->links() }}</div>
</div>
@endsection
