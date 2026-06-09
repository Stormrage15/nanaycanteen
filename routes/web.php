<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CashSaleController;
use App\Http\Controllers\CreditSaleController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Customers
    Route::resource('customers', CustomerController::class);
    
    // Products
    Route::resource('products', ProductController::class);
    
    // Cash Sales
    Route::prefix('cash-sales')->name('cash-sales.')->group(function () {
        Route::get('/', [CashSaleController::class, 'index'])->name('index');
        Route::get('/create', [CashSaleController::class, 'create'])->name('create');
        Route::post('/', [CashSaleController::class, 'store'])->name('store');
        Route::get('/{cashSale}', [CashSaleController::class, 'show'])->name('show');
        Route::delete('/{cashSale}', [CashSaleController::class, 'destroy'])->name('destroy');
    });
    
    // Credit Sales
    Route::prefix('credit-sales')->name('credit-sales.')->group(function () {
        Route::get('/', [CreditSaleController::class, 'index'])->name('index');
        Route::get('/create', [CreditSaleController::class, 'create'])->name('create');
        Route::post('/', [CreditSaleController::class, 'store'])->name('store');
        Route::get('/{creditSale}', [CreditSaleController::class, 'show'])->name('show');
        Route::delete('/{creditSale}', [CreditSaleController::class, 'destroy'])->name('destroy');
        Route::get('/customer/{customer}/info', [CreditSaleController::class, 'getCustomerInfo'])->name('get-customer-info');
    });
    
    // Payments
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/', [PaymentController::class, 'index'])->name('index');
        Route::get('/create', [PaymentController::class, 'create'])->name('create');
        Route::post('/', [PaymentController::class, 'store'])->name('store');
        Route::get('/{payment}/receipt', [PaymentController::class, 'receipt'])->name('receipt');
        Route::get('/credit-sale/{creditSale}/details', [PaymentController::class, 'getCreditSaleDetails'])->name('get-credit-sale-details');
    });
    
    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/daily-sales', [ReportController::class, 'dailySales'])->name('daily-sales');
        Route::get('/outstanding-utang', [ReportController::class, 'outstandingUtang'])->name('outstanding-utang');
        Route::get('/aging-report', [ReportController::class, 'agingReport'])->name('aging-report');
        Route::get('/profit-report', [ReportController::class, 'profitReport'])->name('profit-report');
        Route::get('/collection-report', [ReportController::class, 'collectionReport'])->name('collection-report');
        Route::get('/customer/{customer}/statement', [ReportController::class, 'customerStatement'])->name('customer-statement');
    });
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';