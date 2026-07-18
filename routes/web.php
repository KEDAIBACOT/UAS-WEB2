<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ReviewController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('products.index');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('products', ProductController::class);
    Route::get('admin/users', [UserController::class, 'index'])->name('admin.users.index');

    // Ajukan tawaran baru (terikat ke produk)
    Route::post('products/{product}/offers', [OfferController::class, 'store'])->name('offers.store');

    // Halaman "Tawaran Masuk" untuk penjual
    Route::get('offers', [OfferController::class, 'index'])->name('offers.index');

    // Respon tawaran: terima / tolak / tawar balik
    Route::patch('offers/{offer}/accept', [OfferController::class, 'accept'])->name('offers.accept');
    Route::patch('offers/{offer}/reject', [OfferController::class, 'reject'])->name('offers.reject');
    Route::post('offers/{offer}/counter', [OfferController::class, 'counter'])->name('offers.counter');

    // Chat per produk
    Route::get('products/{product}/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::post('products/{product}/messages', [MessageController::class, 'store'])->name('messages.store');

    // Riwayat transaksi
    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');

    // Ulasan / Review
    Route::post('transactions/{transaction}/review', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('sellers/{user}/reviews', [ReviewController::class, 'forSeller'])->name('reviews.seller');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';