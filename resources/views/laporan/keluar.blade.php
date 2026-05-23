@extends('layouts.app')
@section('title', 'Laporan Stok Keluar')
@section('breadcrumb')
    <li class="breadcrumb-item active">Laporan Keluar</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div><h4><i class="fas fa-file-alt me-2"></i>Laporan Stok Keluar</h4></div>
    <div class="d-flex gap-2">
        <a href="{{ route('laporan.export-keluar-pdf', request()->all()) }}" class="btn btn-outline-danger btn-sm"><i class="fas fa-file-pdf me-1"></i>PDF</a>
        <a href="{{ route('laporan.export-keluar-excel', request()->all()) }}" class="btn btn-outline-success btn-sm"><i class="fas fa-file-excel me-1"></i>Excel</a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3"><label class="form-label small mb-1">Dari Tanggal</label><input type="date" name="tanggal_dari" class="form-control form-control-sm" value="{{ request('tanggal_dari') }}"></div>
            <div class="col-md-3"><label class="form-label small mb-1">Sampai Tanggal</label><input type="date" name="tanggal_sampai" class="form-control form-control-sm" value="{{ request('tanggal_sampai') }}"></div>
            <div class="col-md-3 d-flex gap-2 align-self-end">
                <button type="submit" class="btn btn-sm btn-primary flex-fill"><i class="fas fa-search me-1"></i>Filter</button>
                <a href="{{ route('laporan.keluar') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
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
                        <th class="text-end">Jumlah</th>
                        <th>Tujuan</th>
                        <th>Keterangan</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $d)
                    <tr>
                        <td class="small text-muted">{{ $d->nomor_transaksi }}</td>
                        <td class="small">{{ $d->tanggal->format('d/m/Y') }}</td>
                        <td class="fw-semibold small">{{ $d->barang?->nama }}</td>
                        <td class="text-end fw-bold text-danger">{{ number_format($d->jumlah, 2) }} <small class="text-muted fw-normal">{{ $d->barang?->satuan?->singkatan }}</small></td>
                        <td class="small">{{ $d->tujuan ?? '-' }}</td>
                        <td class="small text-muted">{{ $d->keterangan ?? '-' }}</td>
                        <td class="small">{{ $d->user?->name }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada data stok keluar</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer"><span class="small text-muted">Total {{ $data->count() }} transaksi</span></div>
</div>
@endsection
