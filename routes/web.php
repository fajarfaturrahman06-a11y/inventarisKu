<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — InventarisKu
|--------------------------------------------------------------------------
| Semua halaman aplikasi dilindungi middleware "auth":
| pengunjung yang belum login otomatis diarahkan ke /login.
*/

Route::get('/', fn () => redirect()->route('dashboard'));

// --- Autentikasi ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

// --- Area terproteksi (wajib login) ---
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Resource route membuat 7 route CRUD sekaligus:
    // index, create, store, show, edit, update, destroy.
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class)
        ->except(['show']);
});
