# Inventori Klinik Gigi Daengtisia

Aplikasi manajemen inventori berbasis web untuk Klinik Gigi Daengtisia. Dibangun dengan Laravel 11, MySQL, Bootstrap 5.

## Fitur Utama

- **Dashboard** — Statistik stok, grafik 6 bulan, notifikasi stok menipis
- **Manajemen Barang** — CRUD barang, upload foto, stok desimal (0.5, 1.25, dll)
- **Stok Masuk/Keluar** — Pencatatan dengan auto-generate nomor transaksi
- **Mutasi Stok** — Riwayat lengkap semua perubahan stok + adjustment manual
- **Master Data** — Kategori, Satuan, Supplier
- **Laporan** — Stok, Masuk, Keluar + Export PDF & Excel
- **Multi-User** — Super Admin, Admin Gudang, Staff Klinik
- **Activity Log** — Audit trail semua aksi user

## Teknologi

- PHP 8.2+ | Laravel 11
- MySQL 5.7+
- Bootstrap 5.3, Chart.js, SweetAlert2, DataTables
- DomPDF (PDF export), Maatwebsite Excel

---

## Instalasi

### Prasyarat
- PHP >= 8.2 dengan ekstensi: gd, zip, mbstring, pdo_mysql, fileinfo
- Composer
- MySQL / MariaDB
- Web Server (Apache/Nginx) atau `php artisan serve`

### Langkah Instalasi

```bash
# 1. Masuk ke folder project
cd klinik-inventori

# 2. Install dependencies
composer install

# 3. Copy file environment
copy .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Edit .env — sesuaikan konfigurasi database:
#    DB_DATABASE=klinik_inventori
#    DB_USERNAME=root
#    DB_PASSWORD=

# 6. Buat database di MySQL
# CREATE DATABASE klinik_inventori CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 7. Jalankan migrasi dan seeder
php artisan migrate --seed

# 8. Buat symlink storage
php artisan storage:link

# 9. Jalankan server development
php artisan serve
```

Buka browser: `http://localhost:8000`

### Akun Default

| Role | Email | Password |
|------|-------|----------|
| Super Admin | superadmin@klinikdaengtisia.com | password |
| Admin Gudang | admingudang@klinikdaengtisia.com | password |
| Staff Klinik | staff@klinikdaengtisia.com | password |

> Ganti password default setelah login pertama!

---

## Hak Akses per Role

| Fitur | Super Admin | Admin Gudang | Staff Klinik |
|-------|:-----------:|:------------:|:------------:|
| Dashboard | ✅ | ✅ | ✅ |
| Lihat Barang | ✅ | ✅ | ✅ |
| CRUD Barang | ✅ | ✅ | ❌ |
| Stok Masuk | ✅ | ✅ | ❌ |
| Stok Keluar | ✅ | ✅ | ✅ |
| Master Data | ✅ | ✅ | ❌ |
| Laporan | ✅ | ✅ | ✅ |
| Manajemen User | ✅ | ❌ | ❌ |
| Activity Log | ✅ | ❌ | ❌ |

---

## Schema Database

```
roles              id, name, slug, description
users              id, role_id, name, email, password, telepon, foto, is_active
kategori_barang    id, nama, kode, deskripsi, is_active
satuan             id, nama, singkatan, keterangan
supplier           id, kode, nama, kontak_person, telepon, email, alamat
barang             id, kode, barcode, nama, kategori_id, satuan_id, supplier_id,
                   stok DECIMAL(10,2), stok_minimum DECIMAL(10,2), harga_beli, harga_jual
stok_masuk         id, nomor_transaksi, barang_id, supplier_id, user_id,
                   jumlah DECIMAL(10,2), harga_satuan, total_harga, tanggal
stok_keluar        id, nomor_transaksi, barang_id, user_id,
                   jumlah DECIMAL(10,2), tanggal, tujuan
mutasi_stok        id, barang_id, user_id, tipe, jumlah, stok_sebelum, stok_sesudah
activity_logs      id, user_id, aksi, model, model_id, data_lama, data_baru, ip_address
```

## Kuantitas Desimal

Semua field jumlah menggunakan `DECIMAL(10,2)` — mendukung: 0.5, 0.25, 1.25, 2.75, dll.

## Troubleshooting

```bash
composer dump-autoload        # Class not found
php artisan storage:link      # Storage not linked
php artisan config:clear      # Config cache issue
php artisan cache:clear       # Clear application cache
```

&copy; 2024 Klinik Gigi Daengtisia
