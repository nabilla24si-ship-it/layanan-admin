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
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('auth.index');
})->name('home');

// Authentication routes
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register.submit');

// ==================== AUTHENTICATED ROUTES ====================
Route::middleware(['auth'])->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ============ SUPERADMIN ONLY ============
    // User Management
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/user', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/{user}', [UserController::class, 'show'])->name('user.show');
    Route::get('/user/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/user/{user}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/user/{user}', [UserController::class, 'destroy'])->name('user.destroy');

    // Jenis Surat
    Route::get('/jenis-surat', [JenisSuratController::class, 'index'])->name('jenis-surat.index');
    Route::get('/jenis-surat/create', [JenisSuratController::class, 'create'])->name('jenis-surat.create');
    Route::post('/jenis-surat', [JenisSuratController::class, 'store'])->name('jenis-surat.store');
    Route::get('/jenis-surat/{jenis_surat}/edit', [JenisSuratController::class, 'edit'])->name('jenis-surat.edit');
    Route::put('/jenis-surat/{jenis_surat}', [JenisSuratController::class, 'update'])->name('jenis-surat.update');
    Route::delete('/jenis-surat/{jenis_surat}', [JenisSuratController::class, 'destroy'])->name('jenis-surat.destroy');
    Route::get('/jenis-surat/{id}', [JenisSuratController::class, 'show'])->name('jenis-surat.show');
    
    // Delete permissions khusus superadmin
    Route::delete('/permohonan-surat/{permohonan_surat}', [PermohonanSuratController::class, 'destroy'])
        ->name('permohonan-surat.destroy');
        
    Route::delete('/riwayat-status/{riwayat_status_surat}', [RiwayatStatusSuratController::class, 'destroy'])
        ->name('riwayat-status.destroy');

    // ============ SUPERADMIN & PETUGAS ============
    // Warga Management
    Route::get('/warga', [WargaController::class, 'index'])->name('warga.index');
    Route::get('/warga/create', [WargaController::class, 'create'])->name('warga.create');
    Route::post('/warga', [WargaController::class, 'store'])->name('warga.store');
    Route::get('/warga/{warga}', [WargaController::class, 'show'])->name('warga.show');
    Route::get('/warga/{warga}/edit', [WargaController::class, 'edit'])->name('warga.edit');
    Route::put('/warga/{warga}', [WargaController::class, 'update'])->name('warga.update');
    Route::delete('/warga/{warga}', [WargaController::class, 'destroy'])->name('warga.destroy');
    
    // Permohonan Management (edit/update/status)
    Route::get('/permohonan-surat/{permohonan_surat}/edit', [PermohonanSuratController::class, 'edit'])
        ->name('permohonan-surat.edit');
    Route::put('/permohonan-surat/{permohonan_surat}', [PermohonanSuratController::class, 'update'])
        ->name('permohonan-surat.update');
    Route::patch('/permohonan-surat/{permohonan_surat}/status', [PermohonanSuratController::class, 'updateStatus'])
        ->name('permohonan-surat.update-status');
    
    // ============ BERKAS PERSYARATAN ROUTES ============

// Untuk melihat semua berkas (admin/petugas) ATAU berkas permohonan tertentu
Route::get('/berkas-persyaratan/{permohonanId?}', [BerkasPersyaratanController::class, 'index'])
    ->name('berkas-persyaratan.index')
    ->where('permohonanId', '[0-9]+'); // Optional parameter

// Untuk membuat berkas baru
Route::get('/berkas-persyaratan/create/{permohonanId}', [BerkasPersyaratanController::class, 'create'])
    ->name('berkas-persyaratan.create')
    ->middleware(['auth']);

Route::post('/berkas-persyaratan/store/{permohonanId}', [BerkasPersyaratanController::class, 'store'])
    ->name('berkas-persyaratan.store')
    ->middleware(['auth']);

// Untuk melihat detail, edit, update, hapus berkas
Route::get('/berkas/{id}', [BerkasPersyaratanController::class, 'show'])
    ->name('berkas-persyaratan.show')
    ->middleware('auth');

Route::get('/berkas/{id}/edit', [BerkasPersyaratanController::class, 'edit'])
    ->name('berkas-persyaratan.edit')
    ->middleware(['auth']);

Route::put('/berkas/{id}', [BerkasPersyaratanController::class, 'update'])
    ->name('berkas-persyaratan.update')
    ->middleware(['auth']);

Route::delete('/berkas/{id}', [BerkasPersyaratanController::class, 'destroy'])
    ->name('berkas-persyaratan.destroy')
    ->middleware(['auth']);

Route::patch('/berkas/{id}/validasi', [BerkasPersyaratanController::class, 'updateValidasi'])
    ->name('berkas-persyaratan.update-validasi')
    ->middleware(['auth']);
  // ============ RIWAYAT STATUS ROUTES ============

// Untuk melihat semua riwayat (admin/petugas) - INI YANG ERROR
Route::get('/riwayat-status', [RiwayatStatusSuratController::class, 'listAll'])
    ->name('riwayat-status.index-all'); // UBAH NAMA ROUTE INI

// Untuk melihat riwayat permohonan tertentu (SEMUA USER)
Route::get('/riwayat-status/permohonan/{permohonanId}', [RiwayatStatusSuratController::class, 'index'])
    ->name('riwayat-status.index'); // INI UNTUK PERMOHONAN TERTENTU

// Untuk menambah riwayat (admin/petugas)
Route::get('/riwayat-status/create/{permohonanId}', [RiwayatStatusSuratController::class, 'create'])
    ->name('riwayat-status.create');

Route::post('/riwayat-status/{permohonanId}', [RiwayatStatusSuratController::class, 'store'])
    ->name('riwayat-status.store');

// Untuk melihat detail riwayat (SEMUA USER)
Route::get('/riwayat-status/show/{id}', [RiwayatStatusSuratController::class, 'show'])
    ->name('riwayat-status.show');

// Untuk edit riwayat (admin/petugas)
Route::get('/riwayat-status/edit/{id}', [RiwayatStatusSuratController::class, 'edit'])
    ->name('riwayat-status.edit');

Route::put('/riwayat-status/{id}', [RiwayatStatusSuratController::class, 'update'])
    ->name('riwayat-status.update');

// Untuk hapus riwayat (super admin only)
Route::delete('/riwayat-status/{id}', [RiwayatStatusSuratController::class, 'destroy'])
    ->name('riwayat-status.destroy');

    // ============ ALL AUTHENTICATED USERS ============
    // Permohonan Surat (lihat semua)
    Route::get('/permohonan-surat', [PermohonanSuratController::class, 'index'])->name('permohonan-surat.index');
    Route::get('/permohonan-surat/{permohonan_surat}', [PermohonanSuratController::class, 'show'])->name('permohonan-surat.show');
    Route::get('/permohonan-surat/{permohonan_surat}/riwayat', [PermohonanSuratController::class, 'riwayat'])
        ->name('permohonan-surat.riwayat');

    // ============ WARGA ONLY ============
    // Buat permohonan baru
    Route::get('/permohonan-surat/create', [PermohonanSuratController::class, 'create'])
        ->name('permohonan-surat.create');
    Route::post('/permohonan-surat', [PermohonanSuratController::class, 'store'])
        ->name('permohonan-surat.store');
        
    // Berkas Persyaratan untuk warga
    Route::get('/berkas-persyaratan/{permohonan_surat}', [BerkasPersyaratanController::class, 'index'])
        ->name('berkas-persyaratan.index');
    Route::get('/berkas-persyaratan/{permohonan_surat}/create', [BerkasPersyaratanController::class, 'create'])
        ->name('berkas-persyaratan.create');
    Route::post('/berkas-persyaratan/{permohonan_surat}', [BerkasPersyaratanController::class, 'store'])
        ->name('berkas-persyaratan.store');

    // ============ BERKAS PERSYARATAN (SEMUA) ============
    Route::get('/berkas-persyaratan/permohonan/{permohonan_surat}', [BerkasPersyaratanController::class, 'indexByPermohonan'])
        ->name('berkas-persyaratan.index-by-permohonan');

    // ============ RIWAYAT STATUS (SEMUA) ============
    Route::get('/riwayat-status', [RiwayatStatusSuratController::class, 'listAll'])->name('riwayat-status.index');
    Route::get('/riwayat-status/permohonan/{permohonan_surat}', [RiwayatStatusSuratController::class, 'index'])
        ->name('riwayat-status.detail');
});