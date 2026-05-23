<?php
namespace App\Http\Controllers;
use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\Satuan;
use App\Models\Supplier;
use App\Models\Cabang;
use App\Models\RuangDental;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller {
    public function index(Request $request): View {
        $query = Barang::with(['kategori', 'satuan', 'ruangDental.cabang']);

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%'.$request->search.'%')
                  ->orWhere('kode', 'like', '%'.$request->search.'%')
                  ->orWhere('barcode', 'like', '%'.$request->search.'%');
            });
        }
        if ($request->kategori_id) $query->where('kategori_id', $request->kategori_id);
        if ($request->ruang_dental_id) $query->where('ruang_dental_id', $request->ruang_dental_id);
        if ($request->cabang_id) $query->whereHas('ruangDental', fn($q) => $q->where('cabang_id', $request->cabang_id));
        if ($request->status === 'menipis') $query->whereColumn('stok', '<=', 'stok_minimum')->where('stok_minimum', '>', 0);
        if ($request->status === 'habis') $query->where('stok', '<=', 0);
        if ($request->status === 'aktif') $query->where('is_active', true);

        $barang = $query->orderBy('nama')->paginate(15)->withQueryString();
        $kategori = KategoriBarang::where('is_active', true)->get();
        $cabang = Cabang::where('is_active', true)->orderBy('nama')->get();
        $ruangDental = RuangDental::with('cabang')->where('is_active', true)->orderBy('nama')->get();

        return view('barang.index', compact('barang', 'kategori', 'cabang', 'ruangDental'));
    }

    public function create(): View {
        $kategori = KategoriBarang::where('is_active', true)->get();
        $satuan = Satuan::all();
        $supplier = Supplier::where('is_active', true)->get();
        $cabang = Cabang::where('is_active', true)->orderBy('nama')->get();
        $ruangDental = RuangDental::with('cabang')->where('is_active', true)->orderBy('nama')->get();
        return view('barang.create', compact('kategori', 'satuan', 'supplier', 'cabang', 'ruangDental'));
    }

    public function store(Request $request): RedirectResponse {
        $request->validate([
            'nama'                => 'required|array|min:1',
            'nama.*'              => 'required|string|max:255',
            'kategori_id.*'       => 'required|exists:kategori_barang,id',
            'satuan_id.*'         => 'required|exists:satuan,id',
            'supplier_id.*'       => 'nullable|exists:supplier,id',
            'ruang_dental_id.*'   => 'nullable|exists:ruang_dental,id',
            'stok.*'              => 'required|numeric|min:0',
            'stok_minimum.*'      => 'required|numeric|min:0',
            'harga_beli.*'        => 'required|numeric|min:0',
            'harga_jual.*'        => 'required|numeric|min:0',
        ]);

        $count = count($request->nama);
        for ($i = 0; $i < $count; $i++) {
            $kode = Barang::generateKode();
            $barang = Barang::create([
                'kode'            => $kode,
                'barcode'         => $kode,
                'nama'            => $request->nama[$i],
                'kategori_id'     => $request->kategori_id[$i],
                'satuan_id'       => $request->satuan_id[$i],
                'supplier_id'     => $request->supplier_id[$i] ?? null,
                'ruang_dental_id' => $request->ruang_dental_id[$i] ?? null,
                'stok'            => $request->stok[$i],
                'stok_minimum'    => $request->stok_minimum[$i],
                'harga_beli'      => $request->harga_beli[$i],
                'harga_jual'      => $request->harga_jual[$i],
            ]);
            ActivityLog::catat('Tambah Barang', $barang, [], $barang->toArray());
        }

        return redirect()->route('barang.index')->with('success', $count . ' barang berhasil ditambahkan.');
    }

    public function show(Barang $barang): View {
        $barang->load(['kategori', 'satuan', 'supplier', 'ruangDental.cabang', 'stokMasuk.user', 'stokKeluar.user']);
        $mutasi = $barang->mutasiStok()->with('user')->latest()->limit(20)->get();
        return view('barang.show', compact('barang', 'mutasi'));
    }

    public function edit(Barang $barang): View {
        $kategori = KategoriBarang::where('is_active', true)->get();
        $satuan = Satuan::all();
        $supplier = Supplier::where('is_active', true)->get();
        $cabang = Cabang::where('is_active', true)->with(['ruangDental' => fn($q) => $q->where('is_active', true)])->orderBy('nama')->get();
        return view('barang.edit', compact('barang', 'kategori', 'satuan', 'supplier', 'cabang'));
    }

    public function update(Request $request, Barang $barang): RedirectResponse {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_barang,id',
            'satuan_id' => 'required|exists:satuan,id',
            'supplier_id' => 'nullable|exists:supplier,id',
            'ruang_dental_id' => 'nullable|exists:ruang_dental,id',
            'deskripsi' => 'nullable|string',
            'stok_minimum' => 'required|numeric|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'lokasi_rak' => 'nullable|string|max:50',
            'tanggal_kadaluarsa' => 'nullable|date',
            'is_active' => 'boolean',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $dataLama = $barang->toArray();

        if ($request->hasFile('foto')) {
            if ($barang->foto) Storage::disk('public')->delete($barang->foto);
            $validated['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $barang->update($validated);
        ActivityLog::catat('Update Barang', $barang, $dataLama, $barang->toArray());

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse {
        ActivityLog::catat('Hapus Barang', $barang, $barang->toArray(), []);
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }

    public function search(Request $request): JsonResponse {
        $barang = Barang::with(['satuan:id,singkatan', 'ruangDental:id,nama,cabang_id', 'ruangDental.cabang:id,nama'])
            ->where('is_active', true)
            ->where(function($q) use ($request) {
                $q->where('nama', 'like', '%'.$request->q.'%')
                  ->orWhere('kode', 'like', '%'.$request->q.'%')
                  ->orWhere('barcode', 'like', '%'.$request->q.'%');
            });
        if ($request->ruang_dental_id) {
            $barang->where('ruang_dental_id', $request->ruang_dental_id);
        } elseif ($request->cabang_id) {
            $barang->whereHas('ruangDental', fn($q) => $q->where('cabang_id', $request->cabang_id));
        }
        return response()->json(
            $barang->limit(15)->get(['id', 'kode', 'nama', 'stok', 'stok_minimum', 'satuan_id', 'ruang_dental_id', 'harga_beli', 'harga_jual'])
        );
    }

    public function adjustment(Request $request, Barang $barang): RedirectResponse {
        $request->validate([
            'stok_baru' => 'required|numeric|min:0',
            'keterangan' => 'required|string',
        ]);

        $stokLama = $barang->stok;
        $selisih = $request->stok_baru - $stokLama;

        $barang->update(['stok' => $request->stok_baru]);

        \App\Models\MutasiStok::create([
            'barang_id' => $barang->id,
            'user_id' => auth()->id(),
            'tipe' => 'adjustment',
            'jumlah' => abs($selisih),
            'stok_sebelum' => $stokLama,
            'stok_sesudah' => $request->stok_baru,
            'keterangan' => $request->keterangan,
        ]);

        ActivityLog::catat('Adjustment Stok', $barang, ['stok' => $stokLama], ['stok' => $request->stok_baru]);
        return redirect()->back()->with('success', 'Stok berhasil disesuaikan.');
    }
}
