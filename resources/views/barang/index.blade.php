@extends('layouts.app')
@section('title', 'Data Barang')
@section('breadcrumb')
    <li class="breadcrumb-item active">Data Barang</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <h4><i class="fas fa-boxes me-2"></i>Data Barang</h4>
        <p class="text-muted mb-0">Kelola semua data barang inventori klinik</p>
    </div>
    @if(!auth()->user()->isStaffKlinik())
    <a href="{{ route('barang.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Tambah Barang
    </a>
    @endif
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Cari nama, kode, barcode..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="kategori_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}" {{ request('kategori_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="cabang_id" class="form-select form-select-sm" onchange="this.form.ruang_dental_id.value=''">
                    <option value="">Semua Cabang</option>
                    @foreach($cabang as $c)
                        <option value="{{ $c->id }}" {{ request('cabang_id') == $c->id ? 'selected' : '' }}>{{ $c->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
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
            <div class="col-md-1">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Status</option>
                    <option value="menipis" {{ request('status') == 'menipis' ? 'selected' : '' }}>Menipis</option>
                    <option value="habis" {{ request('status') == 'habis' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill"><i class="fas fa-search me-1"></i>Filter</button>
                <a href="{{ route('barang.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Export & Info -->
<div class="d-flex gap-2 mb-3 flex-wrap align-items-center">
    <a href="{{ route('laporan.export-stok-pdf') }}" class="btn btn-sm btn-outline-danger">
        <i class="fas fa-file-pdf me-1"></i>Export PDF
    </a>
    <a href="{{ route('laporan.export-stok-excel') }}" class="btn btn-sm btn-outline-success">
        <i class="fas fa-file-excel me-1"></i>Export Excel
    </a>
    <span class="text-muted small ms-2">
        Total: <strong>{{ $barang->total() }}</strong> barang ditemukan
    </span>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">Foto</th>
                        <th>Kode / Nama</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Stok</th>
                        <th>Harga Beli</th>
                        <th>Kadaluarsa</th>
                        <th>Status</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barang as $b)
                    <tr>
                        <td>
                            @if($b->foto)
                                <img src="{{ Storage::url($b->foto) }}" class="rounded" width="40" height="40" style="object-fit:cover">
                            @else
                                <div style="width:40px;height:40px;background:#e8f5ee;border-radius:6px;display:flex;align-items:center;justify-content:center;">
                                    <i class="fas fa-box text-muted small"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $b->nama }}</div>
                            <div class="text-muted small">{{ $b->kode }}</div>
                        </td>
                        <td>
                            <span class="badge" style="background:#e8f5ee;color:#1e6b3e">
                                {{ $b->kategori?->nama ?? '-' }}
                            </span>
                        </td>
                        <td class="small">
                            @if($b->ruangDental)
                                <div class="fw-semibold" style="font-size:0.8rem">{{ $b->ruangDental->nama }}</div>
                                <div class="text-muted" style="font-size:0.72rem">{{ $b->ruangDental->cabang?->nama }}</div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-bold {{ $b->stok <= 0 ? 'text-danger' : ($b->isStokMenipis() ? 'text-warning' : 'text-success') }}">
                                {{ number_format($b->stok, 2) }}
                            </span>
                            <small class="text-muted">{{ $b->satuan?->singkatan }}</small>
                        </td>
                        <td class="small">Rp {{ number_format($b->harga_beli, 0, ',', '.') }}</td>
                        <td class="small">
                            @if($b->tanggal_kadaluarsa)
                                @if($b->tanggal_kadaluarsa->isPast())
                                    <span class="text-danger fw-semibold">{{ $b->tanggal_kadaluarsa->format('d/m/Y') }}</span>
                                    <div style="font-size:0.7rem" class="text-danger">Kadaluarsa!</div>
                                @elseif($b->tanggal_kadaluarsa->diffInDays() <= 30)
                                    <span class="text-warning fw-semibold">{{ $b->tanggal_kadaluarsa->format('d/m/Y') }}</span>
                                    <div style="font-size:0.7rem" class="text-warning">Segera exp</div>
                                @else
                                    <span>{{ $b->tanggal_kadaluarsa->format('d/m/Y') }}</span>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($b->stok <= 0)
                                <span class="badge badge-habis">Habis</span>
                            @elseif($b->isStokMenipis())
                                <span class="badge badge-menipis">Menipis</span>
                            @else
                                <span class="badge badge-normal">Normal</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('barang.show', $b) }}" class="btn btn-xs btn-outline-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(!auth()->user()->isStaffKlinik())
                                <a href="{{ route('barang.edit', $b) }}" class="btn btn-xs btn-outline-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if(auth()->user()->isSuperAdmin())
                                <form action="{{ route('barang.destroy', $b) }}" method="POST" class="form-delete d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="fas fa-box-open fs-2 d-block mb-2"></i>
                            Tidak ada data barang
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($barang->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">Halaman {{ $barang->currentPage() }} dari {{ $barang->lastPage() }}</small>
        {{ $barang->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
