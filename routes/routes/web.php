<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisSuratController;
use App\Http\Controllers\PermohonanSuratController;
use App\Http\Controllers\BerkasPersyaratanController;
use App\Http\Controllers\RiwayatStatusSuratController;

// Public routes
Route::get('/', function () {
    return view('dashboard');
})->name('home');

// Guest pages (public)
Route::get('/about', function () {
    return view('pages.halaman.about');
})->name('about');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/service', function () {
    return view('pages.service');
})->name('service');

Route::get('/feature', function () {
    return view('pages.feature');
})->name('feature');

Route::get('/team', function () {
    return view('pages.team');
})->name('team');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('auth.index');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
});

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Resource routes dengan middleware role spesifik
    Route::middleware(['role:superadmin'])->group(function () {
        Route::resource('user', UserController::class);
        Route::resource('jenis-surat', JenisSuratController::class)->except(['show']);
    });

    // Warga resource (untuk admin/petugas)
    Route::middleware(['role:superadmin,petugas'])->group(function () {
        Route::resource('warga', WargaController::class);
    });

    // Permohonan Surat Routes - SEMUA role bisa akses index
    Route::prefix('permohonan-surat')->name('permohonan-surat.')->group(function () {
        // Route index bisa diakses SEMUA yang login
        Route::get('/', [PermohonanSuratController::class, 'index'])->name('index');

        // Detail bisa diakses semua yang login
        Route::get('/{id}', [PermohonanSuratController::class, 'show'])->name('show');

        // Riwayat Status untuk permohonan
        Route::get('/{id}/riwayat', [PermohonanSuratController::class, 'riwayat'])->name('riwayat');

        // Route khusus warga
        Route::middleware(['role:warga'])->group(function () {
            Route::get('/create', [PermohonanSuratController::class, 'create'])->name('create');
            Route::post('/', [PermohonanSuratController::class, 'store'])->name('store');
        });

        // Route khusus admin/petugas
        Route::middleware(['role:superadmin,petugas'])->group(function () {
            Route::get('/{id}/edit', [PermohonanSuratController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PermohonanSuratController::class, 'update'])->name('update');
            Route::patch('/{id}/status', [PermohonanSuratController::class, 'updateStatus'])->name('update-status');
        });

        // Route khusus superadmin
        Route::middleware(['role:superadmin'])->group(function () {
            Route::delete('/{id}', [PermohonanSuratController::class, 'destroy'])->name('destroy');
        });
    });

    // Route khusus untuk halaman "Permohonan Saya" (warga saja)
    Route::middleware(['role:warga'])->group(function () {
        Route::get('/permohonan-saya', [PermohonanSuratController::class, 'permohonanSaya'])
            ->name('permohonan-saya.index');
    });

    // Routes untuk Berkas Persyaratan - TAMBAHKAN ROUTE index-all
    Route::prefix('berkas-persyaratan')->name('berkas-persyaratan.')->group(function () {
        // Route untuk melihat semua berkas (hanya admin/petugas) - INI YANG DIPERLUKAN
        Route::middleware(['role:superadmin,petugas'])->group(function () {
            Route::get('/', [BerkasPersyaratanController::class, 'indexAll'])->name('index-all');
        });

        // Index dan create bisa diakses semua yang login (khusus untuk permohonan mereka)
        Route::get('/{permohonanId}', [BerkasPersyaratanController::class, 'index'])->name('index');
        Route::get('/{permohonanId}/create', [BerkasPersyaratanController::class, 'create'])->name('create');
        Route::post('/{permohonanId}', [BerkasPersyaratanController::class, 'store'])->name('store');

        // Edit, update, validasi, dan destroy hanya untuk admin/petugas
        Route::middleware(['role:superadmin,petugas'])->group(function () {
            Route::get('/{id}/edit', [BerkasPersyaratanController::class, 'edit'])->name('edit');
            Route::put('/{id}', [BerkasPersyaratanController::class, 'update'])->name('update');
            Route::patch('/{id}/validasi', [BerkasPersyaratanController::class, 'updateValidasi'])->name('update-validasi');
            Route::delete('/{id}', [BerkasPersyaratanController::class, 'destroy'])->name('destroy');
            Route::get('/{id}', [BerkasPersyaratanController::class, 'show'])->name('show');
        });
    });

    // Routes untuk Riwayat Status Surat
    Route::prefix('riwayat-status')->name('riwayat-status.')->group(function () {
        // Halaman utama riwayat status - bisa diakses semua yang login
        Route::get('/', [RiwayatStatusSuratController::class, 'listAll'])->name('index');

        // Index bisa diakses semua yang login
        Route::get('/{permohonanId}', [RiwayatStatusSuratController::class, 'index'])->name('detail');

        // Create, edit, update hanya untuk admin/petugas
        Route::middleware(['role:superadmin,petugas'])->group(function () {
            Route::get('/{permohonanId}/create', [RiwayatStatusSuratController::class, 'create'])->name('create');
            Route::post('/{permohonanId}', [RiwayatStatusSuratController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [RiwayatStatusSuratController::class, 'edit'])->name('edit');
            Route::put('/{id}', [RiwayatStatusSuratController::class, 'update'])->name('update');
            Route::get('/{id}', [RiwayatStatusSuratController::class, 'show'])->name('show');
        });

        // Hapus hanya untuk superadmin
        Route::middleware(['role:superadmin'])->group(function () {
            Route::delete('/{id}', [RiwayatStatusSuratController::class, 'destroy'])->name('destroy');
        });
    });
});
