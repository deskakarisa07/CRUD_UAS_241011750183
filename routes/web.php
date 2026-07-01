<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlatKebersihanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman publik
Route::get('/', [PublicController::class, 'index'])->name('public.home');
Route::get('/alat/{alatKebersihan}', [PublicController::class, 'show'])->name('public.show');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Area admin (terproteksi)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/alat-kebersihan/datatable', [AlatKebersihanController::class, 'datatable'])->name('alat-kebersihan.datatable');
    Route::get('/alat-kebersihan/export-pdf', [AlatKebersihanController::class, 'exportPdf'])->name('alat-kebersihan.export-pdf');
    Route::resource('alat-kebersihan', AlatKebersihanController::class)->names('alat-kebersihan')->except(['show']);
});
