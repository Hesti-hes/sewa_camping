<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Support\Facades\Route;

// Halaman Publik: Katalog & Detail Barang
Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/items/{item}', [CatalogController::class, 'show'])->name('items.show');

// Halaman Publik: Keranjang (Session Laravel)
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah/{item}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/ubah/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/hapus/{item}', [CartController::class, 'remove'])->name('cart.remove');

// Halaman Publik: Booking & Sukses
Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/sukses/{kode}', [BookingController::class, 'success'])->name('booking.success');

// Autentikasi Admin (tanpa halaman register publik)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Panel Admin (wajib login)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard', [
            'totalCategories' => Category::count(),
            'totalItems' => Item::count(),
            'totalBookings' => Booking::count(),
            'activeBookings' => Booking::whereIn('status', [
                Booking::STATUS_DIPESAN,
                Booking::STATUS_DIAMBIL,
            ])->count(),
            'recentBookings' => Booking::latest()->take(5)->get(),
            'lowStockItems' => Item::with('category')
                ->where('stok', '<=', 3)
                ->orderBy('stok')
                ->orderBy('nama')
                ->take(6)
                ->get(),
        ]);
    })->name('dashboard');

    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('items', ItemController::class)->except(['show']);

    Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.update-status');
});
