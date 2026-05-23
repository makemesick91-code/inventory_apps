<?php
namespace App\Http\Controllers;
use App\Models\StokMasuk;
use App\Models\Barang;
use App\Models\Supplier;
use App\Models\Cabang;
use App\Models\RuangDental;
use App\Models\MutasiStok;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class StokMasukController extends Controller {
    public function index(Request $request): View {
        $query = StokMasuk::with(['barang.ruangDental.cabang', 'supplier', 'user']);
        if ($request->search) {
            $query->whereHas('barang', fn($q) => $q->where('nama', 'like', '%'.$request->search.'%'))
                  ->orWhere('nomor_transaksi', 'like', '%'.$request->search.'%');
        }
        if ($request->dari) $query->whereDate('tanggal', '>=', $request->dari);
        if ($request->sampai) $query->whereDate('tanggal', '<=', $request->sampai);
        if ($request->supplier_id) $query->where('supplier_id', $request->supplier_id);
        if ($request->ruang_dental_id) {
            $query->whereHas('barang', fn($q) => $q->where('ruang_dental_id', $request->ruang_dental_id));
        } elseif ($request->cabang_id) {
            $query->whereHas('barang.ruangDental', fn($q) => $q->where('cabang_id', $request->cabang_id));
        }

        $queryTotal = clone $query;
        $allData = $queryTotal->get();
        $totalJumlah = $allData->sum('jumlah');
        $totalNilai = $allData->sum('total_harga');

        $stokMasuk = $query->latest()->paginate(15)->withQueryString();
        $barang = Barang::where('is_active', true)->orderBy('nama')->get();
        $supplier = Supplier::where('is_active', true)->get();
        $cabang = Cabang::where('is_active', true)->orderBy('nama')->get();
        $ruangDental = RuangDental::with('cabang')->where('is_active', true)->orderBy('nama')->get();
        return view('stok-masuk.index', compact('stokMasuk', 'barang', 'supplier', 'cabang', 'ruangDental', 'totalJumlah', 'totalNilai'));
    }

    public function store(Request $request): RedirectResponse {
        $request->validate([
            'tanggal'       => 'required|date',
            'supplier_id'   => 'nullable|exists:supplier,id',
            'no_faktur'     => 'nullable|string|max:100',
            'keterangan'    => 'nullable|string',
            'barang_id'     => 'required|array|min:1',
            'barang_id.*'   => 'required|exists:barang,id',
            'jumlah.*'      => 'required|numeric|min:0.01',
            'harga_satuan.*'=> 'required|numeric|min:0',
        ]);

        $count = count($request->barang_id);
        DB::transaction(function() use ($request) {
            foreach ($request->barang_id as $i => $barangId) {
                $barang = Barang::lockForUpdate()->find($barangId);
                $jumlah = $request->jumlah[$i];
                $hargaSatuan = $request->harga_satuan[$i];
                $stokLama = $barang->stok;
                $stokBaru = $stokLama + $jumlah;

                $masuk = StokMasuk::create([
                    'barang_id'        => $barangId,
                    'supplier_id'      => $request->supplier_id,
                    'jumlah'           => $jumlah,
                    'harga_satuan'     => $hargaSatuan,
                    'total_harga'      => $jumlah * $hargaSatuan,
                    'tanggal'          => $request->tanggal,
                    'no_faktur'        => $request->no_faktur,
                    'keterangan'       => $request->keterangan,
                    'nomor_transaksi'  => StokMasuk::generateNomor(),
                    'user_id'          => auth()->id(),
                ]);

                $barang->update(['stok' => $stokBaru]);

                MutasiStok::create([
                    'barang_id'    => $barang->id,
                    'user_id'      => auth()->id(),
                    'tipe'         => 'masuk',
                    'jumlah'       => $jumlah,
                    'stok_sebelum' => $stokLama,
                    'stok_sesudah' => $stokBaru,
                    'referensi'    => $masuk->nomor_transaksi,
                    'keterangan'   => 'Stok masuk: ' . ($request->keterangan ?? ''),
                ]);

                ActivityLog::catat('Stok Masuk', $barang, ['stok' => $stokLama], ['stok' => $stokBaru]);
            }
        });

        return redirect()->back()->with('success', $count . ' item stok masuk berhasil dicatat.');
    }

    public function destroy(StokMasuk $stokMasuk): RedirectResponse {
        DB::transaction(function() use ($stokMasuk) {
            $barang = $stokMasuk->barang;
            $stokLama = $barang->stok;
            $stokBaru = max(0, $stokLama - $stokMasuk->jumlah);
            $barang->update(['stok' => $stokBaru]);

            MutasiStok::create([
                'barang_id' => $barang->id,
                'user_id' => auth()->id(),
                'tipe' => 'adjustment',
                'jumlah' => $stokMasuk->jumlah,
                'stok_sebelum' => $stokLama,
                'stok_sesudah' => $stokBaru,
                'keterangan' => 'Pembatalan stok masuk: ' . $stokMasuk->nomor_transaksi,
            ]);

            ActivityLog::catat('Batal Stok Masuk', $barang, ['stok' => $stokLama], ['stok' => $stokBaru]);
            $stokMasuk->delete();
        });

        return redirect()->back()->with('success', 'Stok masuk berhasil dibatalkan.');
    }
}
