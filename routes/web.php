<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LansiaController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ── Auth ──────────────────────────────────────────
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ── Protected ─────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Lansia
    Route::get('lansias/export', [LansiaController::class, 'export'])
        ->name('lansias.export');
    Route::post('lansias/import', [LansiaController::class, 'import'])
        ->name('lansias.import');
    Route::resource('lansias', LansiaController::class);
    Route::post('lansias/{uuid}/verify', [LansiaController::class, 'verify'])
        ->name('lansias.verify');

    // Admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('roles', RoleController::class)->except(['show']);
    });
    // Setup default permissions (hanya untuk superadmin)
Route::post('/roles/setup-petugas', [RoleController::class, 'setupPetugasPermissions'])
    ->name('roles.setup-petugas')
    ->middleware('role:superadmin');

});
