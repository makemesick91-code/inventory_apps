@extends('layouts.app')
@section('title', 'Laporan Stok Masuk')
@section('breadcrumb')
    <li class="breadcrumb-item active">Laporan Masuk</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div><h4><i class="fas fa-file-alt me-2"></i>Laporan Stok Masuk</h4></div>
    <div class="d-flex gap-2">
        <a href="{{ route('laporan.export-masuk-pdf', request()->all()) }}" class="btn btn-outline-danger btn-sm"><i class="fas fa-file-pdf me-1"></i>PDF</a>
        <a href="{{ route('laporan.export-masuk-excel', request()->all()) }}" class="btn btn-outline-success btn-sm"><i class="fas fa-file-excel me-1"></i>Excel</a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" class="form-control form-control-sm" value="{{ request('tanggal_dari') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" class="form-control form-control-sm" value="{{ request('tanggal_sampai') }}">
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
            <div class="col-md-3">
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
            <div class="col-md-3 d-flex gap-2 align-self-end">
                <button type="submit" class="btn btn-sm btn-primary flex-fill"><i class="fas fa-search me-1"></i>Filter</button>
                <a href="{{ route('laporan.masuk') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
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
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Lokasi</th>
                        <th>Supplier</th>
                        <th class="text-end">Jumlah</th>
                        <th class="text-end">Harga Satuan</th>
                        <th class="text-end">Total</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp
                    @forelse($data as $d)
                    @php $grandTotal += $d->total_harga; @endphp
                    <tr>
                        <td class="small text-muted">{{ $d->nomor_transaksi }}</td>
                        <td class="small">{{ $d->tanggal->format('d/m/Y') }}</td>
                        <td class="fw-semibold small">{{ $d->barang?->nama }}</td>
                        <td class="small">
                            @if($d->barang?->ruangDental)
                                <div style="font-size:0.8rem" class="fw-semibold">{{ $d->barang->ruangDental->nama }}</div>
                                <div style="font-size:0.72rem" class="text-muted">{{ $d->barang->ruangDental->cabang?->nama }}</div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $d->supplier?->nama ?? '-' }}</td>
                        <td class="text-end fw-bold" style="color:#2E8B57">{{ number_format($d->jumlah, 2) }} <small class="text-muted fw-normal">{{ $d->barang?->satuan?->singkatan }}</small></td>
                        <td class="text-end small">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                        <td class="text-end small fw-semibold">Rp {{ number_format($d->total_harga, 0, ',', '.') }}</td>
                        <td class="small">{{ $d->user?->name }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center py-4 text-muted">Tidak ada data stok masuk</td></tr>
                    @endforelse
                </tbody>
                @if($data->count() > 0)
                <tfoot>
                    <tr style="background:#e8f5ee;font-weight:bold">
                        <td colspan="7" class="text-end" style="color:#1e6b3e">Total Nilai:</td>
                        <td class="text-end" style="color:#1e6b3e">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <span class="small text-muted">Total {{ $data->count() }} transaksi</span>
    </div>
</div>
@endsection
