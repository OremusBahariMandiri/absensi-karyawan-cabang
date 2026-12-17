<?php

use App\Http\Controllers\Absensi\AbsensiController;
use App\Http\Controllers\Absensi\PekerjaanHarianController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataMaster\JamKerjaController;
use App\Http\Controllers\DataMaster\LokasiKerjaController;
use App\Http\Controllers\DataMaster\PerusahaanController;
use App\Http\Controllers\MasterKaryawan\KaryawanController;
use App\Http\Controllers\UserManagement\PermissionController;
use App\Http\Controllers\UserManagement\RoleController;
use App\Http\Controllers\UserManagement\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

// groupng route auth
Route::middleware('auth')->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::prefix('absensi')->name('absensi.')->group(function () {
        Route::get('/', [AbsensiController::class, 'index'])->name('index');
        Route::get('checkin', [AbsensiController::class, 'checkinForm'])->name('checkin.form');
        Route::post('checkin', [AbsensiController::class, 'checkin'])->name('checkin');
        Route::get('checkout', [AbsensiController::class, 'checkoutForm'])->name('checkout.form');
        Route::post('checkout', [AbsensiController::class, 'checkout'])->name('checkout');
    });

    Route::prefix('pekerjaan-harian')->name('pekerjaan-harian.')->group(function () {
        Route::get('/', [PekerjaanHarianController::class, 'index'])->name('index');
        Route::get('create', [PekerjaanHarianController::class, 'create'])->name('create');
        Route::post('/', [PekerjaanHarianController::class, 'store'])->name('store');
        Route::get('{pekerjaanHarian}/edit', [PekerjaanHarianController::class, 'edit'])->name('edit');
        Route::put('{pekerjaanHarian}', [PekerjaanHarianController::class, 'update'])->name('update');
        Route::delete('{pekerjaanHarian}', [PekerjaanHarianController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('user-management')->name('user-management.')->group(function () {
        Route::resource('users', UserController::class)->except('show');
        Route::resource('roles', RoleController::class)->except('show');
        Route::resource('permissions', PermissionController::class)->except('show');
    });

    Route::prefix('data-master')->name('data-master.')->group(function () {
        Route::resource('perusahaans', PerusahaanController::class)->except('show');
        Route::resource('lokasi-kerja', LokasiKerjaController::class)->except('show');
        Route::resource('jam-kerja', JamKerjaController::class)->except('show');
    });

    // Master Karyawan: salinan terbatas dari Master Pengguna.
    // Hanya index + edit + update (tanpa create/store/destroy).
    Route::prefix('master-karyawan')->name('master-karyawan.')->group(function () {
        Route::get('/', [KaryawanController::class, 'index'])->name('index');
        Route::get('{karyawan}/edit', [KaryawanController::class, 'edit'])->name('edit');
        Route::put('{karyawan}', [KaryawanController::class, 'update'])->name('update');
    });
});

require __DIR__ . '/auth.php';
