
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriPakaianController;
use App\Http\Controllers\PakaianController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PemesananVendorController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Superadmin\UserManagementController;
use App\Http\Controllers\Superadmin\PenyewaanController;

// ==========================================
// GUEST
// ==========================================

Route::get('/', function () {
    return view('welcome');
})->name('home');

// ==========================================
// REGISTER
// ==========================================

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

    // ==========================================
    // LOGIN
    // ==========================================

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// ==========================================
// DASHBOARD SEMUA ROLE
// ==========================================

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// ==========================================
// MASTER DATA KATEGORI PAKAIAN (SUPERADMIN)
// ==========================================

Route::middleware(['auth', 'role:Superadmin'])->group(function () {
    Route::resource('kategori-pakaian', KategoriPakaianController::class)
        ->except(['show']);
});

// ==========================================
// MASTER DATA PAKAIAN (SUPERADMIN DAN VENDOR)
// ==========================================

Route::middleware(['auth', 'role:Superadmin,Vendor'])->group(function () {
    Route::resource('pakaian', PakaianController::class)
        ->except(['show']);
});


// ==========================================
// KELOLA PENGGUNA DAN VENDOR (SUPERADMIN)
// ==========================================

Route::middleware(['auth', 'role:Superadmin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        // KELOLA PENGGUNA
        Route::get('/pengguna', [UserManagementController::class, 'users'])
            ->name('users.index');

        Route::get('/pengguna/create', [UserManagementController::class, 'create'])
            ->defaults('type', 'pengguna')
            ->name('users.create');

        Route::post('/pengguna', [UserManagementController::class, 'store'])
            ->defaults('type', 'pengguna')
            ->name('users.store');

        // KELOLA VENDOR
        Route::get('/vendor', [UserManagementController::class, 'vendors'])
            ->name('vendors.index');

        Route::get('/vendor/create', [UserManagementController::class, 'create'])
            ->defaults('type', 'vendor')
            ->name('vendors.create');

        Route::post('/vendor', [UserManagementController::class, 'store'])
            ->defaults('type', 'vendor')
            ->name('vendors.store');

        // EDIT AKUN
        Route::get('/akun/{user}/edit', [UserManagementController::class, 'edit'])
            ->name('users.edit');

        Route::put('/akun/{user}', [UserManagementController::class, 'update'])
            ->name('users.update');

        // HAPUS AKUN
        Route::delete('/pengguna/{user}', [UserManagementController::class, 'destroy'])
            ->name('users.destroy');

        Route::delete('/vendor/{user}', [UserManagementController::class, 'destroy'])
            ->name('vendors.destroy');

                    // DATA PENYEWAAN
        Route::get('/penyewaan', [PenyewaanController::class, 'index'])
            ->name('penyewaan.index');
    });


// ==========================================
// HALAMAN BERDASARKAN ROLE
// ==========================================

Route::get('/superadmin', function () {
    return 'Halaman Superadmin Rona Busana';
})->middleware(['auth', 'role:Superadmin'])->name('superadmin');

Route::get('/vendor', function () {
    return 'Halaman Vendor Rona Busana';
})->middleware(['auth', 'role:Vendor'])->name('vendor');

Route::get('/pengguna', function () {
    return 'Halaman Pengguna Rona Busana';
})->middleware(['auth', 'role:Pengguna'])->name('pengguna');

// ==========================================
// T1 - PENGAJUAN PEMESANAN OLEH PENGGUNA
// ==========================================

Route::middleware(['auth', 'role:Pengguna'])->group(function () {
    Route::get('/pemesanan', [PemesananController::class, 'index'])
        ->name('pemesanan.index');

    Route::get('/pemesanan/create', [PemesananController::class, 'create'])
        ->name('pemesanan.create');

    Route::post('/pemesanan', [PemesananController::class, 'store'])
        ->name('pemesanan.store');

        // FITUR REVIEW PENGGUNA
    Route::get('/review', [ReviewController::class, 'index'])
    ->name('review.index');

    Route::post('/review/{pemesanan}', [ReviewController::class, 'store'])
    ->name('review.store');
});

// ==========================================
// T2, T3, T4 - PENGELOLAAN OLEH VENDOR
// ==========================================

Route::middleware(['auth', 'role:Vendor'])->group(function () {

    // Daftar pesanan masuk
    Route::get('/pesanan-masuk', [PemesananVendorController::class, 'index'])
        ->name('pemesanan-vendor.index');

    // T2 - Persetujuan pesanan
    Route::patch('/pesanan/{pemesanan}/setujui', [PemesananVendorController::class, 'setujui'])
        ->name('pemesanan.setujui');

    Route::patch('/pesanan/{pemesanan}/tolak', [PemesananVendorController::class, 'tolak'])
        ->name('pemesanan.tolak');

    // T3 - Serah terima pakaian
    Route::patch('/pesanan/{pemesanan}/serah-terima', [PemesananVendorController::class, 'serahTerima'])
        ->name('pemesanan.serah-terima');

    // T4 - Pengembalian pakaian
    Route::patch('/pesanan/{pemesanan}/pengembalian', [PemesananVendorController::class, 'pengembalian'])
        ->name('pemesanan.pengembalian');

    // Halaman daftar pengembalian
    Route::get('/pengembalian', [PemesananVendorController::class, 'daftarPengembalian'])
        ->name('pengembalian.index');
});

// ==========================================
// LOGOUT
// ==========================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
