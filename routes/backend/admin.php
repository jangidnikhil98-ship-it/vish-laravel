<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\Auth\LoginController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\BuyerController;
use App\Http\Controllers\Backend\BuyerSupplierController;
use App\Http\Controllers\Backend\StaticPageController;


use App\Http\Controllers\Backend\FaqController;
use App\Http\Controllers\Backend\NewsController;
use App\Http\Controllers\Backend\InspirationController;
use App\Http\Controllers\Backend\EnquiryController;
use App\Http\Controllers\Backend\CommonController;
use App\Http\Controllers\Backend\ProductsController;
use App\Http\Controllers\Backend\OrdersController;
use App\Http\Controllers\Backend\TransactionController;
use App\Http\Controllers\Backend\SubscriptionController;
use App\Http\Controllers\Backend\DemoRequestController;
// Route::group([ "prefix" => "admin"], function(){
//     Route::get('/', [AdminController::class, 'index'])->name('admin.index');
//     Route::post('/update-password', [AdminController::class, 'updateChangePassword'])->name('admin.updatepassword');
//     Route::get('/change-password', [AdminController::class, 'changepassword'])->name('admin.changepassword');Route::get('/edit/{id}', [AdminController::class, 'edit'])->name('admin.edit');
//     Route::patch('/update', [AdminController::class, 'update'])->name('admin.update');
// });

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('auth.showLoginForm');
Route::post('/login-details', [LoginController::class, 'login'])->name('auth.login');
Route::get('/logout', [LoginController::class, 'logout'])->name('auth.logout');



Route::group(["middleware" => ["auth", "role:admin"]], function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/setting', [UserController::class, 'setting'])->name('setting');
    Route::post('/update-setting', [UserController::class, 'updateSetting'])->name('update-setting');
    Route::post('/update-password', [UserController::class, 'updatePassword'])->name('update-password');


    Route::prefix('users')->group(function () {
        Route::post('/status-update', [UserController::class, 'userStatusUpdate'])->name('update-status');
        Route::post('/email-verification-update', [UserController::class, 'userEmailVerificationUpdate'])->name('update-verification-status');
        Route::get('/search', [UserController::class, 'searchUser'])->name('user-search');
        Route::get('/buyer-supplier', [UserController::class, 'buyerSupplierList'])->name('buyer-supplier-list');
        Route::post('/buyer-supplier/update/{id}', [BuyerSupplierController::class, 'updateDetails'])->name('buyer-supplier-update');
        Route::get('/buyers', [UserController::class, 'buyersList'])->name('buyers-list');

        Route::get('/buyers/view/{id}', [BuyerController::class, 'buyerView'])->name('buyers.view');
        Route::get('/buyers/edit/{id}', [BuyerController::class, 'buyerEdit'])->name('buyers.edit');

        Route::post('/buyers/update/{id}', [BuyerController::class, 'updateDetails'])->name('buyers-update');
        Route::get('/buyers/{id}', [BuyerController::class, 'deleteUser'])->name('buyers.delete');
        Route::get('/suppliers', [UserController::class, 'suppliersList'])->name('suppliers-list');

        Route::get('/suppliers/view/{id}', [UserController::class, 'suppliersView'])->name('suppliers.view');
        Route::get('/suppliers/edit/{id}', [UserController::class, 'suppliersEdit'])->name('suppliers.edit');

        Route::post('/suppliers/update/{id}', [UserController::class, 'updateDetails'])->name('suppliers-update');
        Route::get('/suppliers/{id}', [UserController::class, 'deleteUser'])->name('suppliers.delete');
        Route::get('/buyer-supplier/view/{id}', [BuyerSupplierController::class, 'buyerSupplierView'])->name('user.buyerSupplierView');
        Route::get('/buyer-supplier/edit/{id}', [BuyerSupplierController::class, 'buyerSupplierEdit'])->name('user.buyerSupplierEdit');
        Route::get('/buyer-supplier/{id}', [BuyerSupplierController::class, 'buyerSupplierEdit'])->name('user.buyerSupplierdeleteUser');
    });


    //===================FAQ Routes================================
    Route::prefix('faqs')->group(function () {
        Route::get('/', [FaqController::class, 'index'])->name('faqs.index');
        Route::get('/create', [FaqController::class, 'create'])->name('faqs.create');
        Route::get('/view/{id}', [FaqController::class, 'view'])->name('faqs.view');
        Route::get('/edit/{id}', [FaqController::class, 'edit'])->name('faqs.edit');
        Route::post('/update/{id}', [FaqController::class, 'update'])->name('faqs.update');
        Route::post('/store', [FaqController::class, 'store'])->name('faqs.store');
        Route::get('/{id}', [FaqController::class, 'delete'])->name('faqs.delete');
    });

    Route::post('admin/change-status', [CommonController::class, 'changeStatus'])->name('common.changeStatus');
    //===================Enquiry Routes================================
    Route::prefix('enquiry')->group(function () {
        Route::get('/', [EnquiryController::class, 'index'])->name('enquiry.index');
        Route::get('/create', [EnquiryController::class, 'create'])->name('enquiry.create');
        Route::get('/view/{id}', [EnquiryController::class, 'view'])->name('enquiry.view');
        Route::get('/edit/{id}', [EnquiryController::class, 'edit'])->name('enquiry.edit');
        Route::post('/update/{id}', [EnquiryController::class, 'update'])->name('enquiry.update');
        Route::post('/store', [EnquiryController::class, 'store'])->name('enquiry.store');
        Route::get('/{id}', [EnquiryController::class, 'delete'])->name('enquiry.delete');
        Route::get('/search', [EnquiryController::class, 'searchFaq'])->name('enquiry.search');
        Route::post('/status-update', [EnquiryController::class, 'updateStatus'])->name('update.status');
    });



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

    Route::prefix('inspiration')->group(function () {
        Route::get('/', [InspirationController::class, 'index'])->name('inspiration.index');
        Route::get('/create', [InspirationController::class, 'create'])->name('inspiration.create');
        Route::get('/view/{id}', [InspirationController::class, 'view'])->name('inspiration.view');
        Route::get('/edit/{id}', [InspirationController::class, 'edit'])->name('inspiration.edit');
        Route::post('/update/{id}', [InspirationController::class, 'update'])->name('inspiration.update');
        Route::post('/store', [InspirationController::class, 'store'])->name('inspiration.store');
        Route::get('/{id}', [InspirationController::class, 'delete'])->name('inspiration.delete');
    });

    Route::prefix('inspiration')->group(function () {
        Route::get('/', [InspirationController::class, 'index'])->name('inspiration.index');
        Route::get('/create', [InspirationController::class, 'create'])->name('inspiration.create');
        Route::get('/view/{id}', [InspirationController::class, 'view'])->name('inspiration.view');
        Route::get('/edit/{id}', [InspirationController::class, 'edit'])->name('inspiration.edit');
        Route::post('/update/{id}', [InspirationController::class, 'update'])->name('inspiration.update');
        Route::post('/store', [InspirationController::class, 'store'])->name('inspiration.store');
        Route::get('/{id}', [InspirationController::class, 'delete'])->name('inspiration.delete');
    });


    Route::prefix('static-pages')->group(function () {
        Route::get('/', [StaticPageController::class, 'index'])->name('static-pages.index');
        Route::get('/create', [StaticPageController::class, 'create'])->name('static-pages.create');
        Route::get('/view/{id}', [StaticPageController::class, 'view'])->name('static-pages.view');
        Route::get('/edit/{id}', [StaticPageController::class, 'edit'])->name('static-pages.edit');
        Route::post('/update/{id}', [StaticPageController::class, 'update'])->name('static-pages.update');
        Route::post('/store', [StaticPageController::class, 'store'])->name('static-pages.store');
        Route::get('/{id}', [StaticPageController::class, 'delete'])->name('static-pages.delete');
    });

    //===================Produts Routes================================
    Route::prefix('products')->group(function () {
        Route::get('/', [ProductsController::class, 'index'])->name('products.index');
        Route::post('/change-status', [ProductsController::class, 'changeStatus'])->name('products.changeStatus');
        Route::get('/view/{id}', [ProductsController::class, 'view'])->name('products.view');
        Route::get('/delete/{id}', [ProductsController::class, 'deleteProduct'])->name('products.delete');
    });

    //===================Produts Routes================================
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

    //===================Subscription Routes================================
    Route::prefix('subscriptions')->group(function () {
        Route::get('/', [SubscriptionController::class, 'index'])->name('subscriptions.index');
        Route::get('/view/{id}', [SubscriptionController::class, 'view'])->name('subscriptions.view');
    });


     //===================Demo request routes================================
    Route::prefix('demo-request')->group(function () {
        Route::get('/', [DemoRequestController::class, 'index'])->name('demo-request.index');
        Route::get('/view/{id}', [DemoRequestController::class, 'view'])->name('demo-request.view'); 
        Route::get('/{id}', [DemoRequestController::class, 'delete'])->name('demo-request.delete');
        Route::get('/search', [EnquiryContDemoRequestControllerroller::class, 'searchFaq'])->name('demo-request.search');
        Route::post('/status-update', [DemoRequestController::class, 'updateStatus'])->name('update.status');
    });



});
