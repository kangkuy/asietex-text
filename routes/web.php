<?php

use App\Http\Controllers\admin\AuditController;
use App\Http\Controllers\admin\BudgetController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\LocalizationController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\SubmissionController;
use App\Http\Controllers\admin\TransactionController;
use App\Http\Controllers\auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, 'index'])->middleware('guest');

Route::group(['prefix' => 'auth', 'middleware' => 'guest'], function () {
    Route::get('login', [LoginController::class, 'index'])->name('login');
    Route::post('login', [LoginController::class, 'authenticate']);
});

Route::group(['middleware' => 'auth'], function () {
    Route::get('logout', [LoginController::class, 'logout'])->name('logout');
    

    Route::group(['prefix' => 'dashboard'], function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    });
    
    Route::group(['prefix' => 'product', 'middleware' => 'can:read product'], function(){
        Route::get('/', [ProductController::class, 'index'])->name('product.index');
        Route::get('data', [ProductController::class, 'data'])->name('product.data');
        Route::get('create', [ProductController::class, 'create'])->name('product.create');
        Route::get('edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
        Route::delete('destroy/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
        Route::put('update/{id}', [ProductController::class, 'update'])->name('product.update');
        Route::post('store', [ProductController::class, 'store'])->name('product.store');
    });

    Route::group(['prefix' => 'transaction', 'middleware' => 'can:read transaction'], function(){
        Route::get('/', [TransactionController::class, 'index'])->name('transaction.index');
        Route::get('data', [TransactionController::class, 'data'])->name('transaction.data');
        Route::get('create', [TransactionController::class, 'create'])->name('transaction.create');
        Route::get('edit/{id}', [TransactionController::class, 'edit'])->name('transaction.edit');
        Route::delete('destroy/{id}', [TransactionController::class, 'destroy'])->name('transaction.destroy');
        Route::put('update/{id}', [TransactionController::class, 'update'])->name('transaction.update');
        Route::post('store', [TransactionController::class, 'store'])->name('transaction.store');
    });

    Route::group(['prefix' => 'settings'], function(){
        Route::get('language/{lang}', [LocalizationController::class, 'language'])->name('settings.language');
        Route::get('theme', [LocalizationController::class, 'theme'])->name('settings.theme');
    });
});
