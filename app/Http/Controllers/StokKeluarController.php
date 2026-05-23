<?php
namespace App\Http\Controllers;
use App\Models\StokKeluar;
use App\Models\Barang;
use App\Models\MutasiStok;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class StokKeluarController extends Controller {
    public function index(Request $request): View {
        $query = StokKeluar::with(['barang', 'user']);
        if ($request->search) {
            $query->whereHas('barang', fn($q) => $q->where('nama', 'like', '%'.$request->search.'%'))
                  ->orWhere('nomor_transaksi', 'like', '%'.$request->search.'%');
        }
        if ($request->dari) $query->whereDate('tanggal', '>=', $request->dari);
        if ($request->sampai) $query->whereDate('tanggal', '<=', $request->sampai);
        if ($request->barang_id) $query->where('barang_id', $request->barang_id);

        $queryTotal = clone $query;
        $allData = $queryTotal->get();
        $totalJumlah = $allData->sum('jumlah');
        // Nilai keluar = jumlah * harga_beli barang
        $totalNilai = $allData->sum(fn($item) => $item->jumlah * ($item->barang?->harga_beli ?? 0));

        $stokKeluar = $query->latest()->paginate(15)->withQueryString();
        // Hanya tampilkan barang yang masih ada stok pada dropdown form
        $barang = Barang::where('is_active', true)->where('stok', '>', 0)->orderBy('nama')->get();
        // Semua barang untuk filter tabel
        $barangFilter = Barang::where('is_active', true)->orderBy('nama')->get(['id', 'nama']);
        return view('stok-keluar.index', compact('stokKeluar', 'barang', 'barangFilter', 'totalJumlah', 'totalNilai'));
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'jumlah' => 'required|numeric|min:0.01',
            'tanggal' => 'required|date',
            'tujuan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $barang = Barang::find($validated['barang_id']);
        if ($barang->stok < $validated['jumlah']) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $barang->stok . ' ' . $barang->satuan?->singkatan);
        }

        DB::transaction(function() use ($validated, $barang) {
            $stokLama = $barang->stok;
            $stokBaru = $stokLama - $validated['jumlah'];

            $validated['nomor_transaksi'] = StokKeluar::generateNomor();
            $validated['user_id'] = auth()->id();

            $keluar = StokKeluar::create($validated);
            $barang->update(['stok' => $stokBaru]);

            MutasiStok::create([
                'barang_id' => $barang->id,
                'user_id' => auth()->id(),
                'tipe' => 'keluar',
                'jumlah' => $validated['jumlah'],
                'stok_sebelum' => $stokLama,
                'stok_sesudah' => $stokBaru,
                'referensi' => $keluar->nomor_transaksi,
                'keterangan' => 'Stok keluar: ' . ($validated['keterangan'] ?? ''),
            ]);

            ActivityLog::catat('Stok Keluar', $barang, ['stok' => $stokLama], ['stok' => $stokBaru]);
        });

        return redirect()->back()->with('success', 'Stok keluar berhasil dicatat.');
    }
}
