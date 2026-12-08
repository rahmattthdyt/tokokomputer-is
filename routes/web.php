<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Manajemen Produk
    Route::get('/products', [ProductController::class, 'index'])
        ->middleware('permission:produk.view')->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])
        ->middleware('permission:produk.create')->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])
        ->middleware('permission:produk.create')->name('products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])
        ->middleware('permission:produk.view')->name('products.show');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
        ->middleware('permission:produk.update')->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])
        ->middleware('permission:produk.update')->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->middleware('permission:produk.delete')->name('products.destroy');

    // Kategori Produk
    Route::get('/categories', [CategoryController::class, 'index'])
        ->middleware('permission:kategori.view')->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])
        ->middleware('permission:kategori.create')->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])
        ->middleware('permission:kategori.create')->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])
        ->middleware('permission:kategori.update')->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])
        ->middleware('permission:kategori.update')->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
        ->middleware('permission:kategori.delete')->name('categories.destroy');

    // Supplier
    Route::get('/suppliers', [SupplierController::class, 'index'])
        ->middleware('permission:supplier.view')->name('suppliers.index');
    Route::get('/suppliers/create', [SupplierController::class, 'create'])
        ->middleware('permission:supplier.create')->name('suppliers.create');
    Route::post('/suppliers', [SupplierController::class, 'store'])
        ->middleware('permission:supplier.create')->name('suppliers.store');
    Route::get('/suppliers/{supplier}/edit', [SupplierController::class, 'edit'])
        ->middleware('permission:supplier.update')->name('suppliers.edit');
    Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])
        ->middleware('permission:supplier.update')->name('suppliers.update');
    Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])
        ->middleware('permission:supplier.delete')->name('suppliers.destroy');

    // Pelanggan
    Route::get('/customers', [CustomerController::class, 'index'])
        ->middleware('permission:penjualan.view')->name('customers.index');
    Route::post('/customers', [CustomerController::class, 'store'])
        ->middleware('permission:penjualan.create')->name('customers.store');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])
        ->middleware('permission:penjualan.create|penjualan.update')->name('customers.update');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])
        ->middleware('permission:penjualan.delete')->name('customers.destroy');

    // Transaksi Penjualan & Invoice PDF
    Route::get('/sales', [SaleController::class, 'index'])
        ->middleware('permission:penjualan.view')->name('sales.index');
    Route::get('/sales/create', [SaleController::class, 'create'])
        ->middleware('permission:penjualan.create')->name('sales.create');
    Route::post('/sales', [SaleController::class, 'store'])
        ->middleware('permission:penjualan.create')->name('sales.store');
    Route::get('/sales/{sale}', [SaleController::class, 'show'])
        ->middleware('permission:penjualan.view')->name('sales.show');
    Route::get('/sales/{sale}/invoice', [SaleController::class, 'invoicePdf'])
        ->middleware('permission:penjualan.view')->name('sales.invoice');
    Route::get('/sales/{sale}/edit', [SaleController::class, 'edit'])
        ->middleware('permission:penjualan.update')->name('sales.edit');
    Route::put('/sales/{sale}', [SaleController::class, 'update'])
        ->middleware('permission:penjualan.update')->name('sales.update');
    Route::delete('/sales/{sale}', [SaleController::class, 'destroy'])
        ->middleware('permission:penjualan.delete')->name('sales.destroy');

    // Pembelian (Barang Masuk)
    Route::get('/purchases', [PurchaseController::class, 'index'])
        ->middleware('permission:pembelian.view')->name('purchases.index');
    Route::get('/purchases/create', [PurchaseController::class, 'create'])
        ->middleware('permission:pembelian.create')->name('purchases.create');
    Route::post('/purchases', [PurchaseController::class, 'store'])
        ->middleware('permission:pembelian.create')->name('purchases.store');
    Route::get('/purchases/{purchase}', [PurchaseController::class, 'show'])
        ->middleware('permission:pembelian.view')->name('purchases.show');
    Route::get('/purchases/{purchase}/edit', [PurchaseController::class, 'edit'])
        ->middleware('permission:pembelian.update')->name('purchases.edit');
    Route::put('/purchases/{purchase}', [PurchaseController::class, 'update'])
        ->middleware('permission:pembelian.update')->name('purchases.update');
    Route::delete('/purchases/{purchase}', [PurchaseController::class, 'destroy'])
        ->middleware('permission:pembelian.delete')->name('purchases.destroy');

    // Manajemen User
    Route::get('/users', [UserController::class, 'index'])
        ->middleware('permission:user.view')->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])
        ->middleware('permission:user.create')->name('users.create');
    Route::post('/users', [UserController::class, 'store'])
        ->middleware('permission:user.create')->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])
        ->middleware('permission:user.update')->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])
        ->middleware('permission:user.update')->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->middleware('permission:user.delete')->name('users.destroy');

    // Manajemen Role & Permission
    Route::get('/roles', [RoleController::class, 'index'])
        ->middleware('permission:role.view')->name('roles.index');
    Route::get('/roles/create', [RoleController::class, 'create'])
        ->middleware('permission:role.create')->name('roles.create');
    Route::post('/roles', [RoleController::class, 'store'])
        ->middleware('permission:role.create')->name('roles.store');
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])
        ->middleware('permission:role.update')->name('roles.edit');
    Route::put('/roles/{role}', [RoleController::class, 'update'])
        ->middleware('permission:role.update')->name('roles.update');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
        ->middleware('permission:role.delete')->name('roles.destroy');

    // Laporan & PDF
    Route::get('/reports', [ReportController::class, 'index'])
        ->middleware('permission:laporan.penjualan|laporan.stok')->name('reports.index');
    Route::get('/reports/sales', [ReportController::class, 'sales'])
        ->middleware('permission:laporan.penjualan')->name('reports.sales');
    Route::get('/reports/sales/pdf', [ReportController::class, 'salesPdf'])
        ->middleware('permission:laporan.penjualan')->name('reports.sales.pdf');
    Route::get('/reports/stock', [ReportController::class, 'stock'])
        ->middleware('permission:laporan.stok')->name('reports.stock');
    Route::get('/reports/stock/pdf', [ReportController::class, 'stockPdf'])
        ->middleware('permission:laporan.stok')->name('reports.stock.pdf');
});

require __DIR__.'/auth.php';
