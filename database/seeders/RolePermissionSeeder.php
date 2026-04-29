<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create lansia permissions
        $lansiaPermissions = [
            'view lansia',
            'create lansia',
            'edit lansia',
            'delete lansia',
            'verify lansia',
        ];

        foreach ($lansiaPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Other permissions
        $permissions = [
            'manage roles',
            'view users',
            'create users',
            'edit users',
            'delete users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        $petugasRole = Role::firstOrCreate(['name' => 'petugas']);
$petugasPermissions = array_filter($lansiaPermissions, fn($p) => $p !== 'verify lansia');
$petugasRole->givePermissionTo($petugasPermissions);
    }
}

