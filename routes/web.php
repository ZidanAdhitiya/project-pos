<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\CatalogController;
use App\Http\Controllers\Admin\ContactsController;
use App\Http\Controllers\Admin\SalesController;
use App\Http\Controllers\Admin\PurchasesController;
use App\Http\Controllers\Admin\CashController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\ReportsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    return view('dashboard.index');
})->name('home');

Route::get('/dashboard', function () {
    return redirect()->route('admin.users.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Redirect built-in register to external link (configurable via env)
Route::get('/register', function () {
    return redirect()->away(env('REGISTER_REDIRECT_URL', 'https://example.com/register'));
})->name('register');

// User Management (read-only, actions disabled). Protected by auth.
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserManagementController::class, 'index'])->name('index');
        Route::get('/create', [UserManagementController::class, 'create'])->name('create');
        Route::post('/', [UserManagementController::class, 'store'])->name('store');
        Route::get('/{user}', [UserManagementController::class, 'show'])->name('show');
        Route::get('/{user}/edit', [UserManagementController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserManagementController::class, 'update'])->name('update');
        Route::get('/{user}/roles', [UserManagementController::class, 'roles'])->name('roles');
        Route::put('/{user}/roles', [UserManagementController::class, 'updateRoles'])->name('roles.update');
        Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
    });

    // Stock Management (Opname & Adjustment)
    Route::prefix('stock')->name('stock.')->group(function () {
        Route::get('/', [StockController::class, 'index'])->name('index'); // opname form + recent
        Route::post('/', [StockController::class, 'store'])->name('store'); // save opname (+ optional adjust)
        Route::get('/opnames', [StockController::class, 'opnames'])->name('opnames'); // list all opnames
        Route::get('/opnames/{opname}', [StockController::class, 'show'])->name('show'); // show one opname
    });

    // Reports (Sales, Purchases, P&L, Logs)
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportsController::class, 'index'])->name('index');
        Route::get('/pdf', [ReportsController::class, 'pdf'])->name('pdf');
    });

    // Cash & Transactions
    Route::prefix('cash')->name('cash.')->group(function () {
        Route::get('/', [CashController::class, 'index'])->name('index');
        Route::post('/transactions', [CashController::class, 'store'])->name('transactions.store');
        Route::get('/transactions', [CashController::class, 'transactions'])->name('transactions');
        Route::get('/transactions/print', [CashController::class, 'print'])->name('transactions.print');
        Route::get('/transactions/pdf', [CashController::class, 'pdf'])->name('transactions.pdf');
    });

    // Sales (PoS)
    Route::prefix('sales')->name('sales.')->group(function () {
        Route::get('/', [SalesController::class, 'index'])->name('index'); // new sale form + latest list
        Route::post('/', [SalesController::class, 'store'])->name('store'); // create order with items
        Route::get('/transactions', [SalesController::class, 'transactions'])->name('transactions'); // list all
        Route::get('/{order}', [SalesController::class, 'show'])->name('show'); // detail
        Route::get('/{order}/print', [SalesController::class, 'print'])->name('print'); // print receipt
    });

    // Purchases
    Route::prefix('purchases')->name('purchases.')->group(function () {
        Route::get('/', [PurchasesController::class, 'index'])->name('index'); // new purchase + recent
        Route::post('/', [PurchasesController::class, 'store'])->name('store'); // create purchase with items
        Route::get('/transactions', [PurchasesController::class, 'transactions'])->name('transactions');
        Route::get('/{purchase}', [PurchasesController::class, 'show'])->name('show');
        Route::get('/{purchase}/print', [PurchasesController::class, 'print'])->name('print');
    });

    // Contacts: Customers & Suppliers single-page management
    Route::prefix('contacts')->name('contacts.')->group(function () {
        Route::get('/', [ContactsController::class, 'index'])->name('index');
        // Customers
        Route::post('/customers', [ContactsController::class, 'storeCustomer'])->name('customers.store');
        Route::put('/customers/{customer}', [ContactsController::class, 'updateCustomer'])->name('customers.update');
        Route::delete('/customers/{customer}', [ContactsController::class, 'destroyCustomer'])->name('customers.destroy');
        // Suppliers
        Route::post('/suppliers', [ContactsController::class, 'storeSupplier'])->name('suppliers.store');
        Route::put('/suppliers/{supplier}', [ContactsController::class, 'updateSupplier'])->name('suppliers.update');
        Route::delete('/suppliers/{supplier}', [ContactsController::class, 'destroySupplier'])->name('suppliers.destroy');
    });

    // Catalog: Products & Categories single-page management
    Route::prefix('catalog')->name('catalog.')->group(function () {
        Route::get('/', [CatalogController::class, 'index'])->name('index');
        // Categories
        Route::post('/categories', [CatalogController::class, 'storeCategory'])->name('categories.store');
        Route::put('/categories/{category}', [CatalogController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{category}', [CatalogController::class, 'destroyCategory'])->name('categories.destroy');
        // Products
        Route::post('/products', [CatalogController::class, 'storeProduct'])->name('products.store');
        Route::put('/products/{product}', [CatalogController::class, 'updateProduct'])->name('products.update');
        Route::delete('/products/{product}', [CatalogController::class, 'destroyProduct'])->name('products.destroy');
    });
});

require __DIR__.'/auth.php';
