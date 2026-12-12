<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SmartController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [SmartController::class, 'dashboard'])->name('dashboard');
    Route::get('/products', [SmartController::class, 'products'])->name('products');
    Route::post('/products', [SmartController::class, 'productStore'])->name('products.store');
    Route::delete('/products/{id}', [SmartController::class, 'productDelete'])->name('products.delete');
    Route::get('/stock', [SmartController::class, 'stock'])->name('stock');
    Route::post('/stock/move', [SmartController::class, 'stockMove'])->name('stock.move');
    Route::get('/sales', [SmartController::class, 'sales'])->name('sales');
    Route::post('/sales', [SmartController::class, 'saleStore'])->name('sales.store');
    Route::get('/customers', [SmartController::class, 'customers'])->name('customers');
    Route::post('/customers', [SmartController::class, 'customerStore'])->name('customers.store');
    Route::post('/customers/{id}/pay', [SmartController::class, 'customerPay'])->name('customers.pay');
    Route::get('/expenses', [SmartController::class, 'expenses'])->name('expenses');
    Route::post('/expenses', [SmartController::class, 'expenseStore'])->name('expenses.store');
    Route::get('/settings', [SmartController::class, 'settings'])->name('settings');
    Route::post('/settings', [SmartController::class, 'settingsStore'])->name('settings.store');
    Route::get('/reports', [SmartController::class, 'reports'])->name('reports');
});
