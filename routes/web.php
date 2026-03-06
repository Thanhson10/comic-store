<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComicController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
// Public Routes
Route::get('/', function () {
    if (auth()->check() && auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return app(HomeController::class)->index();
})->name('home');

Route::get('/search', [HomeController::class, 'search'])->name('home.search');

// Product detail
Route::get('/truyen/{comic}/{slug?}', [ComicController::class, 'show'])->name('comics.show');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index')->middleware('auth');
Route::delete('/wishlist/{id}', [WishlistController::class, 'destroy'])->name('wishlist.destroy')->middleware('auth');
Route::post('/comic/add', [ComicController::class, 'addToCart'])->middleware('auth')->name('comic.add');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show')->middleware('auth');
Route::post('/orders/{order}/reorder', [OrderController::class, 'reorder'])->name('orders.reorder')->middleware('auth');

// Account Routes
Route::middleware(['auth'])->group(function () {
    Route::controller(AccountController::class)->prefix('account')->name('account.')->group(function () {
        Route::get('/', 'show')->name('show');
        Route::get('/edit', 'edit')->name('edit');
        Route::put('/update', 'update')->name('update');
        Route::get('/change-password', 'showChangePasswordForm')->name('change-password');
        Route::post('/change-password', 'changePassword');
        Route::get('/addresses', 'showAddresses')->name('addresses');
        // Địa chỉ
        Route::get('/addresses', 'showAddresses')->name('addresses');
        Route::post('/addresses', 'storeAddress')->name('addresses.store');
        Route::put('/addresses/{address}', 'updateAddress')->name('addresses.update');
        Route::delete('/addresses/{address}', 'destroyAddress')->name('addresses.destroy');
    });
    //Wishlist
    Route::post('/wishlist/move-to-cart', [WishlistController::class, 'moveToCart'])->name('wishlist.moveToCart');
    // Cart
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    //Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'placeOrder'])
        ->name('checkout.placeOrder');
    //Đơn hàng
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('dashboard');
    
    // Comics
    Route::resource('comics', \App\Http\Controllers\Admin\ComicController::class);
    Route::post('/comics/{comic}/assign-discount', [\App\Http\Controllers\Admin\ComicController::class, 'assignDiscount'])->name('comics.assign-discount');
    
    // Authors
    Route::resource('authors', \App\Http\Controllers\Admin\AuthorController::class);
    
    // Publishers
    Route::resource('publishers', \App\Http\Controllers\Admin\PublisherController::class);
    
    // Categories
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    
    // Discounts
    Route::resource('discounts', \App\Http\Controllers\Admin\DiscountController::class);
    Route::get('/discounts/{discount}/assign', [\App\Http\Controllers\Admin\DiscountController::class, 'showAssign'])->name('discounts.assign');
    Route::post('/discounts/{discount}/assign', [\App\Http\Controllers\Admin\DiscountController::class, 'assignToComics'])->name('discounts.assign-to-comics');
    Route::delete('/comics/{comic}/remove-discount', [\App\Http\Controllers\Admin\ComicController::class, 'removeDiscount'])->name('comics.remove-discount');
    
    // Orders
    Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class);
    Route::post('/orders/{order}/cancel', [\App\Http\Controllers\Admin\OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/confirm', [\App\Http\Controllers\Admin\OrderController::class, 'confirm'])->name('orders.confirm');
    // Users
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);

    // Customers
    Route::get('/customers', [\App\Http\Controllers\Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [\App\Http\Controllers\Admin\CustomerController::class, 'show'])->name('customers.show');
});