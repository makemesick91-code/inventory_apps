<?php
namespace App\Http\Controllers;
use App\Models\Barang;
use App\Models\StokMasuk;
use App\Models\StokKeluar;
use App\Models\ActivityLog;
use App\Models\KategoriBarang;
use Illuminate\View\View;

class DashboardController extends Controller {
    public function index(): View {
        $stats = [
            'total_barang' => Barang::count(),
            'stok_menipis' => Barang::whereColumn('stok', '<=', 'stok_minimum')->where('stok_minimum', '>', 0)->count(),
            'stok_habis' => Barang::where('stok', '<=', 0)->count(),
            'masuk_hari_ini' => StokMasuk::whereDate('tanggal', today())->count(),
            'keluar_hari_ini' => StokKeluar::whereDate('tanggal', today())->count(),
            'total_nilai_stok' => Barang::selectRaw('SUM(stok * harga_beli) as total')->value('total') ?? 0,
        ];

        $stokMenipis = Barang::with(['kategori', 'satuan'])
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->where('stok_minimum', '>', 0)
            ->orderBy('stok')
            ->limit(10)
            ->get();

        $aktivitasTerakhir = ActivityLog::with('user')
            ->latest()
            ->limit(10)
            ->get();

        $kategoriStats = KategoriBarang::withCount('barang')
            ->having('barang_count', '>', 0)
            ->get();

        // Chart data: stok masuk/keluar 6 bulan terakhir
        $chartData = $this->getChartData();

        return view('dashboard.index', compact('stats', 'stokMenipis', 'aktivitasTerakhir', 'kategoriStats', 'chartData'));
    }

    private function getChartData(): array {
        $months = [];
        $masukData = [];
        $keluarData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->translatedFormat('M Y');
            $masukData[] = StokMasuk::whereYear('tanggal', $date->year)
                ->whereMonth('tanggal', $date->month)
                ->sum('jumlah');
            $keluarData[] = StokKeluar::whereYear('tanggal', $date->year)
                ->whereMonth('tanggal', $date->month)
                ->sum('jumlah');
        }

        return compact('months', 'masukData', 'keluarData');
    }
}
