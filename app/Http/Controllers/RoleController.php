<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin')->only(['store', 'update', 'destroy']);
    }

    public function index()
    {
        $roles = Role::with('permissions')->paginate(10);
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::orderBy('name')->get();
        return view('roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name|min:3',
            'permissions' => 'array',
        ], [
            'name.min' => 'Nama peran minimal 3 karakter',
        ]);

        $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);
        
        if ($request->filled('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('roles.index')
            ->with('success', 'Peran "'.$role->name.'" berhasil ditambahkan.');
    }

    public function edit(Role $role)
    {
        $permissions = Permission::orderBy('name')->get();
        $rolePermissions = $role->permissions->pluck('name')->toArray();
        
        return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,'.$role->id.'|min:3',
            'permissions' => 'array',
        ], [
            'name.min' => 'Nama peran minimal 3 karakter',
        ]);

        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions ?? []);

        return redirect()->route('roles.index')
            ->with('success', 'Peran "'.$role->name.'" berhasil diperbarui.');
    }

    public function destroy(Role $role)
    {
        // Prevent deleting critical roles
        if (in_array($role->name, ['admin', 'superadmin'])) {
            return back()->with('error', 'Peran "'.$role->name.'" tidak dapat dihapus.');
        }

        $roleName = $role->name;
        $role->delete();
        
        return back()->with('success', 'Peran "'.$roleName.'" berhasil dihapus.');
    }

    /**
     * ✅ Helper: Setup default permissions untuk petugas
     * Bisa dipanggil via route khusus atau artisan command
     */
    public function setupPetugasPermissions()
    {
        // Only super admin can run this
        if (!auth()->user()->hasRole('superadmin')) {
            abort(403);
        }

        $petugas = Role::firstOrCreate(['name' => 'petugas', 'guard_name' => 'web']);
        
        $permissions = Permission::whereIn('name', [
            'view lansia',
            'create lansia',
            'edit lansia', 
            'verify lansia',  // ✅ Kunci: petugas bisa verifikasi
        ])->pluck('name')->toArray();

        $petugas->syncPermissions($permissions);

        return back()->with('success', 'Permission petugas berhasil disetup!');
    }
}