<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServisController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\Admin\LaporanController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\AdminServisController;
use App\Http\Controllers\Admin\AdminTransaksiController;


/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

// Homepage / Landing (UI beda via @auth di navbar/footer)
Route::get('/', [HomeController::class, 'index'])->name('landing');

// Hindari /home jadi halaman utama
Route::redirect('/home', '/', 302)->name('home');

/*
|--------------------------------------------------------------------------
| AUTH (GUEST ONLY)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

/*
|--------------------------------------------------------------------------
| LOGOUT (AUTH ONLY)
|--------------------------------------------------------------------------
*/
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| LAYANAN / KATALOG (PUBLIC)
|--------------------------------------------------------------------------
| Katalog bisa dilihat tanpa login, tapi "Tambah ke cart" butuh customer login.
*/
Route::get('/layanan', [ServisController::class, 'index'])->name('servis.index');

/*
| Detail layanan
*/
Route::get('/layanan/{id_servis}', [ServisController::class, 'show'])
    ->whereNumber('id_servis')
    ->name('servis.show');

/*
|--------------------------------------------------------------------------
| CUSTOMER ONLY (AUTH + ROLE CUSTOMER)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'customer'])->group(function () {
    // Keranjang
    Route::get('/cart', [TransaksiController::class, 'cart'])->name('cart.index');

    Route::post('/cart/add/{id_servis}', [TransaksiController::class, 'addToCart'])
        ->whereNumber('id_servis')
        ->name('cart.add');

    Route::post('/cart/remove/{id_servis}', [TransaksiController::class, 'removeFromCart'])
        ->whereNumber('id_servis')
        ->name('cart.remove');

    // Checkout
    Route::get('/checkout', [TransaksiController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [TransaksiController::class, 'processCheckout'])->name('checkout.process');

    // Riwayat / transaksi customer
    Route::get('/riwayat', [TransaksiController::class, 'index'])->name('transaksi.index');

    // ✅ NEW: Batalkan pesanan (maks 30 menit, validasi di controller)
    Route::post('/riwayat/{id_transaksi}/batal', [TransaksiController::class, 'cancel'])
        ->whereNumber('id_transaksi')
        ->name('transaksi.cancel');
});

/*
|--------------------------------------------------------------------------|
| ADMIN AREA (AUTH + ROLE ADMIN/SUPER_ADMIN)
|--------------------------------------------------------------------------|
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD kategori & servis (admin) - modal only (tanpa halaman create)
    Route::resource('kategori', KategoriController::class)
        ->except(['create'])
        ->names('kategori');

    Route::resource('servis', AdminServisController::class)
        ->except(['create'])
        ->names('servis');


        // Transaksi admin
        Route::get('/transaksi', [AdminTransaksiController::class, 'index'])->name('transaksi.index');

        Route::get('/transaksi/{id_transaksi}', [AdminTransaksiController::class, 'show'])
            ->whereNumber('id_transaksi')
            ->name('transaksi.show');

        Route::post('/transaksi/{id_transaksi}/status', [AdminTransaksiController::class, 'updateStatus'])
            ->whereNumber('id_transaksi')
            ->name('transaksi.updateStatus');

        // ✅ NEW: Hapus transaksi (untuk tombol "Hapus" di index)
        Route::delete('/transaksi/{id_transaksi}', [AdminTransaksiController::class, 'destroy'])
            ->whereNumber('id_transaksi')
            ->name('transaksi.destroy');



        // ✅ Export (route tetap, tombolnya yang dipindah ke halaman Laporan)
        Route::get('/transaksi/export/pdf', [AdminTransaksiController::class, 'exportPdf'])
            ->name('transaksi.export.pdf');

        Route::get('/transaksi/export/excel', [AdminTransaksiController::class, 'exportExcel'])
            ->name('transaksi.export.excel');

        // ✅ Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

        /*
        |--------------------------------------------------------------------------|
        | SUPER ADMIN ONLY
        |--------------------------------------------------------------------------|
        */
        Route::middleware('super_admin')->group(function () {
            Route::get('/users', [UserController::class, 'index'])->name('users.index');

            Route::get('/users/{id_users}', [UserController::class, 'show'])
                ->whereNumber('id_users')
                ->name('users.show');

            Route::post('/users/{id_users}/role', [UserController::class, 'updateRole'])
                ->whereNumber('id_users')
                ->name('users.updateRole');
        });
    });