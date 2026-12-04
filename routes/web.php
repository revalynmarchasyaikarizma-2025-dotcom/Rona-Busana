
<?php

use App\Http\Controllers\KategoriPakaianController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PemesananController;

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

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Master Data Kategori Pakaian
Route::middleware(['auth', 'role:Superadmin'])->group(function () {

    Route::get('/kategori-pakaian', [KategoriPakaianController::class, 'index'])
        ->name('kategori-pakaian.index');

    Route::get('/kategori-pakaian/create', [KategoriPakaianController::class, 'create'])
        ->name('kategori-pakaian.create');

    Route::post('/kategori-pakaian', [KategoriPakaianController::class, 'store'])
        ->name('kategori-pakaian.store');

    Route::get('/kategori-pakaian/{kategori_pakaian}/edit', [KategoriPakaianController::class, 'edit'])
        ->name('kategori-pakaian.edit');

    Route::put('/kategori-pakaian/{kategori_pakaian}', [KategoriPakaianController::class, 'update'])
        ->name('kategori-pakaian.update');

    Route::delete('/kategori-pakaian/{kategori_pakaian}', [KategoriPakaianController::class, 'destroy'])
        ->name('kategori-pakaian.destroy');
});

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

// Pemesanan
Route::get('/pemesanan', [PemesananController::class, 'index'])
    ->middleware(['auth', 'role:Pengguna'])
    ->name('pemesanan.index');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
