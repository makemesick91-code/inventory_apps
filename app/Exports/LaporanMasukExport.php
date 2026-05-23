<?php
namespace App\Exports;
use App\Models\StokMasuk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanMasukExport implements FromCollection, WithHeadings, WithMapping, WithStyles {
    public function __construct(private array $filters = []) {}

    public function collection() {
        $query = StokMasuk::with(['barang', 'supplier', 'user']);
        if (!empty($this->filters['tanggal_dari'])) $query->whereDate('tanggal', '>=', $this->filters['tanggal_dari']);
        if (!empty($this->filters['tanggal_sampai'])) $query->whereDate('tanggal', '<=', $this->filters['tanggal_sampai']);
        return $query->latest('tanggal')->get();
    }

    public function headings(): array {
        return ['No', 'No. Transaksi', 'Tanggal', 'Barang', 'Supplier', 'Jumlah', 'Harga Satuan', 'Total', 'Petugas'];
    }

    public function map($row): array {
        static $no = 0;
        $no++;
        return [$no, $row->nomor_transaksi, $row->tanggal->format('d/m/Y'), $row->barang?->nama, $row->supplier?->nama ?? '-', $row->jumlah, $row->harga_satuan, $row->total_harga, $row->user?->name];
    }

    public function styles(Worksheet $sheet) {
        return [1 => ['font' => ['bold' => true]]];
    }
}
