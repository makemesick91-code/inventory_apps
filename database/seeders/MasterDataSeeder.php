<?php

namespace Database\Seeders;

use App\Models\KategoriBarang;
use App\Models\Satuan;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Kategori Barang
        $kategori = [
            ['nama' => 'Alat Bedah Gigi', 'kode' => 'ABG', 'deskripsi' => 'Alat-alat untuk prosedur bedah gigi'],
            ['nama' => 'Bahan Tambal', 'kode' => 'BT', 'deskripsi' => 'Bahan untuk penambalan gigi'],
            ['nama' => 'Anestesi', 'kode' => 'ANS', 'deskripsi' => 'Obat bius dan anestesi lokal'],
            ['nama' => 'Alat Kebersihan', 'kode' => 'AK', 'deskripsi' => 'Alat kebersihan dan sterilisasi'],
            ['nama' => 'Bahan Cetak Gigi', 'kode' => 'BCG', 'deskripsi' => 'Bahan untuk pencetakan gigi'],
            ['nama' => 'Obat-obatan', 'kode' => 'OBT', 'deskripsi' => 'Obat-obatan medis untuk klinik gigi'],
            ['nama' => 'Perlengkapan APD', 'kode' => 'APD', 'deskripsi' => 'Alat Pelindung Diri tenaga medis'],
            ['nama' => 'Alat Diagnostik', 'kode' => 'ADG', 'deskripsi' => 'Alat untuk diagnosa kondisi gigi'],
        ];

        foreach ($kategori as $k) {
            KategoriBarang::updateOrCreate(['kode' => $k['kode']], $k);
        }

        // Satuan
        $satuan = [
            ['nama' => 'Buah', 'singkatan' => 'bh', 'keterangan' => 'Satuan per buah/unit'],
            ['nama' => 'Box', 'singkatan' => 'box', 'keterangan' => 'Satuan per kotak'],
            ['nama' => 'Pack', 'singkatan' => 'pck', 'keterangan' => 'Satuan per kemasan'],
            ['nama' => 'Botol', 'singkatan' => 'btl', 'keterangan' => 'Satuan per botol'],
            ['nama' => 'Liter', 'singkatan' => 'ltr', 'keterangan' => 'Satuan volume liter'],
            ['nama' => 'Mililiter', 'singkatan' => 'ml', 'keterangan' => 'Satuan volume mililiter'],
            ['nama' => 'Gram', 'singkatan' => 'gr', 'keterangan' => 'Satuan berat gram'],
            ['nama' => 'Kilogram', 'singkatan' => 'kg', 'keterangan' => 'Satuan berat kilogram'],
            ['nama' => 'Pasang', 'singkatan' => 'ps', 'keterangan' => 'Satuan per pasang'],
            ['nama' => 'Lembar', 'singkatan' => 'lbr', 'keterangan' => 'Satuan per lembar'],
            ['nama' => 'Tube', 'singkatan' => 'tb', 'keterangan' => 'Satuan per tube'],
            ['nama' => 'Ampul', 'singkatan' => 'amp', 'keterangan' => 'Satuan per ampul'],
        ];

        foreach ($satuan as $s) {
            Satuan::updateOrCreate(['nama' => $s['nama']], $s);
        }

        // Supplier
        $supplier = [
            [
                'kode' => 'SUP-0001',
                'nama' => 'PT Dental Medika Indonesia',
                'kontak_person' => 'Budi Santoso',
                'telepon' => '021-55512345',
                'email' => 'sales@dentalmedika.co.id',
                'alamat' => 'Jl. Raya Dental No. 123, Jakarta Selatan',
                'is_active' => true,
            ],
            [
                'kode' => 'SUP-0002',
                'nama' => 'CV Sumber Medis Sejahtera',
                'kontak_person' => 'Siti Rahayu',
                'telepon' => '021-77789012',
                'email' => 'info@sumbermedis.com',
                'alamat' => 'Jl. Medis Raya No. 45, Bekasi',
                'is_active' => true,
            ],
            [
                'kode' => 'SUP-0003',
                'nama' => 'Apotik Kimia Farma',
                'kontak_person' => 'Ahmad Yusuf',
                'telepon' => '0411-123456',
                'email' => 'makassar@kimiafarma.co.id',
                'alamat' => 'Jl. Sam Ratulangi No. 7, Makassar',
                'is_active' => true,
            ],
        ];

        foreach ($supplier as $s) {
            Supplier::updateOrCreate(['kode' => $s['kode']], $s);
        }
    }
}
