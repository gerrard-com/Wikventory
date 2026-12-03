<?php

use App\Http\Controllers\AdminPagesController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\StockTransactionController;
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

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/barang-tersedia', [AdminPagesController::class, 'availableItems'])->name('available-items');

    // Peminjaman milik siswa (semua user login bisa akses)
    Route::get('/peminjaman/saya', [BorrowingController::class, 'myBorrowings'])->name('user.borrowings');
    Route::post('/peminjaman', [BorrowingController::class, 'store'])->name('user.borrowings.store');
    Route::get('/peminjaman/saya/{borrowing}/edit', [BorrowingController::class, 'edit'])->name('user.borrowings.edit');
    Route::put('/peminjaman/saya/{borrowing}', [BorrowingController::class, 'update'])->name('user.borrowings.update');
    Route::delete('/peminjaman/saya/{borrowing}', [BorrowingController::class, 'destroy'])->name('user.borrowings.destroy');

    Route::middleware('role:admin,guru_pembimbing,guru')->group(function () {
        Route::get('/inventaris', [AdminPagesController::class, 'inventories'])->name('inventories');
        Route::get('/inventaris/create', [InventoryController::class, 'create'])->name('inventories.create');
        Route::post('/inventaris', [InventoryController::class, 'store'])->name('inventories.store');
        Route::get('/inventaris/{inventory}/edit', [InventoryController::class, 'edit'])->name('inventories.edit');
        Route::put('/inventaris/{inventory}', [InventoryController::class, 'update'])->name('inventories.update');
        Route::delete('/inventaris/{inventory}', [InventoryController::class, 'destroy'])->name('inventories.destroy');
        Route::get('/inventaris/{inventory}/pj', [AdminPagesController::class, 'editInventoryPersonInCharge'])->name('inventories.pj.edit');
        Route::put('/inventaris/{inventory}/pj', [AdminPagesController::class, 'updateInventoryPersonInCharge'])->name('inventories.pj.update');
        Route::get('/kategori', [AdminPagesController::class, 'categories'])->name('categories');
        Route::get('/kategori/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/kategori/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/kategori/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::get('/stok', [AdminPagesController::class, 'stockTransactions'])->name('stock-transactions');
        Route::post('/stok', [StockTransactionController::class, 'store'])->name('stock-transactions.store');
        Route::get('/peminjaman', [AdminPagesController::class, 'borrowings'])->name('borrowings');
        Route::get('/peminjaman/{borrowing}/tinjau', [BorrowingController::class, 'show'])->name('borrowings.show');
        Route::post('/peminjaman/{borrowing}/setujui', [BorrowingController::class, 'approve'])->name('borrowings.approve');
        Route::post('/peminjaman/{borrowing}/tolak', [BorrowingController::class, 'reject'])->name('borrowings.reject');
        Route::post('/peminjaman/{borrowing}/serahkan', [StockTransactionController::class, 'handOver'])->name('borrowings.handover');
        Route::delete('/peminjaman/{borrowing}', [BorrowingController::class, 'adminDestroy'])->name('borrowings.destroy');
        Route::get('/pengembalian', [AdminPagesController::class, 'returns'])->name('returns');
        Route::post('/pengembalian', [StockTransactionController::class, 'storeReturn'])->name('returns.store');
        Route::get('/maintenance', [AdminPagesController::class, 'maintenances'])->name('maintenances');
        Route::post('/maintenance', [StockTransactionController::class, 'storeMaintenance'])->name('maintenances.store');
        Route::patch('/maintenance/{maintenance}', [StockTransactionController::class, 'updateMaintenance'])->name('maintenances.update');
        Route::get('/laporan', [AdminPagesController::class, 'reports'])->name('reports');
        Route::get('/pengaturan', [AdminPagesController::class, 'settings'])->name('settings');
    });
});
