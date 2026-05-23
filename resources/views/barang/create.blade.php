@extends('layouts.app')
@section('title', 'Tambah Barang')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('barang.index') }}" style="color:#2E8B57">Data Barang</a></li>
    <li class="breadcrumb-item active">Tambah Barang</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h4><i class="fas fa-plus me-2"></i>Tambah Barang Baru</h4>
        <p class="text-muted mb-0 small">Isi baris di bawah, klik <strong>Tambah Baris</strong> untuk menambah lebih banyak barang sekaligus</p>
    </div>
    <a href="{{ route('barang.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
</div>

<form action="{{ route('barang.store') }}" method="POST" id="formTambahBarang">
    @csrf

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>Ada kesalahan input:</strong>
        <ul class="mb-0 mt-1 small">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center py-2" style="background:#fff">
            <span class="fw-bold small"><i class="fas fa-list me-2" style="color:#2E8B57"></i>Daftar Barang yang Akan Ditambahkan</span>
            <button type="button" class="btn btn-sm btn-outline-success" onclick="brAddRow()">
                <i class="fas fa-plus me-1"></i>Tambah Baris
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0" style="min-width:1000px">
                    <thead class="table-light" style="font-size:0.8rem">
                        <tr>
                            <th width="40" class="text-center">No</th>
                            <th style="min-width:200px">Nama Barang <span class="text-danger">*</span></th>
                            <th style="min-width:150px">Kategori <span class="text-danger">*</span></th>
                            <th style="min-width:130px">Satuan <span class="text-danger">*</span></th>
                            <th style="min-width:180px">Ruang Dental</th>
                            <th style="min-width:100px">Stok Awal <span class="text-danger">*</span></th>
                            <th style="min-width:100px">Stok Min <span class="text-danger">*</span></th>
                            <th style="min-width:130px">Harga Beli <span class="text-danger">*</span></th>
                            <th style="min-width:130px">Harga Jual <span class="text-danger">*</span></th>
                            <th width="50" class="text-center"></th>
                        </tr>
                    </thead>
                    <tbody id="brItemsBody"></tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center py-2">
            <button type="button" class="btn btn-sm btn-outline-success" onclick="brAddRow()">
                <i class="fas fa-plus me-1"></i>Tambah Baris
            </button>
            <div class="d-flex gap-2">
                <a href="{{ route('barang.index') }}" class="btn btn-sm btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="fas fa-save me-1"></i>Simpan Semua Barang
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
const brKategori = @json($kategori->map(fn($k) => ['id' => $k->id, 'nama' => $k->nama]));
const brSatuan   = @json($satuan->map(fn($s) => ['id' => $s->id, 'nama' => $s->nama, 'singkatan' => $s->singkatan]));
const brCabang   = @json($cabang->map(fn($c) => ['id' => $c->id, 'nama' => $c->nama]));
const brRuang    = @json($ruangDental->map(fn($r) => ['id' => $r->id, 'nama' => $r->nama, 'cabang_id' => $r->cabang_id]));

let brRowCount = 0;

function brBuildKatOpts() {
    return '<option value="">-- Pilih --</option>' +
        brKategori.map(k => `<option value="${k.id}">${k.nama}</option>`).join('');
}
function brBuildSatOpts() {
    return '<option value="">-- Pilih --</option>' +
        brSatuan.map(s => `<option value="${s.id}">${s.nama} (${s.singkatan})</option>`).join('');
}
function brBuildRuangOpts() {
    let html = '<option value="">-- Opsional --</option>';
    brCabang.forEach(c => {
        const rooms = brRuang.filter(r => r.cabang_id == c.id);
        if (!rooms.length) return;
        html += `<optgroup label="${c.nama}">`;
        rooms.forEach(r => { html += `<option value="${r.id}">${r.nama}</option>`; });
        html += '</optgroup>';
    });
    return html;
}

function brAddRow() {
    brRowCount++;
    const n = brRowCount;
    const tr = document.createElement('tr');
    tr.id = `br-row-${n}`;
    tr.style.fontSize = '0.82rem';
    tr.innerHTML = `
        <td class="text-center text-muted align-middle fw-bold br-no">${n}</td>
        <td><input type="text" name="nama[]" class="form-control form-control-sm" placeholder="Nama barang" required></td>
        <td><select name="kategori_id[]" class="form-select form-select-sm" required>${brBuildKatOpts()}</select></td>
        <td><select name="satuan_id[]" class="form-select form-select-sm" required>${brBuildSatOpts()}</select></td>
        <td><select name="ruang_dental_id[]" class="form-select form-select-sm">${brBuildRuangOpts()}</select></td>
        <td><input type="number" name="stok[]" class="form-control form-control-sm" step="0.01" min="0" value="0" required></td>
        <td><input type="number" name="stok_minimum[]" class="form-control form-control-sm" step="0.01" min="0" value="0" required></td>
        <td><input type="number" name="harga_beli[]" class="form-control form-control-sm" step="1" min="0" value="0" required></td>
        <td><input type="number" name="harga_jual[]" class="form-control form-control-sm" step="1" min="0" value="0" required></td>
        <td class="text-center align-middle">
            <button type="button" class="btn btn-xs btn-outline-danger" onclick="brRemoveRow(${n})" title="Hapus baris">
                <i class="fas fa-times"></i>
            </button>
        </td>
    `;
    document.getElementById('brItemsBody').appendChild(tr);
    tr.querySelector('input[name="nama[]"]').focus();
}

function brRemoveRow(n) {
    document.getElementById(`br-row-${n}`)?.remove();
    document.querySelectorAll('#brItemsBody tr .br-no').forEach((el, i) => {
        el.textContent = i + 1;
    });
}

document.getElementById('formTambahBarang').addEventListener('submit', function(e) {
    const rows = document.querySelectorAll('#brItemsBody tr');
    if (!rows.length) {
        e.preventDefault();
        alert('Tambahkan minimal 1 baris barang terlebih dahulu.');
    }
});

// Start with one empty row
brAddRow();
</script>
@endpush
