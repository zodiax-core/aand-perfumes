<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CatalogController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EngagementController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderTrackController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Storefront
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/search', fn () => redirect()->route('shop', request()->query()));
Route::get('/product/{slug}', [ShopController::class, 'show'])->name('product.show');
Route::post('/product/{slug}/review', [ShopController::class, 'submitReview'])->middleware(['role:customer,admin,store_manager', 'throttle:contact'])->name('product.review');

// Cart & Checkout
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::post('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::get('/checkout', [CartController::class, 'checkoutForm'])->name('checkout');
Route::post('/checkout', [CartController::class, 'placeOrder'])->middleware('throttle:checkout')->name('checkout.place');
Route::get('/order-success', [CartController::class, 'orderSuccess'])->name('order.success');

// Order tracking, Wishlist & Static Pages
Route::get('/track-order', [OrderTrackController::class, 'index'])->name('track.order');
Route::get('/wishlist', [WishlistController::class, 'index'])->middleware('role:customer,admin,store_manager')->name('wishlist');
Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');
Route::post('/contact', [PageController::class, 'submitContact'])->middleware('throttle:contact')->name('contact.submit');

// AJAX endpoints
Route::middleware('throttle:ajax')->group(function () {
    Route::post('/ajax/cart', [AjaxController::class, 'cart'])->name('ajax.cart');
    Route::post('/ajax/wishlist', [AjaxController::class, 'wishlist'])->name('ajax.wishlist');
    Route::post('/ajax/newsletter', [AjaxController::class, 'newsletter'])->name('ajax.newsletter');
});

// Customer Auth
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:auth')->name('login.post');
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:auth')->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);
Route::get('/forgot-password', [AuthController::class, 'forgotForm'])->name('password.forgot');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:auth')->name('password.forgot.post');
Route::get('/reset-password', [AuthController::class, 'resetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:auth')->name('password.reset.post');

// Customer Account
Route::prefix('account')->name('account.')->middleware('role:customer,admin,store_manager')->group(function () {
    Route::get('/', [AccountController::class, 'index'])->name('index');
    Route::get('/orders', [AccountController::class, 'orders'])->name('orders');
    Route::get('/orders/{orderNo}', [AccountController::class, 'showOrder'])->name('order.show');
    Route::post('/orders/{orderNo}/cancel', [AccountController::class, 'cancelOrder'])->name('order.cancel');
    Route::get('/addresses', [AccountController::class, 'addresses'])->name('addresses');
    Route::post('/addresses/save', [AccountController::class, 'saveAddress'])->name('addresses.save');
    Route::post('/addresses/delete', [AccountController::class, 'deleteAddress'])->name('addresses.delete');
    Route::post('/addresses/default', [AccountController::class, 'defaultAddress'])->name('addresses.default');
    Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
    Route::post('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::post('/password', [AccountController::class, 'updatePassword'])->name('password.update');
});

// Staff Login / Logout
Route::get('/admin/login', [AdminAuthController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->middleware('throttle:auth')->name('admin.login.post');
Route::get('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Store Manager Portal
Route::prefix('store')->name('store.')->middleware('role:store_manager')->group(function () {
    Route::get('/', [StoreController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [StoreController::class, 'orders'])->name('orders.index');
    Route::post('/orders', [StoreController::class, 'updateOrder'])->name('orders.update');
});

// Admin Panel
Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/assign', [AdminOrderController::class, 'assign'])->name('orders.assign');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{id}/assign', [AdminOrderController::class, 'assignFromOrder'])->name('orders.assign-one');
    Route::post('/orders/{id}/payment', [AdminOrderController::class, 'updatePayment'])->name('orders.payment');
    Route::get('/orders/{id}/invoice', [AdminOrderController::class, 'invoice'])->name('orders.invoice');

    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::post('/products/toggle', [AdminProductController::class, 'toggle'])->name('products.toggle');
    Route::post('/products/delete', [AdminProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/products/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::post('/products/save', [AdminProductController::class, 'save'])->name('products.save');

    Route::get('/categories', [CatalogController::class, 'categories'])->name('categories.index');
    Route::post('/categories/save', [CatalogController::class, 'saveCategory'])->name('categories.save');
    Route::post('/categories/delete', [CatalogController::class, 'deleteCategory'])->name('categories.delete');

    Route::get('/inventory', [CatalogController::class, 'inventory'])->name('inventory.index');
    Route::post('/inventory/adjust', [CatalogController::class, 'adjustInventory'])->name('inventory.adjust');
    Route::get('/inventory/log', [CatalogController::class, 'inventoryLog'])->name('inventory.log');

    Route::get('/coupons', [CatalogController::class, 'coupons'])->name('coupons.index');
    Route::post('/coupons/save', [CatalogController::class, 'saveCoupon'])->name('coupons.save');
    Route::post('/coupons/delete', [CatalogController::class, 'deleteCoupon'])->name('coupons.delete');

    Route::get('/banners', [CatalogController::class, 'banners'])->name('banners.index');
    Route::post('/banners/save', [CatalogController::class, 'saveBanner'])->name('banners.save');
    Route::post('/banners/delete', [CatalogController::class, 'deleteBanner'])->name('banners.delete');

    Route::get('/customers', [EngagementController::class, 'customers'])->name('customers.index');
    Route::post('/customers/toggle', [EngagementController::class, 'toggleCustomer'])->name('customers.toggle');
    Route::get('/customers/{id}', [EngagementController::class, 'showCustomer'])->name('customers.show');

    Route::get('/reviews', [EngagementController::class, 'reviews'])->name('reviews.index');
    Route::post('/reviews/approve', [EngagementController::class, 'approveReview'])->name('reviews.approve');
    Route::post('/reviews/delete', [EngagementController::class, 'deleteReview'])->name('reviews.delete');

    Route::get('/messages', [EngagementController::class, 'messages'])->name('messages.index');
    Route::post('/messages/read', [EngagementController::class, 'toggleMessageRead'])->name('messages.read');
    Route::post('/messages/delete', [EngagementController::class, 'deleteMessage'])->name('messages.delete');

    Route::get('/pages', [EngagementController::class, 'pages'])->name('pages.index');
    Route::post('/pages/save', [EngagementController::class, 'savePage'])->name('pages.save');

    Route::get('/store-managers', [EngagementController::class, 'storeManagers'])->name('store-managers.index');
    Route::post('/store-managers/add', [EngagementController::class, 'addStoreManager'])->name('store-managers.add');
    Route::post('/store-managers/toggle', [EngagementController::class, 'toggleStoreManager'])->name('store-managers.toggle');
    Route::post('/store-managers/password', [EngagementController::class, 'resetStoreManagerPassword'])->name('store-managers.password');
    Route::post('/store-managers/delete', [EngagementController::class, 'deleteStoreManager'])->name('store-managers.delete');

    Route::get('/reports', [ReportController::class, 'reports'])->name('reports.index');
    Route::get('/settings', [ReportController::class, 'settings'])->name('settings.index');
    Route::post('/settings', [ReportController::class, 'saveSettings'])->name('settings.save');
    Route::post('/settings/password', [ReportController::class, 'updatePassword'])->name('settings.password');
});
