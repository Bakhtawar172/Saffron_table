<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\KitchenController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderDeskController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SweetsController;
use App\Http\Middleware\Honeypot;
use App\Http\Middleware\OpsAuth;
use App\Http\Middleware\OpsBoot;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/menu', [MenuController::class, 'index']);

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register'])->middleware(['throttle:5,1,register', Honeypot::class]);
Route::get('/logout', [AuthController::class, 'logout']);
Route::get('/google-login', [GoogleController::class, 'redirect']);
Route::get('/google-callback', [GoogleController::class, 'callback']);
Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart/add', [CartController::class, 'add']);
Route::post('/cart/update', [CartController::class, 'update']);
Route::post('/cart/order', [CartController::class, 'order']);
Route::get('/my-orders', [OrdersController::class, 'index']);
Route::get('/item/{id}', [ItemController::class, 'show'])->whereNumber('id');
Route::post('/item/{id}/review', [ItemController::class, 'review'])->whereNumber('id')->middleware('throttle:5,1,review');
Route::get('/locations', [PagesController::class, 'locations']);
Route::get('/reserve', [PagesController::class, 'reserve']);
Route::post('/reserve', [PagesController::class, 'reserveStore'])->middleware(['throttle:5,1,reserve', Honeypot::class]);
Route::get('/contact', [PagesController::class, 'contact']);
Route::post('/contact', [PagesController::class, 'contactStore'])->middleware(['throttle:5,1,contact', Honeypot::class]);
Route::get('/terms', [PagesController::class, 'terms']);
Route::view('/privacy', 'privacy', ['title' => 'Privacy Policy']);
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap']);
Route::get('/robots.txt', [SitemapController::class, 'robots']);
Route::get('/sweets', [SweetsController::class, 'index']);
Route::get('/sweets/cart', [SweetsController::class, 'cart']);
Route::post('/sweets/cart/add', [SweetsController::class, 'add']);
Route::post('/sweets/cart/set', [SweetsController::class, 'set']);
Route::post('/sweets/cart/del', [SweetsController::class, 'del']);
Route::post('/sweets/cart/order', [SweetsController::class, 'order']);
Route::get('/pay/{id}', [PaymentController::class, 'show'])->whereNumber('id');
Route::post('/pay/{id}', [PaymentController::class, 'submit'])->whereNumber('id');

// ---------- Staff panels ----------
Route::middleware(OpsBoot::class)->group(function () {
Route::get('/admin/login', [AdminController::class, 'loginForm']);
Route::post('/admin/login', [AdminController::class, 'login'])->middleware('throttle:10,1');
Route::get('/admin/logout', [AdminController::class, 'logout']);
Route::middleware(OpsAuth::class.':admin')->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard']);
    Route::get('/admin/crud', [AdminController::class, 'crud']);
    Route::post('/admin/crud', [AdminController::class, 'crudSave']);
    Route::get('/admin/inbox', [AdminController::class, 'inbox']);
    Route::post('/admin/inbox', [AdminController::class, 'inboxPost']);
    Route::get('/admin/late-report', [AdminController::class, 'lateReport']);
    Route::get('/admin/staff', [AdminController::class, 'staff']);
    Route::post('/admin/staff', [AdminController::class, 'staffPost']);
    Route::get('/admin/content', [AdminController::class, 'content']);
    Route::post('/admin/content', [AdminController::class, 'contentPost']);
    Route::get('/admin/settings', [AdminController::class, 'settings']);
    Route::post('/admin/settings', [AdminController::class, 'settingsPost']);
    Route::get('/admin/password', [AdminController::class, 'password']);
    Route::post('/admin/password', [AdminController::class, 'passwordPost']);
    Route::get('/order-taken', [OrderDeskController::class, 'index']);
    Route::post('/order-taken', [OrderDeskController::class, 'post']);
});

Route::get('/kitchen/login', [KitchenController::class, 'loginForm']);
Route::post('/kitchen/login', [KitchenController::class, 'login'])->middleware('throttle:20,1');
Route::get('/kitchen/logout', [KitchenController::class, 'logout']);
Route::middleware(OpsAuth::class.':kitchen')->group(function () {
    Route::get('/kitchen', [KitchenController::class, 'index']);
    Route::post('/kitchen', [KitchenController::class, 'post']);
});

Route::get('/delivery/login', [DeliveryController::class, 'loginForm']);
Route::post('/delivery/login', [DeliveryController::class, 'login'])->middleware('throttle:20,1');
Route::get('/delivery/logout', [DeliveryController::class, 'logout']);
Route::middleware(OpsAuth::class.':delivery')->group(function () {
    Route::get('/delivery', [DeliveryController::class, 'index']);
    Route::post('/delivery', [DeliveryController::class, 'post']);
});

});
