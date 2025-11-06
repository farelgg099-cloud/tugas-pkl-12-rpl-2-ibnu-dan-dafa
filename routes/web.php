<?php
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/keuangan', [TransactionController::class, 'finance'])->name('finance.index');
Route::get('/keuangan', [FinanceController::class, 'index'])->name('finance.index');
Route::resource('suppliers', SupplierController::class);
Route::get('/', [TransactionController::class, 'dashboard'])->name('dashboard'); // kita buat dashboard
Route::resource('products', ProductController::class);
Route::resource('transactions', TransactionController::class);
