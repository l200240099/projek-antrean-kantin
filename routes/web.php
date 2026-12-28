
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\AntreanController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('admin.login');
});

// Login Admin
Route::get('/admin/login', [AdminLoginController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminLoginController::class, 'login'])
    ->name('admin.login.process');

// Halaman yang hanya bisa diakses Admin
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // CRUD Pelanggan
        Route::resource('pelanggan', PelangganController::class)
            ->except(['show']);

        // Logout
        Route::post('/logout', [AdminLoginController::class, 'logout'])
            ->name('logout');

        // Manajemen Antrean
        Route::get('/antrean', [AntreanController::class, 'index'])
            ->name('antrean.index');

        // Verifikasi Pembayaran
        Route::put('/antrean/{id}/pembayaran', [AntreanController::class, 'updatePembayaran'])
            ->name('antrean.pembayaran');

        // Update Status Pesanan
        Route::put('/antrean/{id}/status', [AntreanController::class, 'updateStatus'])
            ->name('antrean.status');
    });
