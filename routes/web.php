<?php

use App\Http\Controllers\AdminPagesController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/inventaris', [AdminPagesController::class, 'inventories'])->name('inventories');
    Route::get('/kategori', [AdminPagesController::class, 'categories'])->name('categories');
    Route::get('/stok', [AdminPagesController::class, 'stockTransactions'])->name('stock-transactions');
    Route::get('/peminjaman', [AdminPagesController::class, 'borrowings'])->name('borrowings');
    Route::get('/pengembalian', [AdminPagesController::class, 'returns'])->name('returns');
    Route::get('/maintenance', [AdminPagesController::class, 'maintenances'])->name('maintenances');
    Route::get('/laporan', [AdminPagesController::class, 'reports'])->name('reports');
    Route::get('/pengaturan', [AdminPagesController::class, 'settings'])->name('settings');
});
