<?php

use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// ---- All Authenticated Users: Read-only access ----
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Products (read)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    // Categories (read)
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

    // Brands (read)
    Route::get('/brands', [BrandController::class, 'index'])->name('brands.index');

    // Suppliers (read)
    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');

    // Transactions (read)
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/product/{product}', [TransactionController::class, 'byProduct'])->name('transactions.by-product');
});

// ---- Admin Gudang: Write operations only (CRUD + Stock) ----
Route::middleware(['auth', 'role:admin_gudang'])->group(function () {
    // Categories
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Brands
    Route::post('/brands', [BrandController::class, 'store'])->name('brands.store');
    Route::put('/brands/{brand}', [BrandController::class, 'update'])->name('brands.update');
    Route::delete('/brands/{brand}', [BrandController::class, 'destroy'])->name('brands.destroy');

    // Products
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Inventory (stock in/out/adjust)
    Route::post('/products/{product}/stock-in', [InventoryController::class, 'stockIn'])->name('inventory.stock-in');
    Route::post('/products/{product}/stock-out', [InventoryController::class, 'stockOut'])->name('inventory.stock-out');
    Route::post('/products/{product}/adjust', [InventoryController::class, 'adjust'])->name('inventory.adjust');

    // Suppliers
    Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
    Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
    Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');
});

// ---- Pemilik: Reports ----
Route::middleware(['auth', 'role:pemilik'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/stock', [ReportController::class, 'stockReport'])->name('reports.stock');
    Route::get('/reports/supplier', [ReportController::class, 'supplierReport'])->name('reports.supplier');
    Route::get('/reports/export', [ReportController::class, 'exportStock'])->name('reports.export');
});

require __DIR__ . '/auth.php';
