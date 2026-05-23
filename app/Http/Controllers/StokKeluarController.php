<?php
namespace App\Http\Controllers;
use App\Models\StokKeluar;
use App\Models\Barang;
use App\Models\Cabang;
use App\Models\RuangDental;
use App\Models\MutasiStok;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class StokKeluarController extends Controller {
    public function index(Request $request): View {
        $query = StokKeluar::with(['barang.ruangDental.cabang', 'user']);
        if ($request->search) {
            $query->whereHas('barang', fn($q) => $q->where('nama', 'like', '%'.$request->search.'%'))
                  ->orWhere('nomor_transaksi', 'like', '%'.$request->search.'%');
        }
        if ($request->dari) $query->whereDate('tanggal', '>=', $request->dari);
        if ($request->sampai) $query->whereDate('tanggal', '<=', $request->sampai);
        if ($request->barang_id) $query->where('barang_id', $request->barang_id);
        if ($request->ruang_dental_id) {
            $query->whereHas('barang', fn($q) => $q->where('ruang_dental_id', $request->ruang_dental_id));
        } elseif ($request->cabang_id) {
            $query->whereHas('barang.ruangDental', fn($q) => $q->where('cabang_id', $request->cabang_id));
        }

        $queryTotal = clone $query;
        $allData = $queryTotal->get();
        $totalJumlah = $allData->sum('jumlah');
        $totalNilai = $allData->sum(fn($item) => $item->jumlah * ($item->barang?->harga_beli ?? 0));

        $stokKeluar = $query->latest()->paginate(15)->withQueryString();
        $barang = Barang::where('is_active', true)->where('stok', '>', 0)->orderBy('nama')->get();
        $barangFilter = Barang::where('is_active', true)->orderBy('nama')->get(['id', 'nama']);
        $cabang = Cabang::where('is_active', true)->orderBy('nama')->get();
        $ruangDental = RuangDental::with('cabang')->where('is_active', true)->orderBy('nama')->get();
        return view('stok-keluar.index', compact('stokKeluar', 'barang', 'barangFilter', 'cabang', 'ruangDental', 'totalJumlah', 'totalNilai'));
    }

    public function store(Request $request): RedirectResponse {
        $request->validate([
            'tanggal'     => 'required|date',
            'tujuan'      => 'nullable|string|max:255',
            'keterangan'  => 'nullable|string',
            'barang_id'   => 'required|array|min:1',
            'barang_id.*' => 'required|exists:barang,id',
            'jumlah.*'    => 'required|numeric|min:0.01',
        ]);

        foreach ($request->barang_id as $i => $barangId) {
            $barang = Barang::with('satuan')->find($barangId);
            if ($barang->stok < $request->jumlah[$i]) {
                return redirect()->back()->with('error',
                    'Stok ' . $barang->nama . ' tidak mencukupi. Tersedia: ' . $barang->stok . ' ' . $barang->satuan?->singkatan
                );
            }
        }

        $count = count($request->barang_id);
        DB::transaction(function() use ($request) {
            foreach ($request->barang_id as $i => $barangId) {
                $barang = Barang::lockForUpdate()->find($barangId);
                $jumlah = $request->jumlah[$i];
                $stokLama = $barang->stok;
                $stokBaru = $stokLama - $jumlah;

                $keluar = StokKeluar::create([
                    'barang_id'       => $barangId,
                    'jumlah'          => $jumlah,
                    'tanggal'         => $request->tanggal,
                    'tujuan'          => $request->tujuan,
                    'keterangan'      => $request->keterangan,
                    'nomor_transaksi' => StokKeluar::generateNomor(),
                    'user_id'         => auth()->id(),
                ]);

                $barang->update(['stok' => $stokBaru]);

                MutasiStok::create([
                    'barang_id'    => $barang->id,
                    'user_id'      => auth()->id(),
                    'tipe'         => 'keluar',
                    'jumlah'       => $jumlah,
                    'stok_sebelum' => $stokLama,
                    'stok_sesudah' => $stokBaru,
                    'referensi'    => $keluar->nomor_transaksi,
                    'keterangan'   => 'Stok keluar: ' . ($request->keterangan ?? ''),
                ]);

                ActivityLog::catat('Stok Keluar', $barang, ['stok' => $stokLama], ['stok' => $stokBaru]);
            }
        });

        return redirect()->back()->with('success', $count . ' item stok keluar berhasil dicatat.');
    }

    public function destroy(StokKeluar $stokKeluar): RedirectResponse {
        DB::transaction(function() use ($stokKeluar) {
            $barang = $stokKeluar->barang;
            $stokLama = $barang->stok;
            $stokBaru = $stokLama + $stokKeluar->jumlah;
            $barang->update(['stok' => $stokBaru]);

            MutasiStok::create([
                'barang_id' => $barang->id,
                'user_id' => auth()->id(),
                'tipe' => 'adjustment',
                'jumlah' => $stokKeluar->jumlah,
                'stok_sebelum' => $stokLama,
                'stok_sesudah' => $stokBaru,
                'keterangan' => 'Pembatalan stok keluar: ' . $stokKeluar->nomor_transaksi,
            ]);

            ActivityLog::catat('Batal Stok Keluar', $barang, ['stok' => $stokLama], ['stok' => $stokBaru]);
            $stokKeluar->delete();
        });

        return redirect()->back()->with('success', 'Stok keluar berhasil dibatalkan.');
    }
}
