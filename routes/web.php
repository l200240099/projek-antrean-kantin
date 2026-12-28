
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

Route::get('/', function () {
    return view('welcome');
});

// Halaman katalog menu pelanggan
Route::get('/menu', function () {
    $menus = \Illuminate\Support\Facades\DB::table('menus')
        ->where('tersedia', true)
        ->get();

    return view('menu.index', compact('menus'));
});

// Halaman pengelolaan menu admin
Route::resource('admin/menu', MenuController::class)
    ->names('admin.menu');
Route::patch('/admin/menu/{id}/activate', [MenuController::class, 'activate'])
    ->name('admin.menu.activate');