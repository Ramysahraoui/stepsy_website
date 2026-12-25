<?php
declare(strict_types=1);

use App\Controllers\Admin\BannerController;
use App\Controllers\Admin\CategoryController;
use App\Controllers\Admin\CollectionController as AdminCollectionController;
use App\Controllers\Admin\CustomerController;
use App\Controllers\Admin\MessageController;
use App\Controllers\Admin\OrderController;
use App\Controllers\Admin\PostController;
use App\Controllers\Admin\ProductController;
use App\Controllers\Admin\PromoController;
use App\Controllers\Admin\SalesController;
use App\Controllers\Admin\SettingsController;
use App\Controllers\Admin\WaitingController;
use App\Controllers\AccountController;
use App\Controllers\AdminController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\CollectionController;
use App\Controllers\ContactController;
use App\Controllers\HomeController;
use App\Controllers\JournalController;
use App\Controllers\NotificationController;
use App\Controllers\ServiceController;
use App\Controllers\ShopController;
use App\Core\Router;

return static function (Router $r): void {
    // Storefront
    $r->get('/', [HomeController::class, 'index']);
    $r->get('/shop', [ShopController::class, 'index']);
    $r->get('/search', [ShopController::class, 'search']);
    $r->get('/product/{slug}', [ShopController::class, 'show']);
    $r->get('/collections', [CollectionController::class, 'index']);
    $r->get('/collections/{slug}', [CollectionController::class, 'show']);
    $r->get('/cart', [CartController::class, 'index']);
    $r->post('/cart/add', [CartController::class, 'add']);
    $r->post('/cart/update', [CartController::class, 'update']);
    $r->get('/checkout', [CheckoutController::class, 'index']);
    $r->post('/checkout', [CheckoutController::class, 'store']);
    $r->post('/checkout/promo', [CheckoutController::class, 'promo']);
    $r->get('/order/{token}', [CheckoutController::class, 'confirmation']);
    $r->get('/account', [AccountController::class, 'index']);
    $r->post('/account/login', [AccountController::class, 'login']);
    $r->get('/account/register', [AccountController::class, 'registerForm']);
    $r->post('/account/register', [AccountController::class, 'register']);
    $r->post('/account/logout', [AccountController::class, 'logout']);
    $r->get('/account/profile', [AccountController::class, 'profile']);
    $r->post('/account/profile', [AccountController::class, 'updateProfile']);
    $r->get('/account/order', [AccountController::class, 'orderForm']);
    $r->post('/account/order', [AccountController::class, 'findOrder']);
    $r->get('/contact', [ContactController::class, 'index']);
    $r->post('/contact', [ContactController::class, 'store']);
    $r->get('/wishlist', [ServiceController::class, 'wishlist']);
    $r->post('/wishlist', [ServiceController::class, 'toggleWishlist']);
    $r->post('/waiting', [ServiceController::class, 'wait']);
    $r->post('/private', [ServiceController::class, 'veil']);
    $r->get('/exchanges', [ServiceController::class, 'exchanges']);
    $r->get('/journal', [JournalController::class, 'index']);
    $r->get('/journal/{slug}', [JournalController::class, 'show']);

    // Admin sign-in
    $r->get('/admin/login', [AdminController::class, 'loginForm']);
    $r->post('/admin/login', [AdminController::class, 'login']);

    // Everything below needs a signed-in admin
    $r->admin(static function (Router $r): void {
        $r->get('/admin', [AdminController::class, 'dashboard']);
        $r->post('/admin/logout', [AdminController::class, 'logout']);
        $r->get('/admin/account', [AdminController::class, 'account']);
        $r->post('/admin/account', [AdminController::class, 'updateAccount']);

        $r->get('/admin/orders', [OrderController::class, 'index']);
        $r->get('/admin/orders/slips', [OrderController::class, 'confirmedSlips']);
        $r->get('/admin/orders/{id:int}/slip', [OrderController::class, 'slip']);
        $r->get('/admin/orders/{id:int}', [OrderController::class, 'show']);
        $r->post('/admin/orders/{id:int}/status', [OrderController::class, 'updateStatus']);

        $r->get('/admin/products', [ProductController::class, 'index']);
        $r->get('/admin/products/new', [ProductController::class, 'create']);
        $r->post('/admin/products', [ProductController::class, 'store']);
        $r->get('/admin/products/{id:int}', [ProductController::class, 'edit']);
        $r->post('/admin/products/{id:int}', [ProductController::class, 'update']);
        $r->post('/admin/products/{id:int}/publish', [ProductController::class, 'togglePublish']);
        $r->post('/admin/products/{id:int}/delete', [ProductController::class, 'destroy']);

        foreach (['categories' => CategoryController::class, 'collections' => AdminCollectionController::class, 'banners' => BannerController::class, 'posts' => PostController::class] as $name => $class) {
            $r->get("/admin/$name", [$class, 'index']);
            $r->get("/admin/$name/new", [$class, 'create']);
            $r->post("/admin/$name", [$class, 'store']);
            $r->get("/admin/$name/{id:int}", [$class, 'edit']);
            $r->post("/admin/$name/{id:int}", [$class, 'update']);
            $r->post("/admin/$name/{id:int}/delete", [$class, 'destroy']);
        }

        $r->get('/admin/customers', [CustomerController::class, 'index']);
        $r->get('/admin/customers/{phone}', [CustomerController::class, 'show']);
        $r->post('/admin/customers/{phone}/note', [CustomerController::class, 'saveNote']);
        $r->post('/admin/customers/{id:int}/password', [CustomerController::class, 'resetPassword']);
        $r->post('/admin/customers/{id:int}/delete', [CustomerController::class, 'destroy']);

        $r->get('/admin/sales', [SalesController::class, 'index']);

        $r->get('/admin/promos', [PromoController::class, 'index']);
        $r->get('/admin/promos/new', [PromoController::class, 'create']);
        $r->post('/admin/promos', [PromoController::class, 'store']);
        $r->get('/admin/promos/{id:int}', [PromoController::class, 'edit']);
        $r->post('/admin/promos/{id:int}', [PromoController::class, 'update']);
        $r->post('/admin/promos/{id:int}/delete', [PromoController::class, 'destroy']);

        $r->get('/admin/waiting', [WaitingController::class, 'index']);
        $r->post('/admin/waiting/{id:int}/delete', [WaitingController::class, 'destroy']);

        $r->get('/admin/messages', [MessageController::class, 'index']);
        $r->get('/admin/messages/{id:int}', [MessageController::class, 'show']);
        $r->post('/admin/messages/{id:int}/delete', [MessageController::class, 'destroy']);

        $r->get('/admin/settings', [SettingsController::class, 'index']);
        $r->post('/admin/settings', [SettingsController::class, 'update']);
        $r->post('/admin/settings/services', [SettingsController::class, 'updateServices']);
        $r->post('/admin/settings/delivery', [SettingsController::class, 'updateDelivery']);

        $r->get('/admin/notifications', [NotificationController::class, 'index']);
        $r->get('/admin/notifications/poll', [NotificationController::class, 'poll']);
        $r->post('/admin/notifications/read-all', [NotificationController::class, 'readAll']);
        $r->post('/admin/notifications/{id:int}/read', [NotificationController::class, 'read']);
    });
};
