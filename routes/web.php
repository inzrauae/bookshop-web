<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TrackOrderController;
use Illuminate\Support\Facades\Route;

/* ---------- Storefront ---------- */
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/category/{category:slug}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/book/{book:slug}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/search/suggest', [ShopController::class, 'suggest'])->middleware('throttle:60,1')->name('shop.suggest');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{book:id}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{book:id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{book:id}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::get('/order/{order:order_number}/thank-you', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/track-order', [TrackOrderController::class, 'index'])->middleware('throttle:30,1')->name('track');

Route::get('/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::post('/contact', [PageController::class, 'sendContact'])->middleware('throttle:5,1')->name('pages.contact.send');
Route::get('/faq', [PageController::class, 'faq'])->name('pages.faq');
Route::get('/shipping-returns', [PageController::class, 'shipping'])->name('pages.shipping');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('pages.terms');
Route::post('/subscribe', [PageController::class, 'subscribe'])->middleware('throttle:5,1')->name('subscribe');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

/* ---------- Auth ---------- */
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:20,1');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

/* ---------- Customer account ---------- */
Route::middleware('auth')->prefix('account')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'index'])->name('index');
    Route::get('/orders/{order:order_number}', [AccountController::class, 'order'])->name('order');
    Route::post('/orders/{order:order_number}/cancel', [AccountController::class, 'cancelOrder'])->name('order.cancel');
    Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
    Route::put('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::put('/password', [AccountController::class, 'updatePassword'])->name('password');
    Route::get('/wishlist', [AccountController::class, 'wishlist'])->name('wishlist');
    Route::post('/wishlist/{book:id}', [AccountController::class, 'toggleWishlist'])->name('wishlist.toggle');
});

/* ---------- Admin ---------- */
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('books', Admin\BookController::class)->except('show')->parameters(['books' => 'book:id']);
    Route::resource('categories', Admin\CategoryController::class)->except('show')->parameters(['categories' => 'category:id']);
    Route::resource('posts', Admin\PostController::class)->except('show')->parameters(['posts' => 'post:id']);
    Route::resource('testimonials', Admin\TestimonialController::class)->except('show');

    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order:id}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order:id}/invoice', [Admin\OrderController::class, 'invoice'])->name('orders.invoice');
    Route::put('/orders/{order:id}', [Admin\OrderController::class, 'update'])->name('orders.update');

    Route::get('/customers', [Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{user}', [Admin\CustomerController::class, 'show'])->name('customers.show');
    Route::post('/customers/{user}/toggle-admin', [Admin\CustomerController::class, 'toggleAdmin'])->name('customers.toggle-admin');

    Route::get('/messages', [Admin\MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{message}', [Admin\MessageController::class, 'show'])->name('messages.show');
    Route::delete('/messages/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');

    Route::get('/subscribers', [Admin\SubscriberController::class, 'index'])->name('subscribers.index');
    Route::get('/subscribers/export', [Admin\SubscriberController::class, 'export'])->name('subscribers.export');
    Route::delete('/subscribers/{subscriber}', [Admin\SubscriberController::class, 'destroy'])->name('subscribers.destroy');

    Route::get('/settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');
});

/* ---------- One-time installer (cPanel without SSH) ---------- */
Route::get('/install', [InstallController::class, 'show'])->name('install');
Route::post('/install', [InstallController::class, 'run'])->middleware('throttle:10,1')->name('install.run');
