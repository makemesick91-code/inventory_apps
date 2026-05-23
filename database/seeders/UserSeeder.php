<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = Role::where('slug', 'super-admin')->first();
        $adminGudang = Role::where('slug', 'admin-gudang')->first();
        $staffKlinik = Role::where('slug', 'staff-klinik')->first();

        User::updateOrCreate(
            ['email' => 'superadmin@klinikdaengtisia.com'],
            [
                'name' => 'Super Administrator',
                'role_id' => $superAdmin->id,
                'password' => Hash::make('password'),
                'telepon' => '081234567890',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'admingudang@klinikdaengtisia.com'],
            [
                'name' => 'Admin Gudang',
                'role_id' => $adminGudang->id,
                'password' => Hash::make('password'),
                'telepon' => '081234567891',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@klinikdaengtisia.com'],
            [
                'name' => 'Staff Klinik',
                'role_id' => $staffKlinik->id,
                'password' => Hash::make('password'),
                'telepon' => '081234567892',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
