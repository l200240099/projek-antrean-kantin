
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\AntreanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('menu.index');
});


/*
|--------------------------------------------------------------------------
| Login dan Register Pelanggan
|--------------------------------------------------------------------------
*/

Route::get('/pelanggan/login', [AuthController::class, 'showLogin'])
    ->name('pelanggan.login');

Route::post('/pelanggan/login', [AuthController::class, 'login'])
    ->name('pelanggan.login.process');

Route::get('/pelanggan/register', [AuthController::class, 'showRegister'])
    ->name('pelanggan.register');

Route::post('/pelanggan/register', [AuthController::class, 'register'])
    ->name('pelanggan.register.process');

Route::post('/pelanggan/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('pelanggan.logout');


/*
|--------------------------------------------------------------------------
| Katalog Menu Pelanggan
|--------------------------------------------------------------------------
*/

Route::get('/menu', function () {
    $menus = \Illuminate\Support\Facades\DB::table('menus')
        ->where('tersedia', true)
        ->get();

    return view('menu.index', compact('menus'));
})->name('menu.index');


/*
|--------------------------------------------------------------------------
| Checkout dan Pesanan Pelanggan
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/checkout', [OrderController::class, 'create'])
        ->name('orders.create');

    Route::post('/checkout', [OrderController::class, 'store'])
        ->name('orders.store');

    Route::get('/pesanan/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    Route::post('/pesanan/{order}/simulasi-pembayaran', [OrderController::class, 'simulatePayment'])
    ->name('orders.simulate-payment');
});


/*
|--------------------------------------------------------------------------
| Login Admin
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminLoginController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminLoginController::class, 'login'])
    ->name('admin.login.process');


/*
|--------------------------------------------------------------------------
| Halaman Khusus Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        // Dashboard Admin
        Route::get('/dashboard', function () {

            // Menghitung total pelanggan
            $totalPelanggan = \Illuminate\Support\Facades\DB::table('users')
                ->where('role', 'pelanggan')
                ->count();

            // Menghitung pesanan hari ini
            $pesananHariIni = \Illuminate\Support\Facades\DB::table('orders')
                ->whereDate('created_at', now()->toDateString())
                ->count();

            // Menghitung pesanan yang sedang diproses
            $pesananDiproses = \Illuminate\Support\Facades\DB::table('orders')
                ->where('order_status', 'diproses')
                ->count();

            // Menghitung pembayaran yang belum selesai
            $menungguPembayaran = \Illuminate\Support\Facades\DB::table('orders')
                ->whereIn('payment_status', [
                    'belum_dibayar',
                    'menunggu_verifikasi'
                ])
                ->count();

            return view('admin.dashboard', compact(
                'totalPelanggan',
                'pesananHariIni',
                'pesananDiproses',
                'menungguPembayaran'
            ));

        })->name('dashboard');
        // CRUD Pelanggan
        Route::resource('pelanggan', PelangganController::class)
            ->except(['show']);

        // CRUD Menu
        Route::resource('menu', MenuController::class)
            ->names('menu');

        // Hapus menu secara permanen
        Route::delete('/menu/{id}/force-delete', [MenuController::class, 'forceDelete'])
            ->name('menu.forceDelete');

        // Aktivasi Menu
        Route::patch('/menu/{id}/activate', [MenuController::class, 'activate'])
            ->name('menu.activate');

        // Manajemen Antrean
        Route::get('/antrean', [AntreanController::class, 'index'])
            ->name('antrean.index');

        // Verifikasi Pembayaran
        Route::put('/antrean/{id}/pembayaran', [AntreanController::class, 'updatePembayaran'])
            ->name('antrean.pembayaran');

        // Update Status Pesanan
        Route::put('/antrean/{id}/status', [AntreanController::class, 'updateStatus'])
            ->name('antrean.status');

        // Logout Admin
        Route::post('/logout', [AdminLoginController::class, 'logout'])
            ->name('logout');
    });
