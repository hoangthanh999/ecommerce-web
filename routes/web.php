<?php

use App\Http\Controllers\admin\Brand2Controller;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\Category2Controller;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\Product2Controller;
use App\Http\Controllers\admin\CustomerController;
use App\Http\Controllers\admin\OrderController;

use App\Http\Controllers\Client\ProductDetailController;
use App\Http\Controllers\Client\ProductController;
use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\CategoryController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\Client\HomeController;
use Illuminate\Support\Facades\Route;
#hoangthanhhong
#cart
// routes/web.php

// Hiển thị cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

// Thao tác trên cart
Route::post('/cart/add/{id}',    [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Checkout (không yêu cầu login)
Route::get('/checkout',          [CartController::class, 'index'])->name('cart.checkout.form');
Route::post('/checkout',         [CartController::class, 'checkout'])->name('cart.checkout');
##
Route::get('/search', [ProductController::class, 'search'])->name('client.search');

Route::get('/site', [HomeController::class, 'index'])->name('client.home');
Route::get('/', [HomeController::class, 'index'])->name('client.home');
Route::get('/admin/login', [UserController::class, 'login'])->name('ad.login');
Route::get('/admin/login1', [UserController::class, 'login'])->name('login');
Route::post('/admin/login', [UserController::class, 'loginpost'])->name('ad.loginpost');
// ==== ADMIN - CÁC ROUTE CẦN LOGIN MỚI ĐƯỢC TRUY CẬP ====
Route::prefix('admin')->middleware('auth')->group(function () {
    // ==== DASHBOARD ====
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('ad.dashboard');
    // ==== USERS ====
    Route::prefix('ad')->group(function () {
        Route::post('/logout', [UserController::class, 'logout'])->name('logout');
    });
});
// web.php
Route::resource('admin/orders', OrderController::class);
Route::resource('admin/customers', CustomerController::class);

Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::middleware('auth', 'admin')->group(function () {
    Route::prefix('admin')->group(function () {
        Route::resource('customers', CustomerController::class)->names('admin.customers');
        Route::resource('orders', OrderController::class)->names('admin.orders');
        Route::resource('order-items', \App\Http\Controllers\Admin\OrderItemController::class)->names('admin.order-items');
        Route::get('/', [DashboardController::class, 'index'])->name('dashbroard');
        Route::get('/categories2', [Category2Controller::class, 'index'])->name('cate2.index');
        Route::get('/categories2/create', [Category2Controller::class, 'create'])->name('cate2.create');
        Route::post('/categories2/create', [Category2Controller::class, 'store'])->name('cate2.store');
        Route::get('/categories2/{id}/edit', [Category2Controller::class, 'edit'])->name('cate2.edit');
        Route::put('/categories2/{id}', [Category2Controller::class, 'update'])->name('cate2.update');
        Route::delete('/categories2/{id}/destroy', [Category2Controller::class, 'destroy'])->name('cate2.destroy');
        Route::get('/products/{perpage?}', [Product2Controller::class, 'index5'])->name('product2.index5');
        Route::get('/brands2', [Brand2Controller::class, 'index'])->name('brand2.index');
        Route::get('/brands2/create', [Brand2Controller::class, 'create'])->name('brand2.create');
        Route::post('/brands2/create', [Brand2Controller::class, 'store'])->name('brand2.store');
        Route::get('/brands2/{id}/edit', [Brand2Controller::class, 'edit'])->name('brand2.edit');
        Route::put('/brands2/{id}/update', [Brand2Controller::class, 'update'])->name('brand2.update');
        Route::delete('/brands2/{id}/delete', [Brand2Controller::class, 'delete'])->name('brand2.delete');
    });
    Route::prefix('admin/product2')->name('product2.')->group(function () {
        Route::get('/create', [Product2Controller::class, 'create'])->name('create');
        Route::post('/store', [Product2Controller::class, 'store'])->name('store');
        Route::get('/edit/{id}', [Product2Controller::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [Product2Controller::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [Product2Controller::class, 'delete'])->name('delete');
    });

    Route::post('/admin/users/{id}/reset-password', [UserController::class, 'resetPassword'])->name('admin.users.reset-password');
});
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::resource('banners', \App\Http\Controllers\Admin\BannerController::class)->names('admin.banners');
    Route::get('/users', [UserController::class, 'index'])->name('user.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('user.create');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}/update', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}/destroy', [UserController::class, 'destroy'])->name('users.destroy');
    // Nếu có thêm phần lưu người dùng:
    Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
});
Route::prefix('admin')->name('users1.')->group(function () {
    Route::post('users', [UserController::class, 'store'])->name('store');
    Route::get('users1/create', [UserController::class, 'create1'])->name('create');
});
Route::get('/change-password', [UserController::class, 'changePasswordForm'])->name('password.change.form');
Route::post('/change-password', [UserController::class, 'changePassword'])->name('password.change');
Route::get('/product/{id}', [ProductDetailController::class, 'show'])->name('product.detail');
Route::get('/category/{cateid}', [CategoryController::class, 'show'])
    ->name('client.category.show');
