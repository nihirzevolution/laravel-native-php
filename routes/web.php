<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ShopController;

// Admin Controllers
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminShopController;
use App\Http\Controllers\AdminOwnerController;
use App\Http\Controllers\AdminUserController;

// Owner Controllers
use App\Http\Controllers\OwnerShopController;
use App\Http\Controllers\OwnerProductController;
use App\Http\Controllers\OwnerPurchaseController;

// User Controllers
use App\Http\Controllers\UserShopController;
use App\Http\Controllers\UserPurchaseController;

// ----------------------
// Public Routes
// ----------------------
Route::view('/', 'welcome')->name('home');

// ----------------------
// Authenticated Routes
// ----------------------
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard for general authenticated users (optional)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // General Shop & Product CRUD (optional for admin/general)
    Route::resource('shops', ShopController::class);
    Route::resource('products', ProductController::class);

    // Purchases for authenticated users (if using generic PurchaseController)
    Route::get('purchases', [PurchaseController::class, 'index'])->name('purchases.index');
    Route::get('purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
    Route::post('purchases', [PurchaseController::class, 'store'])->name('purchases.store');

    // Quick Purchase (if implemented)
    Route::post('quick-purchase/{id}', [PurchaseController::class, 'quickPurchase'])->name('purchases.quick');
});

// ----------------------
// Admin Routes
// ----------------------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Admin Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Admin CRUD
    Route::resource('shops', AdminShopController::class);
    Route::resource('owners', AdminOwnerController::class);
    Route::resource('users', AdminUserController::class);

    // Optional: Admin-specific purchase management (if needed)
    Route::resource('purchases', PurchaseController::class);
});

// ----------------------
// Owner Routes
// ----------------------
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {

    // Owner Dashboard
    // Route::get('/dashboard', [OwnerShopController::class, 'dashboard'])->name('dashboard');
    Route::get('dashboard', [OwnerShopController::class, 'dashboard'])->name('dashboard');

    // Assign Users to Owner's Shop
    Route::get('users', [OwnerShopController::class, 'users'])->name('users.index');
    Route::get('users/add', [OwnerShopController::class, 'addUsersForm'])->name('users.add');
    Route::post('users', [OwnerShopController::class, 'storeUsers'])->name('users.store');
    // Route::get('users', [OwnerShopController::class, 'users'])->name('users.index');
    // Route::get('users/add', [OwnerShopController::class, 'addUsersForm'])->name('users.add');
    // Route::post('users', [OwnerShopController::class, 'storeUsers'])->name('users.store');

    // Owner Products (shop owner adds products for their shop)
    Route::get('products', [OwnerProductController::class, 'index'])->name('products.index');
    Route::get('products/create', [OwnerProductController::class, 'create'])->name('products.create');
    Route::post('products', [OwnerProductController::class, 'store'])->name('products.store');

    // Owner Purchases (add purchases on behalf of assigned users)
    Route::get('purchases', [OwnerPurchaseController::class, 'index'])->name('purchases.index');
    Route::get('purchases/create', [OwnerPurchaseController::class, 'create'])->name('purchases.create');
    Route::post('purchases', [OwnerPurchaseController::class, 'store'])->name('purchases.store');
});
// ----------------------
// User Routes
// ----------------------
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {

    // User Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // User selects shops they want to follow
    Route::get('shops', [UserShopController::class, 'index'])->name('shops.index');
    Route::post('shops', [UserShopController::class, 'store'])->name('shops.store');
    // User Purchases (add purchase for themselves, filtered by selected shops)
    Route::get('purchases', [UserPurchaseController::class, 'index'])->name('purchases.index');
    Route::get('purchases/create', [UserPurchaseController::class, 'create'])->name('purchases.create');
    Route::post('purchases', [UserPurchaseController::class, 'store'])->name('purchases.store');
});

Route::get('/shops/{shop}/products', function (\App\Models\Shop $shop) {
    return $shop->products()->select('id', 'product_name', 'price')->get();
});

// ----------------------
// Include Additional Settings
// ----------------------
require __DIR__ . '/settings.php';
