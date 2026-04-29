<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call(RolePermissionSeeder::class);

        // 🔹 BUAT USER DENGAN PASSWORD YANG SUDAH DI-HASH ⚠️
        User::firstOrCreate(
            ['email' => 'admin@gislansia.com'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('password123'), // ✅ WAJIB pakai Hash::make()
            ]
        )->assignRole('admin');

        User::firstOrCreate(
            ['email' => 'petugas@gislansia.com'],
            [
                'name'     => 'Petugas Kecamatan',
                'password' => Hash::make('password123'),
            ]
        )->assignRole('petugas');

        // 🔹 BUAT USER DENGAN PASSWORD YANG SUDAH DI-HASH ⚠️
        User::firstOrCreate(
            ['email' => 'admin@gislansia.com'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('password123'), // ✅ WAJIB pakai Hash::make()
            ]
        )->assignRole('admin');

        User::firstOrCreate(
            ['email' => 'petugas@gislansia.com'],
            [
                'name'     => 'Petugas Kecamatan',
                'password' => Hash::make('password123'),
            ]
        )->assignRole('petugas');

        $this->command->info('✅ Database berhasil di-reset & user dibuat!');
        $this->command->info('👤 Admin  : admin@gislansia.com  | password: password123');
        $this->command->info('👤 Petugas: petugas@gislansia.com | password: password123');
    }
}