<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route publik (tanpa login) — hanya login & register
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

/*
|--------------------------------------------------------------------------
| Area pelanggan (harus login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Semua halaman pelanggan wajib login dulu (seperti prototipe: !S.u ? login()).
    Route::get('/', [MenuController::class, 'home'])->name('home');
    Route::get('/menu', [MenuController::class, 'index'])->name('menus.index');
    Route::post('/mode', [CartController::class, 'setMode'])->name('cart.mode');
    Route::post('/waktu', [CartController::class, 'setTime'])->name('time.set');

    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/tambah/{menu}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/keranjang/{menu}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{menu}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/keranjang/kosongkan', [CartController::class, 'clear'])->name('cart.clear');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan/sukses/{order}', [OrderController::class, 'success'])->name('orders.success');
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
});

/*
|--------------------------------------------------------------------------
| Area admin (login + role admin, middleware IsAdmin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/pesanan/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/pesanan/{order}/batal', [AdminOrderController::class, 'cancel'])->name('orders.cancel');

    Route::get('/menu', [AdminMenuController::class, 'index'])->name('menus.index');
    Route::get('/menu/tambah', [AdminMenuController::class, 'create'])->name('menus.create');
    Route::post('/menu', [AdminMenuController::class, 'store'])->name('menus.store');
    Route::get('/menu/{menu}/edit', [AdminMenuController::class, 'edit'])->name('menus.edit');
    Route::put('/menu/{menu}', [AdminMenuController::class, 'update'])->name('menus.update');
    Route::delete('/menu/{menu}', [AdminMenuController::class, 'destroy'])->name('menus.destroy');
    Route::post('/menu/{menu}/stok', [AdminMenuController::class, 'toggleStock'])->name('menus.toggle-stock');

    Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/print', [AdminReportController::class, 'print'])->name('reports.print');
    Route::get('/laporan/csv', [AdminReportController::class, 'exportCsv'])->name('reports.csv');
});
