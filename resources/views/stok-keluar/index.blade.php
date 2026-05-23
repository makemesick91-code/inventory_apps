@extends('layouts.app')
@section('title', 'Stok Keluar')
@section('breadcrumb')
    <li class="breadcrumb-item active">Stok Keluar</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <h4><i class="fas fa-arrow-circle-up me-2 text-warning"></i>Stok Keluar</h4>
        <p class="text-muted mb-0">Catat penggunaan dan pengeluaran barang dari inventori</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fas fa-plus me-1"></i>Tambah Stok Keluar
    </button>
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
                <label class="form-label small mb-1">Barang</label>
                <select name="barang_id" class="form-select form-select-sm">
                    <option value="">Semua Barang</option>
                    @foreach($barangFilter as $b)
                        <option value="{{ $b->id }}" {{ request('barang_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->nama }}
                        </option>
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
                <a href="{{ route('stok-keluar.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Summary -->
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card" style="border-left:4px solid #dc3545;">
            <div class="card-body py-2">
                <div class="small text-muted">Total Transaksi Keluar</div>
                <div class="fw-bold fs-5 text-danger">{{ $stokKeluar->total() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card" style="border-left:4px solid #FFC107;">
            <div class="card-body py-2">
                <div class="small text-muted">Total Item Keluar</div>
                <div class="fw-bold fs-5 text-warning">{{ number_format($totalJumlah, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card" style="border-left:4px solid #6f42c1;">
            <div class="card-body py-2">
                <div class="small text-muted">Total Nilai Keluar</div>
                <div class="fw-bold fs-5 text-purple">Rp {{ number_format($totalNilai, 0, ',', '.') }}</div>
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
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Tujuan</th>
                        <th>Keterangan</th>
                        <th>Petugas</th>
                        @if(auth()->user()->isSuperAdmin())
                        <th width="80">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($stokKeluar as $sk)
                    <tr>
                        <td class="small">{{ $sk->tanggal->format('d/m/Y') }}</td>
                        <td>
                            <div class="fw-semibold small">{{ $sk->barang?->nama }}</div>
                            <div class="text-muted" style="font-size:0.72rem">{{ $sk->barang?->kode }}</div>
                        </td>
                        <td>
                            <span class="fw-bold text-danger">-{{ number_format($sk->jumlah, 2) }}</span>
                            <small class="text-muted">{{ $sk->barang?->satuan?->singkatan }}</small>
                        </td>
                        <td class="small">{{ $sk->tujuan ?? '-' }}</td>
                        <td class="small text-muted">{{ $sk->keterangan ?? '-' }}</td>
                        <td class="small">{{ $sk->user?->name ?? '-' }}</td>
                        @if(auth()->user()->isSuperAdmin())
                        <td>
                            <form action="{{ route('stok-keluar.destroy', $sk) }}" method="POST" class="form-delete d-inline">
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
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fs-2 d-block mb-2"></i>
                            Belum ada data stok keluar
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($stokKeluar->hasPages())
    <div class="card-footer">
        {{ $stokKeluar->withQueryString()->links() }}
    </div>
    @endif
</div>

<!-- Modal Tambah Stok Keluar -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#e0a800,#FFC107);">
                <h5 class="modal-title text-dark fw-bold">
                    <i class="fas fa-arrow-circle-up me-2"></i>Tambah Stok Keluar
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('stok-keluar.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Cabang</label>
                            <select id="skCabangFilter" class="form-select" onchange="skFilterCabang(this.value)">
                                <option value="">-- Semua Cabang --</option>
                                @foreach($cabang as $c)
                                    <option value="{{ $c->id }}">{{ $c->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Ruang Dental</label>
                            <select id="skRuangDentalFilter" class="form-select" onchange="skResetBarang()">
                                <option value="">-- Semua Ruang --</option>
                                @foreach($ruangDental as $r)
                                    <option value="{{ $r->id }}" data-cabang="{{ $r->cabang_id }}">
                                        {{ $r->cabang?->nama }} - {{ $r->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold small">Barang <span class="text-danger">*</span></label>
                            <input type="hidden" name="barang_id" id="skBarangId" required>
                            <div class="position-relative">
                                <input type="text" id="skBarangSearch" class="form-control"
                                       placeholder="Ketik nama atau kode barang..." autocomplete="off">
                                <div id="skBarangDropdown" class="dropdown-menu w-100 shadow-sm p-0"
                                     style="display:none;max-height:220px;overflow-y:auto;position:absolute;z-index:1055;top:100%;left:0;border-radius:0 0 6px 6px"></div>
                            </div>
                            <div id="stokAvailable" class="mt-2 d-none">
                                <div class="alert alert-info py-2 mb-0 small">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Stok tersedia: <strong id="stokValue">0</strong> <span id="satuanValue"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Jumlah <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah" id="jumlahKeluar" class="form-control"
                                   step="0.01" min="0.01" placeholder="0.00" required
                                   oninput="checkStok(this)">
                            <div id="stokWarning" class="form-text text-danger d-none">
                                <i class="fas fa-exclamation-triangle"></i> Jumlah melebihi stok tersedia!
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control"
                                   value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Tujuan</label>
                            <input type="text" name="tujuan" class="form-control"
                                   placeholder="mis: Pasien, Poliklinik A">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold small">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="2"
                                      placeholder="Keterangan pengeluaran barang (opsional)"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-1"></i>Simpan Stok Keluar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let skSearchTimer;
let stokMax = 0;

function skFilterCabang(cabangId) {
    const rd = document.getElementById('skRuangDentalFilter');
    Array.from(rd.options).forEach(opt => {
        if (!opt.value) return;
        opt.style.display = (!cabangId || opt.dataset.cabang === cabangId) ? '' : 'none';
    });
    rd.value = '';
    skResetBarang();
}

function skResetBarang() {
    document.getElementById('skBarangId').value = '';
    document.getElementById('skBarangSearch').value = '';
    document.getElementById('skBarangDropdown').style.display = 'none';
    document.getElementById('stokAvailable').classList.add('d-none');
    stokMax = 0;
}

document.getElementById('skBarangSearch').addEventListener('input', function() {
    clearTimeout(skSearchTimer);
    const q = this.value.trim();
    const dd = document.getElementById('skBarangDropdown');
    if (q.length < 2) { dd.style.display = 'none'; return; }
    skSearchTimer = setTimeout(() => {
        const rdId = document.getElementById('skRuangDentalFilter').value;
        const cabId = document.getElementById('skCabangFilter').value;
        let url = `/barang/search?q=${encodeURIComponent(q)}`;
        if (rdId) url += `&ruang_dental_id=${rdId}`;
        else if (cabId) url += `&cabang_id=${cabId}`;
        fetch(url)
            .then(r => r.json())
            .then(data => {
                const filtered = data.filter(b => parseFloat(b.stok) > 0);
                if (!filtered.length) {
                    dd.innerHTML = '<div class="dropdown-item text-muted py-2">Barang tidak ditemukan atau stok habis</div>';
                } else {
                    dd.innerHTML = filtered.map(b => {
                        const stokNum = parseFloat(b.stok);
                        const satuan = b.satuan ? b.satuan.singkatan : '';
                        const stokClass = stokNum <= parseFloat(b.stok_minimum || 0) && stokNum > 0
                            ? 'text-warning' : 'text-success';
                        const ruang = b.ruang_dental ? b.ruang_dental.nama : '';
                        const cab = b.ruang_dental && b.ruang_dental.cabang ? b.ruang_dental.cabang.nama : '';
                        const lokasi = cab && ruang ? `${cab} › ${ruang}` : (ruang || cab || '');
                        return `<a href="#" class="dropdown-item py-2 border-bottom"
                                   data-id="${b.id}"
                                   data-stok="${b.stok}"
                                   data-satuan="${satuan}"
                                   data-label="${b.nama} (${b.kode})">
                            <div class="fw-semibold" style="font-size:0.85rem">${b.nama}</div>
                            <div class="d-flex flex-wrap gap-2 align-items-center" style="font-size:0.75rem;color:#6c757d">
                                <span>${b.kode}</span>
                                <span class="badge bg-light border ${stokClass}">Stok: ${stokNum.toFixed(2)} ${satuan}</span>
                                ${lokasi ? `<span class="badge" style="background:#e8f5ee;color:#1e6b3e"><i class="fas fa-map-marker-alt me-1"></i>${lokasi}</span>` : ''}
                            </div>
                        </a>`;
                    }).join('');
                }
                dd.style.display = 'block';
            });
    }, 300);
});

document.getElementById('skBarangDropdown').addEventListener('click', function(e) {
    const item = e.target.closest('[data-id]');
    if (!item) return;
    e.preventDefault();
    document.getElementById('skBarangId').value = item.dataset.id;
    document.getElementById('skBarangSearch').value = item.dataset.label;
    this.style.display = 'none';
    stokMax = parseFloat(item.dataset.stok);
    const satuan = item.dataset.satuan;
    document.getElementById('stokAvailable').classList.remove('d-none');
    document.getElementById('stokValue').textContent = stokMax.toFixed(2);
    document.getElementById('satuanValue').textContent = satuan;
    checkStok(document.getElementById('jumlahKeluar'));
});

document.addEventListener('click', function(e) {
    if (!e.target.closest('#skBarangSearch') && !e.target.closest('#skBarangDropdown'))
        document.getElementById('skBarangDropdown').style.display = 'none';
});

document.getElementById('modalTambah').addEventListener('hidden.bs.modal', function() {
    document.getElementById('skBarangId').value = '';
    document.getElementById('skBarangSearch').value = '';
    document.getElementById('skBarangDropdown').style.display = 'none';
    document.getElementById('stokAvailable').classList.add('d-none');
    stokMax = 0;
    document.getElementById('jumlahKeluar').value = '';
    document.getElementById('stokWarning').classList.add('d-none');
    document.getElementById('skCabangFilter').value = '';
    document.getElementById('skRuangDentalFilter').value = '';
    skFilterCabang('');
});

function checkStok(input) {
    const val = parseFloat(input.value) || 0;
    const warn = document.getElementById('stokWarning');
    if (stokMax > 0 && val > stokMax) {
        warn.classList.remove('d-none');
        input.classList.add('border-danger');
    } else {
        warn.classList.add('d-none');
        input.classList.remove('border-danger');
    }
}
</script>
@endpush
