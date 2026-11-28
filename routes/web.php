<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('daily-transactions')->group(function () {
        Route::get('/', [TransactionController::class, 'index'])->name('daily-transactions');
        Route::post('/storeIncome', [TransactionController::class, 'storeIncome'])->name('transactions.income.store');
        Route::post('/storeExpense', [TransactionController::class, 'storeExpense'])->name('transactions.expense.store');
        Route::get('/get-package-price/{package}', [TransactionController::class, 'getPackagePrice'])->name('transactions.get-package-price');
        Route::put('/update/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
        Route::delete('/destroy/{transaction}', [TransactionController::class, 'destroy'])->name('daily-transactions.destroy');
    });
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/journal', [JournalController::class, 'index'])->name('journal');

    Route::prefix('package')->group(function () {
        Route::get('/', [PackageController::class, 'index'])->name('package');
        Route::post('/store', [PackageController::class, 'store'])->name('package.store');
        Route::put('/update/{package}', [PackageController::class, 'update'])->name('package.update');
        Route::delete('/destroy/{package}', [PackageController::class, 'destroy'])->name('package.destroy');
    });

    Route::prefix('item')->group(function () {
        Route::get('/', [ItemController::class, 'index'])->name('item');
        Route::post('/store', [ItemController::class, 'store'])->name('item.store');
        Route::put('/update/{item}', [ItemController::class, 'update'])->name('item.update');
        Route::delete('/destroy/{item}', [ItemController::class, 'destroy'])->name('item.destroy');
    });

    Route::prefix('employee')->group(function () {
        Route::get('/', [EmployeeController::class, 'index'])->name('employee');
        Route::post('/store', [EmployeeController::class, 'store'])->name('employee.store');
        Route::put('/update/{employee}', [EmployeeController::class, 'update'])->name('employee.update');
        Route::delete('/destroy/{employee}', [EmployeeController::class, 'destroy'])->name('employee.destroy');
    });
});

require __DIR__.'/auth.php';
