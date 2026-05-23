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

<!-- Modal Tambah Stok Keluar (multi-item) -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#e0a800,#FFC107);">
                <h5 class="modal-title text-dark fw-bold">
                    <i class="fas fa-arrow-circle-up me-2"></i>Tambah Stok Keluar
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('stok-keluar.store') }}" method="POST" id="formStokKeluar">
                @csrf
                <div class="modal-body">
                    <!-- Shared fields -->
                    <div class="row g-2 mb-3 pb-3 border-bottom">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Tujuan</label>
                            <input type="text" name="tujuan" class="form-control form-control-sm" placeholder="mis: Pasien, Poliklinik A">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Opsional">
                        </div>
                    </div>
                    <!-- Filter pencarian barang -->
                    <div class="row g-2 mb-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small"><i class="fas fa-filter me-1 text-muted"></i>Filter Pencarian Barang</label>
                            <select id="skCabangFilter" class="form-select form-select-sm" onchange="skFilterCabang(this.value)">
                                <option value="">-- Semua Cabang --</option>
                                @foreach($cabang as $c)
                                    <option value="{{ $c->id }}">{{ $c->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">&nbsp;</label>
                            <select id="skRuangFilter" class="form-select form-select-sm">
                                <option value="">-- Semua Ruang --</option>
                                @foreach($ruangDental as $r)
                                    <option value="{{ $r->id }}" data-cabang="{{ $r->cabang_id }}">{{ $r->cabang?->nama }} - {{ $r->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 d-flex justify-content-end">
                            <button type="button" class="btn btn-sm btn-outline-warning" onclick="skAddRow()">
                                <i class="fas fa-plus me-1"></i>Tambah Baris
                            </button>
                        </div>
                    </div>
                    <!-- Items table -->
                    <div class="table-responsive">
                        <table class="table table-bordered mb-1" style="min-width:600px;font-size:0.82rem">
                            <thead class="table-light">
                                <tr>
                                    <th width="36" class="text-center">No</th>
                                    <th style="min-width:260px">Barang <span class="text-danger">*</span></th>
                                    <th style="min-width:130px">Stok Tersedia</th>
                                    <th style="min-width:120px">Jumlah <span class="text-danger">*</span></th>
                                    <th width="44" class="text-center"></th>
                                </tr>
                            </thead>
                            <tbody id="skItemsBody"></tbody>
                        </table>
                    </div>
                    <div class="text-center mt-1">
                        <button type="button" class="btn btn-sm btn-outline-warning" onclick="skAddRow()">
                            <i class="fas fa-plus me-1"></i>Tambah Baris
                        </button>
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
const skBarangCache = {};
const skSearchTimers = {};
const skStokMax = {};
let skRowCount = 0;

function skFilterCabang(cabangId) {
    const rd = document.getElementById('skRuangFilter');
    Array.from(rd.options).forEach(opt => {
        if (!opt.value) return;
        opt.style.display = (!cabangId || opt.dataset.cabang === cabangId) ? '' : 'none';
    });
    rd.value = '';
}

function skAddRow() {
    skRowCount++;
    const n = skRowCount;
    const tr = document.createElement('tr');
    tr.id = `sk-row-${n}`;
    tr.innerHTML = `
        <td class="text-center text-muted align-middle sk-no">${n}</td>
        <td class="position-relative">
            <input type="hidden" name="barang_id[]" id="sk-bid-${n}">
            <input type="text" id="sk-bsearch-${n}" class="form-control form-control-sm"
                   placeholder="Cari barang..." autocomplete="off">
            <div id="sk-bdd-${n}" class="dropdown-menu w-100 shadow-sm p-0"
                 style="display:none;max-height:200px;overflow-y:auto;position:absolute;z-index:1060;top:100%;left:0;border-radius:0 0 6px 6px;min-width:300px"></div>
        </td>
        <td class="align-middle" id="sk-stok-${n}">
            <span class="text-muted small">-</span>
        </td>
        <td>
            <input type="number" name="jumlah[]" id="sk-jml-${n}" class="form-control form-control-sm"
                   step="0.01" min="0.01" placeholder="0.00" required oninput="skCheckStok(${n})">
            <div class="form-text text-danger d-none" id="sk-warn-${n}" style="font-size:0.7rem">
                <i class="fas fa-exclamation-triangle"></i> Melebihi stok!
            </div>
        </td>
        <td class="text-center align-middle">
            <button type="button" class="btn btn-xs btn-outline-danger" onclick="skRemoveRow(${n})">
                <i class="fas fa-times"></i>
            </button>
        </td>
    `;
    document.getElementById('skItemsBody').appendChild(tr);

    const searchInput = document.getElementById(`sk-bsearch-${n}`);
    searchInput.addEventListener('input', function() {
        const q = this.value.trim();
        const dd = document.getElementById(`sk-bdd-${n}`);
        clearTimeout(skSearchTimers[n]);
        if (q.length < 2) { dd.style.display = 'none'; return; }
        skSearchTimers[n] = setTimeout(() => {
            const rdId = document.getElementById('skRuangFilter').value;
            const cabId = document.getElementById('skCabangFilter').value;
            let url = `/barang/search?q=${encodeURIComponent(q)}`;
            if (rdId) url += `&ruang_dental_id=${rdId}`;
            else if (cabId) url += `&cabang_id=${cabId}`;
            fetch(url).then(r => r.json()).then(data => {
                const filtered = data.filter(b => parseFloat(b.stok) > 0);
                skBarangCache[n] = {};
                filtered.forEach(b => { skBarangCache[n][b.id] = b; });
                if (!filtered.length) {
                    dd.innerHTML = '<div class="dropdown-item text-muted py-2 small">Barang tidak ditemukan atau stok habis</div>';
                } else {
                    dd.innerHTML = filtered.map(b => {
                        const satuan = b.satuan?.singkatan || '';
                        const stokNum = parseFloat(b.stok);
                        const stokClass = stokNum <= parseFloat(b.stok_minimum || 0) ? 'text-warning' : 'text-success';
                        const ruang = b.ruang_dental?.nama || '';
                        const cab = b.ruang_dental?.cabang?.nama || '';
                        const lokasi = cab && ruang ? `${cab} › ${ruang}` : (ruang || cab || '');
                        return `<a href="#" class="dropdown-item py-2 border-bottom" data-row="${n}" data-bid="${b.id}">
                            <div class="fw-semibold" style="font-size:0.82rem">${b.nama}</div>
                            <div class="d-flex flex-wrap gap-1" style="font-size:0.72rem;color:#6c757d">
                                <span>${b.kode}</span>
                                <span class="badge bg-light border ${stokClass}">Stok: ${stokNum.toFixed(2)} ${satuan}</span>
                                ${lokasi ? `<span class="badge" style="background:#e8f5ee;color:#1e6b3e">${lokasi}</span>` : ''}
                            </div>
                        </a>`;
                    }).join('');
                }
                dd.style.display = 'block';
            });
        }, 300);
    });
    searchInput.focus();
}

function skRemoveRow(n) {
    document.getElementById(`sk-row-${n}`)?.remove();
    document.querySelectorAll('#skItemsBody tr .sk-no').forEach((el, i) => el.textContent = i + 1);
}

function skCheckStok(n) {
    const jml = parseFloat(document.getElementById(`sk-jml-${n}`)?.value) || 0;
    const max = skStokMax[n] || 0;
    const warn = document.getElementById(`sk-warn-${n}`);
    const inp = document.getElementById(`sk-jml-${n}`);
    if (max > 0 && jml > max) {
        warn?.classList.remove('d-none');
        inp?.classList.add('border-danger');
    } else {
        warn?.classList.add('d-none');
        inp?.classList.remove('border-danger');
    }
}

document.getElementById('modalTambah').addEventListener('click', function(e) {
    const item = e.target.closest('[data-bid]');
    if (!item) return;
    e.preventDefault();
    const n = item.dataset.row;
    const cache = skBarangCache[n] || {};
    const b = cache[item.dataset.bid];
    if (!b) return;
    document.getElementById(`sk-bid-${n}`).value = b.id;
    document.getElementById(`sk-bsearch-${n}`).value = `${b.nama} (${b.kode})`;
    document.getElementById(`sk-bdd-${n}`).style.display = 'none';
    const satuan = b.satuan?.singkatan || '';
    const stokNum = parseFloat(b.stok);
    const stokClass = stokNum <= 0 ? 'text-danger' : (stokNum <= parseFloat(b.stok_minimum || 0) ? 'text-warning fw-bold' : 'text-success fw-bold');
    document.getElementById(`sk-stok-${n}`).innerHTML =
        `<span class="${stokClass}" style="font-size:0.82rem">${stokNum.toFixed(2)} ${satuan}</span>`;
    skStokMax[n] = stokNum;
    skCheckStok(n);
});

document.addEventListener('click', function(e) {
    if (!e.target.closest('[id^="sk-bsearch-"]') && !e.target.closest('[id^="sk-bdd-"]')) {
        document.querySelectorAll('[id^="sk-bdd-"]').forEach(dd => dd.style.display = 'none');
    }
});

document.getElementById('modalTambah').addEventListener('hidden.bs.modal', function() {
    document.getElementById('skItemsBody').innerHTML = '';
    skRowCount = 0;
    document.getElementById('skCabangFilter').value = '';
    document.getElementById('skRuangFilter').value = '';
    skFilterCabang('');
    skAddRow();
});

document.getElementById('formStokKeluar').addEventListener('submit', function(e) {
    const ids = document.querySelectorAll('[name="barang_id[]"]');
    const filled = Array.from(ids).filter(i => i.value);
    if (!filled.length) {
        e.preventDefault();
        alert('Pilih minimal 1 barang terlebih dahulu.');
        return;
    }
    const empty = Array.from(ids).some(i => !i.value);
    if (empty) {
        e.preventDefault();
        alert('Ada baris barang yang belum dipilih. Lengkapi atau hapus baris kosong terlebih dahulu.');
    }
});

document.addEventListener('DOMContentLoaded', function() {
    skAddRow();
});
</script>
@endpush
