<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\KelolaPenggunaController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;


// 1. HALAMAN DEPAN
// sebelumnya return view('welcome') -> error karena view tidak ada
Route::get('/', function () {
    return redirect('/login');
});


// 2. AUTHENTICATION (Sudah Rapi Pakai Controller)
Route::controller(AuthController::class)->group(function () {

    // Login
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login');

    // Register
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register');

    // Logout
    Route::post('/logout', 'logout')->name('logout');

    // Dashboard (tanpa middleware, tetap sesuai logic kamu)
    Route::get('/dashboard', function () {
        return view('dashboard');
    });

});


// Forgot Password (hapus duplikat route name)
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
    ->name('password.request');


// 3. AREA MEMBER (Harus Login)
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');


    // 4. KHUSUS ADMIN
    Route::middleware(['is_admin'])->group(function () {

        Route::controller(KelolaPenggunaController::class)->group(function () {

            Route::get('/kelola-pengguna', 'index')->name('kelola-pengguna');
            Route::post('/kelola-pengguna', 'store')->name('kelola-pengguna.store');
            Route::put('/kelola-pengguna/{id}', 'update')->name('kelola-pengguna.update');
            Route::delete('/kelola-pengguna/{id}', 'destroy')->name('kelola-pengguna.destroy');

        });

    });

});
