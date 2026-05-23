<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\Satuan;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriMap = KategoriBarang::pluck('id', 'kode');
        $satuanMap = Satuan::pluck('id', 'nama');
        $supplier = Supplier::first();

        $barang = [
            // APD
            ['kode' => 'BRG-0001', 'nama' => 'Sarung Tangan Latex', 'kategori' => 'APD', 'satuan' => 'Box', 'stok' => 10.5, 'stok_minimum' => 3, 'harga_beli' => 85000, 'harga_jual' => 105000],
            ['kode' => 'BRG-0002', 'nama' => 'Masker Medis 3 Ply', 'kategori' => 'APD', 'satuan' => 'Box', 'stok' => 5.0, 'stok_minimum' => 2, 'harga_beli' => 65000, 'harga_jual' => 85000],
            ['kode' => 'BRG-0003', 'nama' => 'Face Shield', 'kategori' => 'APD', 'satuan' => 'Buah', 'stok' => 8, 'stok_minimum' => 3, 'harga_beli' => 35000, 'harga_jual' => 50000],
            // Alat Kebersihan
            ['kode' => 'BRG-0004', 'nama' => 'Alkohol 70%', 'kategori' => 'AK', 'satuan' => 'Liter', 'stok' => 2.75, 'stok_minimum' => 1, 'harga_beli' => 45000, 'harga_jual' => 65000],
            ['kode' => 'BRG-0005', 'nama' => 'Cairan Disinfektan', 'kategori' => 'AK', 'satuan' => 'Liter', 'stok' => 1.25, 'stok_minimum' => 2, 'harga_beli' => 78000, 'harga_jual' => 95000],
            ['kode' => 'BRG-0006', 'nama' => 'Kapas Steril', 'kategori' => 'AK', 'satuan' => 'Pack', 'stok' => 12, 'stok_minimum' => 5, 'harga_beli' => 25000, 'harga_jual' => 35000],
            // Bahan Tambal
            ['kode' => 'BRG-0007', 'nama' => 'Resin Komposit A2', 'kategori' => 'BT', 'satuan' => 'Pack', 'stok' => 3.5, 'stok_minimum' => 2, 'harga_beli' => 185000, 'harga_jual' => 250000],
            ['kode' => 'BRG-0008', 'nama' => 'Glass Ionomer Cement', 'kategori' => 'BT', 'satuan' => 'Pack', 'stok' => 2.0, 'stok_minimum' => 1, 'harga_beli' => 145000, 'harga_jual' => 195000],
            ['kode' => 'BRG-0009', 'nama' => 'Amalgam Kapsul', 'kategori' => 'BT', 'satuan' => 'Pack', 'stok' => 0.75, 'stok_minimum' => 1, 'harga_beli' => 320000, 'harga_jual' => 420000],
            // Anestesi
            ['kode' => 'BRG-0010', 'nama' => 'Lidocaine 2% Ampul', 'kategori' => 'ANS', 'satuan' => 'Ampul', 'stok' => 48, 'stok_minimum' => 20, 'harga_beli' => 8500, 'harga_jual' => 12000],
            ['kode' => 'BRG-0011', 'nama' => 'Spuit 3ml', 'kategori' => 'ANS', 'satuan' => 'Box', 'stok' => 4.0, 'stok_minimum' => 2, 'harga_beli' => 55000, 'harga_jual' => 75000],
            // Alat Bedah
            ['kode' => 'BRG-0012', 'nama' => 'Probe Gigi', 'kategori' => 'ABG', 'satuan' => 'Buah', 'stok' => 6, 'stok_minimum' => 3, 'harga_beli' => 125000, 'harga_jual' => 175000],
            ['kode' => 'BRG-0013', 'nama' => 'Mirror Gigi', 'kategori' => 'ABG', 'satuan' => 'Buah', 'stok' => 8, 'stok_minimum' => 4, 'harga_beli' => 85000, 'harga_jual' => 120000],
            ['kode' => 'BRG-0014', 'nama' => 'Bur Diamond Set', 'kategori' => 'ABG', 'satuan' => 'Pack', 'stok' => 2.5, 'stok_minimum' => 1, 'harga_beli' => 450000, 'harga_jual' => 600000],
            // Bahan Cetak
            ['kode' => 'BRG-0015', 'nama' => 'Alginate Impression', 'kategori' => 'BCG', 'satuan' => 'Pack', 'stok' => 5.0, 'stok_minimum' => 2, 'harga_beli' => 95000, 'harga_jual' => 130000],
            // Obat
            ['kode' => 'BRG-0016', 'nama' => 'Amoxicillin 500mg', 'kategori' => 'OBT', 'satuan' => 'Box', 'stok' => 0, 'stok_minimum' => 5, 'harga_beli' => 45000, 'harga_jual' => 65000],
            ['kode' => 'BRG-0017', 'nama' => 'Paracetamol 500mg', 'kategori' => 'OBT', 'satuan' => 'Box', 'stok' => 15, 'stok_minimum' => 8, 'harga_beli' => 18000, 'harga_jual' => 28000],
        ];

        foreach ($barang as $b) {
            Barang::updateOrCreate(['kode' => $b['kode']], [
                'kode' => $b['kode'],
                'barcode' => $b['kode'],
                'nama' => $b['nama'],
                'kategori_id' => $kategoriMap[$b['kategori']] ?? $kategoriMap->first(),
                'satuan_id' => $satuanMap[$b['satuan']] ?? $satuanMap->first(),
                'supplier_id' => $supplier?->id,
                'stok' => $b['stok'],
                'stok_minimum' => $b['stok_minimum'],
                'harga_beli' => $b['harga_beli'],
                'harga_jual' => $b['harga_jual'],
                'is_active' => true,
            ]);
        }
    }
}
