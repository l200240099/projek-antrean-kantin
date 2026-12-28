<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;

// Halaman Register
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

// Proses Register
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

// Halaman Login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Proses Login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Halaman dan proses pemesanan
Route::middleware('auth')->group(function () {

    // Halaman simulasi pemesanan
    Route::get('/calculate-test', function () {
        return view('orders.calculate');
    })->name('orders.calculate.test');

    // Proses perhitungan harga
    Route::post('/calculate-total', [
        OrderController::class,
        'calculateTotal'
    ])->name('orders.calculate');

});
