<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrasiController;
use App\Http\Controllers\AdminController;

Route::get('/', [RegistrasiController::class, 'showLogin'])->name('login');
Route::post('/login', [RegistrasiController::class, 'login'])->name('login.proses');
Route::post('/register', [RegistrasiController::class, 'register'])->name('register');

/*
|--------------------------------------------------------------------------
| ROUTES FOR USER 
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [RegistrasiController::class, 'index'])->name('pendaftaran.index');
    Route::post('/pendaftaran/simpan', [RegistrasiController::class, 'store'])->name('pendaftaran.store');
    Route::post('/pembayaran/simpan', [RegistrasiController::class, 'simpanPembayaran'])->name('pembayaran.store');
    Route::post('/logout', [RegistrasiController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| ROUTES FOR ADMIN
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [RegistrasiController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [RegistrasiController::class, 'adminLogin'])->name('admin.login.proses');

Route::middleware('auth:web')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/admin/laporan', [AdminController::class, 'admin'])->name('admin.laporan');
    Route::post('/admin/logout', [RegistrasiController::class, 'adminLogout'])->name('admin.logout');
});
