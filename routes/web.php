<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukCon;
use App\Http\Controllers\RegisterCon;
use App\Http\Controllers\CheckoutCon;

use Illuminate\Support\Facades\Auth;

Route::get('/', [ProdukCon::class, 'home'])->name('homeproduk');

Route::get('/register', [
    RegisterCon::class,
    'register'
])->name('register');

Route::post('/register/action', [
    RegisterCon::class,
    'actionregister'
])->name('actionregister');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

// ── Checkout (hanya untuk user yang sudah login, bukan Admin) ──
Route::middleware(['auth'])->group(function () {
    Route::match(['get', 'post'], '/checkout', [CheckoutCon::class, 'index'])->name('checkout');
    Route::post('/checkout/process', [CheckoutCon::class, 'process'])->name('checkout.process');
});

// Route::get('/admin/pembelians', [PembelianCon::class, 'index']);
// Route::post('/admin/pembelians/store', [PembelianCon::class, 'storeinput']);