<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Super Admin', 'slug' => 'super-admin', 'description' => 'Akses penuh ke semua fitur sistem'],
            ['name' => 'Admin Gudang', 'slug' => 'admin-gudang', 'description' => 'Kelola inventori, stok masuk/keluar, dan laporan'],
            ['name' => 'Staff Klinik', 'slug' => 'staff-klinik', 'description' => 'Lihat stok dan catat penggunaan barang'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
