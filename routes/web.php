<?php

use App\Http\Controllers\Admin\AdminChatController;
use App\Http\Controllers\Admin\BahanBakuController;
use App\Http\Controllers\Admin\BarangMasukController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PaketController as AdminPaketController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\AlamatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

// ---------- Publik & autentikasi ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk/{produk}', [HomeController::class, 'detail'])->name('produk.detail');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:12,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:12,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ---------- Area pelanggan (wajib login) ----------
Route::middleware('auth')->group(function () {
    Route::get('/profil', [AuthController::class, 'profil'])->name('profil');
    Route::put('/profil', [AuthController::class, 'updateProfil'])->name('profil.update');
    Route::delete('/profil/hapus-akun', [AuthController::class, 'hapusAkun'])->name('profil.hapus-akun');

    Route::resource('alamat', AlamatController::class)->except(['show']);
    Route::post('/alamat/{alamat}/utama', [AlamatController::class, 'setUtama'])->name('alamat.utama');

    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::put('/keranjang/{keranjang}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/{keranjang}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [PesananController::class, 'detail'])->name('pesanan.detail');
    Route::get('/pesanan/{pesanan}/bukti', [PesananController::class, 'bukti'])->name('pesanan.lihat-bukti');
    Route::put('/pesanan/{pesanan}/bukti', [PesananController::class, 'updateBukti'])->name('pesanan.bukti');

    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat', [ChatController::class, 'kirim'])->name('chat.kirim');
    Route::get('/chat/pesan-baru', [ChatController::class, 'pesanBaru'])->name('chat.pesan-baru');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
});

// ---------- Area admin ----------
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kategori', KategoriController::class)->except(['create', 'edit', 'show']);

    Route::resource('produk', AdminProdukController::class)->except(['show']);
    Route::post('/produk/{produk}/varian', [AdminProdukController::class, 'varianStore'])->name('produk.varian.store');
    Route::put('/varian/{varian}', [AdminProdukController::class, 'varianUpdate'])->name('produk.varian.update');
    Route::delete('/varian/{varian}', [AdminProdukController::class, 'varianDestroy'])->name('produk.varian.destroy');

    Route::resource('paket', AdminPaketController::class)->except(['show']);

    Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [AdminPesananController::class, 'detail'])->name('pesanan.detail');
    Route::put('/pesanan/{pesanan}/status', [AdminPesananController::class, 'ubahStatus'])->name('pesanan.status');

    Route::resource('supplier', SupplierController::class)->except(['create', 'edit', 'show']);
    Route::resource('bahan', BahanBakuController::class)->except(['create', 'edit', 'show']);
    Route::resource('barang-masuk', BarangMasukController::class)->only(['index', 'create', 'store', 'destroy']);

    Route::get('/chat', [AdminChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{user}', [AdminChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{user}', [AdminChatController::class, 'kirim'])->name('chat.kirim');
    Route::get('/chat/{user}/pesan-baru', [AdminChatController::class, 'pesanBaru'])->name('chat.pesan-baru');
});
