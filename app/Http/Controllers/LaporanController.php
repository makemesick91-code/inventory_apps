<?php
namespace App\Http\Controllers;
use App\Models\Barang;
use App\Models\StokMasuk;
use App\Models\StokKeluar;
use App\Models\MutasiStok;
use App\Models\Cabang;
use App\Models\RuangDental;
use App\Models\KategoriBarang;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanStokExport;
use App\Exports\LaporanMasukExport;
use App\Exports\LaporanKeluarExport;

class LaporanController extends Controller {
    private function cabangRuang(): array {
        return [
            'cabang'      => Cabang::where('is_active', true)->orderBy('nama')->get(),
            'ruangDental' => RuangDental::with('cabang')->where('is_active', true)->orderBy('nama')->get(),
        ];
    }

    public function stok(Request $request): View {
        $query = Barang::with(['kategori', 'satuan', 'ruangDental.cabang']);
        if ($request->kategori_id) $query->where('kategori_id', $request->kategori_id);
        if ($request->status === 'menipis') $query->whereColumn('stok', '<=', 'stok_minimum');
        if ($request->status === 'habis') $query->where('stok', '<=', 0);
        if ($request->ruang_dental_id) {
            $query->where('ruang_dental_id', $request->ruang_dental_id);
        } elseif ($request->cabang_id) {
            $query->whereHas('ruangDental', fn($q) => $q->where('cabang_id', $request->cabang_id));
        }
        $barang = $query->orderBy('nama')->get();
        $totalNilai = $barang->sum(fn($b) => $b->stok * $b->harga_beli);
        $kategori = KategoriBarang::where('is_active', true)->get();
        return view('laporan.stok', array_merge(compact('barang', 'totalNilai', 'kategori'), $this->cabangRuang()));
    }

    public function masuk(Request $request): View {
        $query = StokMasuk::with(['barang.ruangDental.cabang', 'supplier', 'user']);
        if ($request->tanggal_dari) $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        if ($request->tanggal_sampai) $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        if ($request->ruang_dental_id) {
            $query->whereHas('barang', fn($q) => $q->where('ruang_dental_id', $request->ruang_dental_id));
        } elseif ($request->cabang_id) {
            $query->whereHas('barang.ruangDental', fn($q) => $q->where('cabang_id', $request->cabang_id));
        }
        $data = $query->latest('tanggal')->get();
        $totalNilai = $data->sum('total_harga');
        return view('laporan.masuk', array_merge(compact('data', 'totalNilai'), $this->cabangRuang()));
    }

    public function keluar(Request $request): View {
        $query = StokKeluar::with(['barang.ruangDental.cabang', 'user']);
        if ($request->tanggal_dari) $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        if ($request->tanggal_sampai) $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        if ($request->ruang_dental_id) {
            $query->whereHas('barang', fn($q) => $q->where('ruang_dental_id', $request->ruang_dental_id));
        } elseif ($request->cabang_id) {
            $query->whereHas('barang.ruangDental', fn($q) => $q->where('cabang_id', $request->cabang_id));
        }
        $data = $query->latest('tanggal')->get();
        return view('laporan.keluar', array_merge(compact('data'), $this->cabangRuang()));
    }

    public function exportStokPdf(Request $request) {
        $barang = Barang::with(['kategori', 'satuan'])->orderBy('nama')->get();
        $pdf = Pdf::loadView('laporan.pdf.stok', compact('barang'))->setPaper('a4', 'landscape');
        return $pdf->download('laporan-stok-' . now()->format('Ymd') . '.pdf');
    }

    public function exportMasukPdf(Request $request) {
        $query = StokMasuk::with(['barang', 'supplier', 'user']);
        if ($request->tanggal_dari) $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        if ($request->tanggal_sampai) $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        $data = $query->latest('tanggal')->get();
        $pdf = Pdf::loadView('laporan.pdf.masuk', compact('data'))->setPaper('a4', 'landscape');
        return $pdf->download('laporan-masuk-' . now()->format('Ymd') . '.pdf');
    }

    public function exportKeluarPdf(Request $request) {
        $query = StokKeluar::with(['barang', 'user']);
        if ($request->tanggal_dari) $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        if ($request->tanggal_sampai) $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        $data = $query->latest('tanggal')->get();
        $pdf = Pdf::loadView('laporan.pdf.keluar', compact('data'))->setPaper('a4', 'landscape');
        return $pdf->download('laporan-keluar-' . now()->format('Ymd') . '.pdf');
    }

    public function exportStokExcel(Request $request) {
        return Excel::download(new LaporanStokExport($request->all()), 'laporan-stok-'.now()->format('Ymd').'.xlsx');
    }

    public function exportMasukExcel(Request $request) {
        return Excel::download(new LaporanMasukExport($request->all()), 'laporan-masuk-'.now()->format('Ymd').'.xlsx');
    }

    public function exportKeluarExcel(Request $request) {
        return Excel::download(new LaporanKeluarExport($request->all()), 'laporan-keluar-'.now()->format('Ymd').'.xlsx');
    }
}
