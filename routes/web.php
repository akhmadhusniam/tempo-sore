<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PasswordResetController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/produk', [CatalogController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [CatalogController::class, 'show'])->name('products.show');

Route::view('/tentang', 'pages.about')->name('about');
Route::view('/bantuan/pengiriman', 'pages.shipping')->name('help.shipping');
Route::view('/bantuan/penukaran', 'pages.returns')->name('help.returns');
Route::view('/privasi', 'pages.privacy')->name('privacy');
Route::view('/kontak', 'pages.contact')->name('contact');
Route::post('/kontak', [MessageController::class, 'store'])->middleware('throttle:5,1');
Route::get('/sitemap.xml', [CatalogController::class, 'sitemap'])->name('sitemap');

Route::middleware('guest')->group(function () {
    Route::view('/daftar', 'auth.register')->name('register');
    Route::view('/masuk', 'auth.login')->name('login');
    Route::view('/lupa-password', 'auth.forgot-password')->name('password.request');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');

    // Batas per IP, untuk percobaan yang berganti-ganti email.
    Route::middleware('throttle:20,1')->group(function () {
        Route::post('/daftar', [AuthController::class, 'register']);
        Route::post('/masuk', [AuthController::class, 'login']);
        Route::post('/lupa-password', [PasswordResetController::class, 'send'])->name('password.email');
        Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
    });
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    Route::view('/akun', 'account')->name('account');
    Route::patch('/akun', [AccountController::class, 'update']);
    Route::put('/akun/password', [AccountController::class, 'password'])->middleware('throttle:6,1')->name('account.password');

    Route::get('/verifikasi-email', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::middleware('throttle:6,1')->group(function () {
        Route::get('/verifikasi-email/{id}/{hash}', [EmailVerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');
        Route::post('/verifikasi-email', [EmailVerificationController::class, 'send'])->name('verification.send');
    });

    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/{item}', [CartController::class, 'update'])->whereNumber('item')->name('cart.update');
    Route::delete('/keranjang/{item}', [CartController::class, 'destroy'])->whereNumber('item')->name('cart.destroy');

    Route::resource('alamat', AddressController::class)->except('show')
        ->parameters(['alamat' => 'address'])->names('addresses')->whereNumber('address');

    Route::middleware('verified')->group(function () {
        Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout');
        Route::post('/checkout', [CheckoutController::class, 'store']);
    });

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order}/bayar', [OrderController::class, 'pay'])->name('orders.pay');
    Route::post('/pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/pesanan/{order}/terima', [OrderController::class, 'receive'])->name('orders.receive');
});

Route::post('/webhook/midtrans', MidtransWebhookController::class)->name('webhook.midtrans');

Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::get('/kategori', [Admin\CategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [Admin\CategoryController::class, 'store'])->name('categories.store');
    Route::patch('/kategori/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::resource('produk', Admin\ProductController::class)->except('show', 'destroy')
        ->parameters(['produk' => 'product'])->names('products');
    Route::post('/produk/{product}/varian', [Admin\VariantController::class, 'store'])->name('variants.store');
    Route::patch('/varian/{variant}', [Admin\VariantController::class, 'update'])->name('variants.update');
    Route::post('/produk/{product}/foto', [Admin\ImageController::class, 'store'])->name('images.store');
    Route::delete('/foto/{image}', [Admin\ImageController::class, 'destroy'])->name('images.destroy');

    Route::get('/pesanan', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/unduh', [Admin\OrderController::class, 'export'])->name('orders.export');
    Route::get('/pesanan/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::get('/pesanan/{order}/label', [Admin\OrderController::class, 'label'])->name('orders.label');
    Route::post('/pesanan/{order}/kirim', [Admin\OrderController::class, 'ship'])->name('orders.ship');
    Route::post('/pesanan/{order}/selesai', [Admin\OrderController::class, 'complete'])->name('orders.complete');
    Route::post('/pesanan/{order}/batal', [Admin\OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/pesanan/{order}/dana-kembali', [Admin\OrderController::class, 'refunded'])->name('orders.refunded');

    Route::get('/pelanggan', [Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/pelanggan/{customer}', [Admin\CustomerController::class, 'show'])->whereNumber('customer')->name('customers.show');
    Route::get('/stok', Admin\StockController::class)->name('stock.index');
    Route::get('/pengaturan', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/pengaturan', [Admin\SettingController::class, 'update'])->name('settings.update');
    Route::put('/pengaturan/ukuran/{guide}', Admin\SizeGuideController::class)->name('size-guides.update');
    Route::get('/pesan', [Admin\MessageController::class, 'index'])->name('messages.index');
    Route::patch('/pesan/{message}', [Admin\MessageController::class, 'update'])->name('messages.update');
});

// Agar halaman 404 tetap mengenali pengguna yang sedang login.
Route::fallback(fn () => abort(404));
