
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Registrasi
Route::get('/register', [AuthController::class, 'showRegister'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('guest')
    ->name('register.process');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login.process');

// Dashboard semua pengguna yang sudah login
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Halaman khusus Superadmin
Route::get('/superadmin', function () {
    return 'Halaman Superadmin Rona Busana';
})->middleware(['auth', 'role:Superadmin'])
    ->name('superadmin');

// Halaman khusus Vendor
Route::get('/vendor', function () {
    return 'Halaman Vendor Rona Busana';
})->middleware(['auth', 'role:Vendor'])
    ->name('vendor');

// Halaman khusus Pengguna
Route::get('/pengguna', function () {
    return 'Halaman Pengguna Rona Busana';
})->middleware(['auth', 'role:Pengguna'])
    ->name('pengguna');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
