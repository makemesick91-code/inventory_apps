@extends('layouts.app')
@section('title', 'Stok Masuk')
@section('breadcrumb')
    <li class="breadcrumb-item active">Stok Masuk</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <h4><i class="fas fa-arrow-circle-down me-2 text-success"></i>Stok Masuk</h4>
        <p class="text-muted mb-0">Catat penerimaan barang dari supplier</p>
    </div>
    @if(!auth()->user()->isStaffKlinik())
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fas fa-plus me-1"></i>Tambah Stok Masuk
    </button>
    @endif
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small mb-1">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control form-control-sm" value="{{ request('dari') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control form-control-sm" value="{{ request('sampai') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Supplier</label>
                <select name="supplier_id" class="form-select form-select-sm">
                    <option value="">Semua Supplier</option>
                    @foreach($supplier as $s)
                        <option value="{{ $s->id }}" {{ request('supplier_id') == $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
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
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">
                    <i class="fas fa-search me-1"></i>Filter
                </button>
                <a href="{{ route('stok-masuk.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card" style="border-left:4px solid #2E8B57;">
            <div class="card-body py-2">
                <div class="small text-muted">Total Transaksi</div>
                <div class="fw-bold fs-5" style="color:#2E8B57">{{ $stokMasuk->total() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card" style="border-left:4px solid #FFC107;">
            <div class="card-body py-2">
                <div class="small text-muted">Total Item Diterima</div>
                <div class="fw-bold fs-5 text-warning">{{ number_format($totalJumlah, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card" style="border-left:4px solid #0d6efd;">
            <div class="card-body py-2">
                <div class="small text-muted">Total Nilai</div>
                <div class="fw-bold fs-5 text-primary">Rp {{ number_format($totalNilai, 0, ',', '.') }}</div>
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
                        <th>Tanggal</th>
                        <th>No. Faktur</th>
                        <th>Barang</th>
                        <th>Supplier</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Total</th>
                        <th>Petugas</th>
                        @if(!auth()->user()->isStaffKlinik())
                        <th width="80">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($stokMasuk as $sm)
                    <tr>
                        <td class="small">{{ $sm->tanggal->format('d/m/Y') }}</td>
                        <td class="small">
                            @if($sm->no_faktur)
                                <span class="badge bg-light text-dark border">{{ $sm->no_faktur }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold small">{{ $sm->barang?->nama }}</div>
                            <div class="text-muted" style="font-size:0.72rem">{{ $sm->barang?->kode }}</div>
                        </td>
                        <td class="small">{{ $sm->supplier?->nama ?? '-' }}</td>
                        <td>
                            <span class="fw-bold text-success">+{{ number_format($sm->jumlah, 2) }}</span>
                            <small class="text-muted">{{ $sm->barang?->satuan?->singkatan }}</small>
                        </td>
                        <td class="small">Rp {{ number_format($sm->harga_satuan, 0, ',', '.') }}</td>
                        <td class="small fw-semibold">Rp {{ number_format($sm->jumlah * $sm->harga_satuan, 0, ',', '.') }}</td>
                        <td class="small">{{ $sm->user?->name ?? '-' }}</td>
                        @if(!auth()->user()->isStaffKlinik())
                        <td>
                            <form action="{{ route('stok-masuk.destroy', $sm) }}" method="POST" class="form-delete d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-outline-danger" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fs-2 d-block mb-2"></i>
                            Belum ada data stok masuk
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($stokMasuk->hasPages())
    <div class="card-footer">
        {{ $stokMasuk->withQueryString()->links() }}
    </div>
    @endif
</div>

<!-- Modal Tambah Stok Masuk -->
@if(!auth()->user()->isStaffKlinik())
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#1e6b3e,#2E8B57);">
                <h5 class="modal-title text-white fw-bold">
                    <i class="fas fa-arrow-circle-down me-2"></i>Tambah Stok Masuk
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('stok-masuk.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Cabang</label>
                            <select id="smCabangFilter" class="form-select" onchange="smFilterCabang(this.value)">
                                <option value="">-- Semua Cabang --</option>
                                @foreach($cabang as $c)
                                    <option value="{{ $c->id }}">{{ $c->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Ruang Dental</label>
                            <select id="smRuangDentalFilter" class="form-select" onchange="smResetBarang()">
                                <option value="">-- Semua Ruang --</option>
                                @foreach($ruangDental as $r)
                                    <option value="{{ $r->id }}" data-cabang="{{ $r->cabang_id }}">
                                        {{ $r->cabang?->nama }} - {{ $r->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Barang <span class="text-danger">*</span></label>
                            <input type="hidden" name="barang_id" id="smBarangId" required>
                            <div class="position-relative">
                                <input type="text" id="smBarangSearch" class="form-control"
                                       placeholder="Ketik nama atau kode barang..." autocomplete="off">
                                <div id="smBarangDropdown" class="dropdown-menu w-100 shadow-sm p-0"
                                     style="display:none;max-height:220px;overflow-y:auto;position:absolute;z-index:1055;top:100%;left:0;border-radius:0 0 6px 6px"></div>
                            </div>
                            <div id="stokInfo" class="form-text text-muted mt-1"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Supplier</label>
                            <select name="supplier_id" class="form-select">
                                <option value="">-- Pilih Supplier (Opsional) --</option>
                                @foreach($supplier as $s)
                                    <option value="{{ $s->id }}">{{ $s->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Jumlah <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah" class="form-control" step="0.01" min="0.01"
                                   placeholder="0.00" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Harga Satuan (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga_satuan" id="hargaSatuan" class="form-control"
                                       step="0.01" min="0" value="0" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control"
                                   value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">No. Faktur</label>
                            <input type="text" name="no_faktur" class="form-control"
                                   placeholder="Nomor faktur (opsional)">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control"
                                   placeholder="Keterangan (opsional)">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Simpan Stok Masuk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
let smSearchTimer;

function smFilterCabang(cabangId) {
    const rd = document.getElementById('smRuangDentalFilter');
    Array.from(rd.options).forEach(opt => {
        if (!opt.value) return;
        opt.style.display = (!cabangId || opt.dataset.cabang === cabangId) ? '' : 'none';
    });
    rd.value = '';
    smResetBarang();
}

function smResetBarang() {
    document.getElementById('smBarangId').value = '';
    document.getElementById('smBarangSearch').value = '';
    document.getElementById('smBarangDropdown').style.display = 'none';
    document.getElementById('stokInfo').textContent = '';
}

document.getElementById('smBarangSearch').addEventListener('input', function() {
    clearTimeout(smSearchTimer);
    const q = this.value.trim();
    const dd = document.getElementById('smBarangDropdown');
    if (q.length < 2) { dd.style.display = 'none'; return; }
    smSearchTimer = setTimeout(() => {
        const rdId = document.getElementById('smRuangDentalFilter').value;
        const cabId = document.getElementById('smCabangFilter').value;
        let url = `/barang/search?q=${encodeURIComponent(q)}`;
        if (rdId) url += `&ruang_dental_id=${rdId}`;
        else if (cabId) url += `&cabang_id=${cabId}`;
        fetch(url)
            .then(r => r.json())
            .then(data => {
                if (!data.length) {
                    dd.innerHTML = '<div class="dropdown-item text-muted py-2">Barang tidak ditemukan</div>';
                } else {
                    dd.innerHTML = data.map(b => {
                        const satuan = b.satuan ? b.satuan.singkatan : '';
                        const ruang = b.ruang_dental ? b.ruang_dental.nama : '';
                        const cab = b.ruang_dental && b.ruang_dental.cabang ? b.ruang_dental.cabang.nama : '';
                        const lokasi = cab && ruang ? `${cab} › ${ruang}` : (ruang || cab || '');
                        return `<a href="#" class="dropdown-item py-2 border-bottom"
                           data-id="${b.id}"
                           data-stok="${b.stok}"
                           data-satuan="${satuan}"
                           data-harga="${b.harga_beli}"
                           data-label="${b.nama} (${b.kode})">
                            <div class="fw-semibold" style="font-size:0.85rem">${b.nama}</div>
                            <div class="d-flex flex-wrap gap-2" style="font-size:0.75rem;color:#6c757d">
                                <span>${b.kode}</span>
                                <span class="badge bg-light text-dark border">Stok: ${parseFloat(b.stok).toFixed(2)} ${satuan}</span>
                                ${lokasi ? `<span class="badge" style="background:#e8f5ee;color:#1e6b3e"><i class="fas fa-map-marker-alt me-1"></i>${lokasi}</span>` : ''}
                            </div>
                        </a>`;
                    }).join('');
                }
                dd.style.display = 'block';
            });
    }, 300);
});

document.getElementById('smBarangDropdown').addEventListener('click', function(e) {
    const item = e.target.closest('[data-id]');
    if (!item) return;
    e.preventDefault();
    document.getElementById('smBarangId').value = item.dataset.id;
    document.getElementById('smBarangSearch').value = item.dataset.label;
    this.style.display = 'none';
    document.getElementById('stokInfo').textContent =
        `Stok saat ini: ${parseFloat(item.dataset.stok).toFixed(2)} ${item.dataset.satuan}`;
    document.getElementById('hargaSatuan').value = item.dataset.harga || 0;
});

document.addEventListener('click', function(e) {
    if (!e.target.closest('#smBarangSearch') && !e.target.closest('#smBarangDropdown'))
        document.getElementById('smBarangDropdown').style.display = 'none';
});

document.getElementById('modalTambah').addEventListener('hidden.bs.modal', function() {
    document.getElementById('smBarangId').value = '';
    document.getElementById('smBarangSearch').value = '';
    document.getElementById('smBarangDropdown').style.display = 'none';
    document.getElementById('stokInfo').textContent = '';
    document.getElementById('hargaSatuan').value = 0;
    document.getElementById('smCabangFilter').value = '';
    document.getElementById('smRuangDentalFilter').value = '';
    smFilterCabang('');
});

@if(session('open_modal'))
document.addEventListener('DOMContentLoaded', function() {
    new bootstrap.Modal(document.getElementById('modalTambah')).show();
});
@endif
</script>
@endpush
