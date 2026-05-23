<?php
namespace App\Exports;
use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanStokExport implements FromCollection, WithHeadings, WithMapping, WithStyles {
    public function __construct(private array $filters = []) {}

    public function collection() {
        return Barang::with(['kategori', 'satuan'])->orderBy('nama')->get();
    }

    public function headings(): array {
        return ['No', 'Kode', 'Nama Barang', 'Kategori', 'Satuan', 'Stok', 'Stok Min', 'Harga Beli', 'Nilai Stok', 'Status'];
    }

    public function map($row): array {
        static $no = 0;
        $no++;
        return [
            $no,
            $row->kode,
            $row->nama,
            $row->kategori?->nama,
            $row->satuan?->singkatan,
            $row->stok,
            $row->stok_minimum,
            $row->harga_beli,
            $row->stok * $row->harga_beli,
            $row->stok <= 0 ? 'Habis' : ($row->isStokMenipis() ? 'Menipis' : 'Normal'),
        ];
    }

    public function styles(Worksheet $sheet) {
        return [1 => ['font' => ['bold' => true, 'size' => 12]]];
    }
}
