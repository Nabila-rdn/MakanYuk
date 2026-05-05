<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\MenuController;
use App\Models\Produk;
use App\Models\Kategori;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\UlasanController;

Route::get('/', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{id}', [MenuController::class, 'show'])->name('menu.show');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/add-to-cart/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/checkout/proses', [CheckoutController::class, 'prosesCheckout'])->name('checkout.proses');

Route::middleware(['auth'])->group(function () {
    Route::post('/reservasi/store', [ReservasiController::class, 'store'])->name('reservasi.store');
});

Route::get('/dashboard/pesanan/{id}', function ($id) {
    // Ambil detail pesanan beserta data produknya
    $pesanan = \App\Models\Pesanan::with('detail.produk')
                ->where('id_pengguna', Auth::id())
                ->where('id_pesanan', $id)
                ->firstOrFail();

    return view('pesanan_detail', compact('pesanan'));
})->middleware(['auth'])->name('pesanan.detail');

Route::get('/dashboard', function () {
    // Ambil data pesanan user yang sedang login
    $pesanan = Pesanan::where('id_pengguna', Auth::id())
                      ->orderBy('created_at', 'desc')
                      ->get();


    return view('dashboard', compact('pesanan'));
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        $totalProduk = Produk::count();
        $totalKategori = Kategori::count();
        $produkTerbaru = Produk::with('kategori')->latest()->take(5)->get();

        return view('admin_dashboard', compact('totalProduk', 'totalKategori', 'produkTerbaru'));
    })->name('admin.dashboard');

    Route::get('/admin/kategori/create', [KategoriController::class, 'create'])->name('admin.kategori.create');
    Route::post('/admin/kategori/store', [KategoriController::class, 'store'])->name('admin.kategori.store');

    Route::get('/admin/produk/create', [App\Http\Controllers\ProdukController::class, 'create'])->name('admin.produk.create');
    Route::post('/admin/produk/store', [App\Http\Controllers\ProdukController::class, 'store'])->name('admin.produk.store');
    Route::get('/admin/produk', [App\Http\Controllers\ProdukController::class, 'index'])->name('admin.produk.index');

    Route::get('/admin/produk/{id}/edit', [App\Http\Controllers\ProdukController::class, 'edit'])->name('admin.produk.edit');
    Route::put('/admin/produk/{id}', [App\Http\Controllers\ProdukController::class, 'update'])->name('admin.produk.update');
    Route::delete('/admin/produk/{id}', [App\Http\Controllers\ProdukController::class, 'destroy'])->name('admin.produk.destroy');

    Route::get('/admin/orders', [App\Http\Controllers\Admin\AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::patch('/admin/orders/{id}/status', [App\Http\Controllers\Admin\AdminOrderController::class, 'updateStatus'])->name('admin.orders.update');


    Route::get('/admin/reservasi', [ReservasiController::class, 'indexAdmin'])->name('admin.reservasi.index');
    Route::patch('/admin/reservasi/{id}', [ReservasiController::class, 'updateStatus'])->name('admin.reservasi.update');
});

    Route::middleware(['auth'])->group(function () {
    Route::post('/reservasi/store', [ReservasiController::class, 'store'])->name('reservasi.store');
});



    Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/ulasan/store', [UlasanController::class, 'store'])->name('ulasan.store');
});

require __DIR__.'/auth.php';
