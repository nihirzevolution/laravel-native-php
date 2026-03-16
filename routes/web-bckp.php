<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminShopController;
use App\Http\Controllers\AdminOwnerController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\OwnerShopController;
use App\Http\Controllers\UserShopController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('shops', ShopController::class);
    Route::resource('products', ProductController::class);

    Route::get('purchases', [PurchaseController::class, 'index'])->name('purchases.index');
    Route::get('purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
    Route::post('purchases', [PurchaseController::class, 'store'])->name('purchases.store');
});


Route::middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('admin/shops', AdminShopController::class);
    Route::resource('admin/owners', AdminOwnerController::class);
    Route::resource('admin/users', AdminUserController::class);
});

Route::middleware(['auth', 'role:owner'])->prefix('owner')->group(function () {
    Route::get('users', [OwnerShopController::class, 'users'])->name('owner.users.index');
    Route::get('users/add', [OwnerShopController::class, 'addUsersForm'])->name('owner.users.add');
    Route::post('users', [OwnerShopController::class, 'storeUsers'])->name('owner.users.store');
});

Route::middleware(['auth', 'role:user'])->prefix('user')->group(function () {
    Route::get('shops', [UserShopController::class, 'index'])->name('user.shops.index');
    Route::post('shops', [UserShopController::class, 'store'])->name('user.shops.store');
});
require __DIR__ . '/settings.php';
