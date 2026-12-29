<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Owner\KategoriController as OwnerKategoriController;
use App\Http\Controllers\Owner\MenuController as OwnerMenuController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\PengeluaranController as OwnerPengeluaranController;
use App\Http\Controllers\Owner\LaporanController as OwnerLaporanController;
use App\Http\Controllers\Kasir\PosController as KasirPosController;

Route::get('/', function () {
    if (Auth::check()) {
        return match (Auth::user()->role) {
            'super_admin', 'admin' => redirect()->route('admin.users.index'),
            'owner' => redirect()->route('owner.dashboard'),
            'kasir' => redirect()->route('kasir.pos'),
        };
    }
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rute Admin & Super Admin (hanya kelola pengguna)
Route::middleware(['auth', 'role:admin,super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('users.update');
    Route::patch('/users/{id}/toggle', [AdminUserController::class, 'toggleStatus'])->name('users.toggle');
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});

// Rute Owner
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');

    Route::get('/kategori', [OwnerKategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [OwnerKategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{id}', [OwnerKategoriController::class, 'update'])->name('kategori.update');

    Route::get('/menu', [OwnerMenuController::class, 'index'])->name('menu.index');
    Route::post('/menu', [OwnerMenuController::class, 'store'])->name('menu.store');
    Route::put('/menu/{id}', [OwnerMenuController::class, 'update'])->name('menu.update');
    Route::patch('/menu/{id}/toggle', [OwnerMenuController::class, 'toggleStatus'])->name('menu.toggle');

    Route::get('/pengeluaran', [OwnerPengeluaranController::class, 'index'])->name('pengeluaran.index');
    Route::post('/pengeluaran', [OwnerPengeluaranController::class, 'store'])->name('pengeluaran.store');
    Route::put('/pengeluaran/{id}', [OwnerPengeluaranController::class, 'update'])->name('pengeluaran.update');

    Route::get('/laporan', [OwnerLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [OwnerLaporanController::class, 'exportPdf'])->name('laporan.pdf');
});

// Rute Kasir
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/pos', [KasirPosController::class, 'index'])->name('pos');
    Route::post('/pos', [KasirPosController::class, 'store'])->name('pos.store');
    Route::get('/struk/{id}', [KasirPosController::class, 'struk'])->name('struk');
    Route::get('/riwayat', [KasirPosController::class, 'riwayat'])->name('riwayat');
});
