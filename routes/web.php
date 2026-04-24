<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PlankController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\FinanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('planks', PlankController::class)
    ->middleware(['auth']);

Route::get('/production', [ProductionController::class, 'index'])
    ->middleware(['auth'])
    ->name('production.index');

Route::post('/production', [ProductionController::class, 'store'])
    ->middleware(['auth'])
    ->name('production.store');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::get('/invoices/report', [InvoiceController::class, 'report'])
    ->middleware(['auth'])
    ->name('invoices.report');

Route::resource('invoices', InvoiceController::class)
    ->middleware(['auth']);

// Finance Dashboard Routes
Route::prefix('finance')->middleware(['auth'])->group(function () {
    Route::get('/', [FinanceController::class, 'index'])->name('finance.index');
    Route::post('/expenses', [FinanceController::class, 'storeExpense'])->name('finance.expenses.store');
    Route::delete('/expenses/{id}', [FinanceController::class, 'destroyExpense'])->name('finance.expenses.destroy');
    Route::get('/report', [FinanceController::class, 'report'])->name('finance.report');
});
    

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
