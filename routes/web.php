<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\DistributionController;
use Illuminate\Support\Facades\Route;

// صفحة تسجيل الدخول (للمستخدم غير المسجل)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// صفحة الخروج
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// المجموعة المحمية (تحتاج تسجيل دخول)
Route::middleware('auth')->group(function () {
    
    // ===== لوحة التحكم =====
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });
    
    // ===== إدارة المخزون =====
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::get('/inventory/{id}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
    Route::put('/inventory/{id}', [InventoryController::class, 'update'])->name('inventory.update');
    Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])->name('inventory.destroy');
    Route::post('/inventory/type', [InventoryController::class, 'storeType'])->name('inventory.store-type');
    
    // ===== إدارة البقالات =====
    Route::get('/distributors', [DistributorController::class, 'index'])->name('distributors.index');
    Route::get('/distributors/create', [DistributorController::class, 'create'])->name('distributors.create');
    Route::post('/distributors', [DistributorController::class, 'store'])->name('distributors.store');
    Route::get('/distributors/{id}/edit', [DistributorController::class, 'edit'])->name('distributors.edit');
    Route::put('/distributors/{id}', [DistributorController::class, 'update'])->name('distributors.update');
    Route::delete('/distributors/{id}', [DistributorController::class, 'destroy'])->name('distributors.destroy');
    
    // ===== إحصائيات البقالات =====
    Route::get('/distributors/stats', [DistributorController::class, 'stats'])->name('distributors.stats');
    
    // ===== توزيع الكروت =====
    Route::get('/distribution/create', [DistributionController::class, 'create'])->name('distribution.create');
    Route::post('/distribution', [DistributionController::class, 'store'])->name('distribution.store');
    Route::get('/distribution/balances', [DistributionController::class, 'balances'])->name('distribution.balances');
    
    // ===== إدارة المبيعات =====
    Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/sales/receipt/{id}', [SaleController::class, 'receipt'])->name('sales.receipt');
    Route::get('/sales/print/{id}', [SaleController::class, 'print'])->name('sales.print');
    Route::get('/sales/report', [SaleController::class, 'report'])->name('sales.report');
    
    // ===== إدارة المدفوعات =====
    Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/payments/receipt/{id}', [PaymentController::class, 'receipt'])->name('payments.receipt');
    Route::get('/payments/print/{id}', [PaymentController::class, 'print'])->name('payments.print');
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/debts', [PaymentController::class, 'debts'])->name('payments.debts');
    
    // ===== نظام الاشتراكات =====
    Route::get('/subscriptions/create', [SubscriptionController::class, 'create'])->name('subscriptions.create');
    Route::post('/subscriptions', [SubscriptionController::class, 'store'])->name('subscriptions.store');
    Route::get('/subscriptions/receipt/{id}', [SubscriptionController::class, 'receipt'])->name('subscriptions.receipt');
    Route::get('/subscriptions/customers', [SubscriptionController::class, 'customers'])->name('subscriptions.customers');
    Route::get('/subscriptions/customers/create', [SubscriptionController::class, 'createCustomer'])->name('subscriptions.customers.create');
    Route::post('/subscriptions/customers', [SubscriptionController::class, 'storeCustomer'])->name('subscriptions.customers.store');
    Route::get('/subscriptions/customers/{id}/edit', [SubscriptionController::class, 'editCustomer'])->name('subscriptions.customers.edit');
    Route::put('/subscriptions/customers/{id}', [SubscriptionController::class, 'updateCustomer'])->name('subscriptions.customers.update');
    Route::delete('/subscriptions/customers/{id}', [SubscriptionController::class, 'deleteCustomer'])->name('subscriptions.customers.delete');
    Route::get('/subscriptions/report', [SubscriptionController::class, 'report'])->name('subscriptions.report');
    Route::get('/subscriptions/expired', [SubscriptionController::class, 'expired'])->name('subscriptions.expired');
    Route::get('/subscriptions/renew/{id}', [SubscriptionController::class, 'renew'])->name('subscriptions.renew');
    
    // ===== التقارير =====
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/debts', [ReportController::class, 'debts'])->name('reports.debts');
    Route::get('/reports/payments', [ReportController::class, 'payments'])->name('reports.payments');
    Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('/reports/profits', [ReportController::class, 'profits'])->name('reports.profits');
    Route::get('/reports/print-debts', [ReportController::class, 'printDebts'])->name('reports.print-debts');
    Route::get('/reports/print-payment/{id}', [ReportController::class, 'printPaymentReceipt'])->name('reports.print-payment');
});