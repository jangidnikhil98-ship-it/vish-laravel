<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\Auth\LoginController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\NewsController;
use App\Http\Controllers\Backend\CommonController;
use App\Http\Controllers\Backend\ProductsController;
use App\Http\Controllers\Backend\OrdersController;
use App\Http\Controllers\Backend\TransactionController;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('auth.showLoginForm');
Route::post('/login-details', [LoginController::class, 'login'])->name('auth.login');
Route::get('/logout', [LoginController::class, 'logout'])->name('auth.logout');



Route::group(["middleware" => ["auth", "role:admin"]], function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/setting', [UserController::class, 'setting'])->name('setting');
    Route::post('/update-setting', [UserController::class, 'updateSetting'])->name('update-setting');
    Route::post('/update-password', [UserController::class, 'updatePassword'])->name('update-password');

    Route::prefix('users')->group(function () {
        Route::get('/index', [UserController::class, 'index'])->name('user.index');
        Route::get('/view/{id}', [UserController::class, 'view'])->name('user.view');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
        Route::post('/update/{id}', [UserController::class, 'updateDetails'])->name('user.updateDetails');
        Route::get('delete/{id}', [UserController::class, 'delete'])->name('user.delete');
    });

    Route::post('admin/change-status', [CommonController::class, 'changeStatus'])->name('common.changeStatus');
    //===================News Routes================================
    Route::prefix('news')->group(function () {
        Route::get('/', [NewsController::class, 'index'])->name('news.index');
        Route::get('/create', [NewsController::class, 'create'])->name('news.create');
        Route::get('/view/{id}', [NewsController::class, 'view'])->name('news.view');
        Route::get('/edit/{id}', [NewsController::class, 'edit'])->name('news.edit');
        Route::post('/update/{id}', [NewsController::class, 'update'])->name('news.update');
        Route::post('/store', [NewsController::class, 'store'])->name('news.store');
        Route::get('/{id}', [NewsController::class, 'delete'])->name('news.delete');
        Route::get('/search', [NewsController::class, 'searchNews'])->name('news.searchNews');
    });

    //===================Produts Routes================================
    Route::prefix('products')->group(function () {
        Route::get('/', [ProductsController::class, 'index'])->name('products.index');
        Route::post('/change-status', [ProductsController::class, 'changeStatus'])->name('products.changeStatus');
        Route::get('/view/{id}', [ProductsController::class, 'view'])->name('products.view');
        Route::get('/delete/{id}', [ProductsController::class, 'deleteProduct'])->name('products.delete');
        Route::get('/edit/{id}', [ProductsController::class, 'editProduct'])->name('products.editProduct');
        Route::get('/add-Product', [ProductsController::class, 'addProduct'])->name('products.addProduct');
        Route::post('/product-update/{id}', [ProductsController::class, 'update'])->name('products.update');
        Route::post('/product-store', [ProductsController::class, 'store'])->name('products.store');
    });

    //===================orders Routes================================
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrdersController::class, 'index'])->name('orders.index');
        Route::post('/change-status', [OrdersController::class, 'changeStatus'])->name('orders.changeStatus');
        Route::get('/view/{id}', [OrdersController::class, 'view'])->name('orders.view');
        Route::get('/delete/{id}', [OrdersController::class, 'deleteProduct'])->name('orders.delete');
    });

    //===================Transaction Routes================================
    Route::prefix('transactions')->group(function () {
        Route::get('/', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/view/{id}', [TransactionController::class, 'view'])->name('transactions.view');
    });

});
