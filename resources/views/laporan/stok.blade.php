@extends('layouts.app')
@section('title', 'Laporan Stok Barang')
@section('breadcrumb')
    <li class="breadcrumb-item active">Laporan Stok</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div><h4><i class="fas fa-chart-bar me-2"></i>Laporan Stok Barang</h4></div>
    <div class="d-flex gap-2">
        <a href="{{ route('laporan.export-stok-pdf', request()->all()) }}" class="btn btn-outline-danger btn-sm">
            <i class="fas fa-file-pdf me-1"></i>Export PDF
        </a>
        <a href="{{ route('laporan.export-stok-excel', request()->all()) }}" class="btn btn-outline-success btn-sm">
            <i class="fas fa-file-excel me-1"></i>Export Excel
        </a>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-print me-1"></i>Print
        </button>
    </div>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Kategori</label>
                <select name="kategori_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}" {{ request('kategori_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Cabang</label>
                <select name="cabang_id" class="form-select form-select-sm" onchange="this.form.ruang_dental_id.value=''">
                    <option value="">Semua Cabang</option>
                    @foreach($cabang as $c)
                        <option value="{{ $c->id }}" {{ request('cabang_id') == $c->id ? 'selected' : '' }}>{{ $c->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Ruang Dental</label>
                <select name="ruang_dental_id" class="form-select form-select-sm">
                    <option value="">Semua Ruang</option>
                    @foreach($cabang as $c)
                        <optgroup label="{{ $c->nama }}">
                            @foreach($ruangDental->where('cabang_id', $c->id) as $r)
                                <option value="{{ $r->id }}" {{ request('ruang_dental_id') == $r->id ? 'selected' : '' }}>{{ $r->nama }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Status Stok</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="menipis" {{ request('status') == 'menipis' ? 'selected' : '' }}>Stok Menipis</option>
                    <option value="habis" {{ request('status') == 'habis' ? 'selected' : '' }}>Stok Habis</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill"><i class="fas fa-search me-1"></i>Filter</button>
                <a href="{{ route('laporan.stok') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card text-center" style="border-left:4px solid #2E8B57">
            <div class="card-body py-2">
                <div class="fs-4 fw-bold" style="color:#2E8B57">{{ $barang->count() }}</div>
                <div class="small text-muted">Total Item Barang</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center" style="border-left:4px solid #FFC107">
            <div class="card-body py-2">
                <div class="fs-4 fw-bold text-warning">{{ $barang->filter(fn($b) => $b->isStokMenipis() && $b->stok > 0)->count() }}</div>
                <div class="small text-muted">Stok Menipis</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center" style="border-left:4px solid #dc3545">
            <div class="card-body py-2">
                <div class="fs-4 fw-bold text-danger">{{ $barang->filter(fn($b) => $b->stok <= 0)->count() }}</div>
                <div class="small text-muted">Stok Habis</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th class="text-end">Stok</th>
                        <th class="text-end">Min</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-end">Nilai Stok</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp
                    @forelse($barang as $i => $b)
                    @php $nilai = $b->stok * $b->harga_beli; $grandTotal += $nilai; @endphp
                    <tr>
                        <td class="text-muted small">{{ $i + 1 }}</td>
                        <td class="small text-muted">{{ $b->kode }}</td>
                        <td class="fw-semibold">{{ $b->nama }}</td>
                        <td><span class="badge" style="background:#e8f5ee;color:#1e6b3e;font-size:0.75rem">{{ $b->kategori?->nama ?? '-' }}</span></td>
                        <td class="small">
                            @if($b->ruangDental)
                                <div style="font-size:0.8rem" class="fw-semibold">{{ $b->ruangDental->nama }}</div>
                                <div style="font-size:0.72rem" class="text-muted">{{ $b->ruangDental->cabang?->nama }}</div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end fw-bold {{ $b->stok <= 0 ? 'text-danger' : ($b->isStokMenipis() ? 'text-warning' : 'text-success') }}">
                            {{ number_format($b->stok, 2) }} <small class="fw-normal text-muted">{{ $b->satuan?->singkatan }}</small>
                        </td>
                        <td class="text-end small text-muted">{{ number_format($b->stok_minimum, 2) }}</td>
                        <td class="text-end small">Rp {{ number_format($b->harga_beli, 0, ',', '.') }}</td>
                        <td class="text-end small fw-semibold">Rp {{ number_format($nilai, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if($b->stok <= 0)
                                <span class="badge badge-habis">Habis</span>
                            @elseif($b->isStokMenipis())
                                <span class="badge badge-menipis">Menipis</span>
                            @else
                                <span class="badge badge-normal">Normal</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center py-4 text-muted">Tidak ada data barang</td></tr>
                    @endforelse
                </tbody>
                @if($barang->count() > 0)
                <tfoot>
                    <tr style="background:#e8f5ee;font-weight:bold">
                        <td colspan="8" class="text-end" style="color:#1e6b3e">Total Nilai Stok:</td>
                        <td class="text-end" style="color:#1e6b3e">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
