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
use App\Controllers\Admin\ShowcaseController;
use App\Controllers\Admin\StaffController;
use App\Controllers\Admin\TwoFactorController;
use App\Controllers\Admin\WaitingController;
use App\Controllers\AccountController;
use App\Controllers\AdminController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\CollectionController;
use App\Controllers\ContactController;
use App\Controllers\GiftController;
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
    $r->get('/gifts', [GiftController::class, 'index']);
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
    $r->get('/admin/login/code', [AdminController::class, 'codeForm']);
    $r->post('/admin/login/code', [AdminController::class, 'checkCode']);

    // The dashboard. Each group names who can open it; the router checks it before anything runs.
    $r->admin('any', static function (Router $r): void {
        $r->get('/admin', [AdminController::class, 'dashboard']);
        $r->post('/admin/logout', [AdminController::class, 'logout']);
        $r->get('/admin/account', [AdminController::class, 'account']);
        $r->post('/admin/account', [AdminController::class, 'updateAccount']);

        $r->get('/admin/account/code', [TwoFactorController::class, 'index']);
        $r->post('/admin/account/code', [TwoFactorController::class, 'enable']);
        $r->post('/admin/account/code/renew', [TwoFactorController::class, 'renew']);
        $r->post('/admin/account/code/off', [TwoFactorController::class, 'disable']);

        $r->get('/admin/notifications', [NotificationController::class, 'index']);
        $r->get('/admin/notifications/poll', [NotificationController::class, 'poll']);
        $r->post('/admin/notifications/read-all', [NotificationController::class, 'readAll']);
        $r->post('/admin/notifications/{id:int}/read', [NotificationController::class, 'read']);
    });

    $r->admin('orders', static function (Router $r): void {
        $r->get('/admin/orders', [OrderController::class, 'index']);
        $r->post('/admin/orders/cancel', [OrderController::class, 'cancelMany']);
        $r->get('/admin/orders/slips', [OrderController::class, 'confirmedSlips']);
        $r->get('/admin/orders/{id:int}/slip', [OrderController::class, 'slip']);
        $r->get('/admin/orders/{id:int}', [OrderController::class, 'show']);
        $r->post('/admin/orders/{id:int}/status', [OrderController::class, 'updateStatus']);

        $r->get('/admin/customers', [CustomerController::class, 'index']);
        $r->get('/admin/customers/{phone}', [CustomerController::class, 'show']);
        $r->post('/admin/customers/{phone}/note', [CustomerController::class, 'saveNote']);

        $r->get('/admin/waiting', [WaitingController::class, 'index']);
        $r->post('/admin/waiting/{id:int}/delete', [WaitingController::class, 'destroy']);

        $r->get('/admin/messages', [MessageController::class, 'index']);
        $r->get('/admin/messages/{id:int}', [MessageController::class, 'show']);
        $r->post('/admin/messages/{id:int}/delete', [MessageController::class, 'destroy']);
    });

    $r->admin('products', static function (Router $r): void {
        foreach (['products' => ProductController::class, 'categories' => CategoryController::class] as $name => $class) {
            $r->get("/admin/$name", [$class, 'index']);
            $r->get("/admin/$name/new", [$class, 'create']);
            $r->post("/admin/$name", [$class, 'store']);
            $r->get("/admin/$name/{id:int}", [$class, 'edit']);
            $r->post("/admin/$name/{id:int}", [$class, 'update']);
            $r->post("/admin/$name/{id:int}/delete", [$class, 'destroy']);
        }
        $r->post('/admin/products/{id:int}/publish', [ProductController::class, 'togglePublish']);
    });

    $r->admin('content', static function (Router $r): void {
        $r->get('/admin/showcase', [ShowcaseController::class, 'index']);
        $r->post('/admin/showcase', [ShowcaseController::class, 'update']);
        foreach (['collections' => AdminCollectionController::class, 'banners' => BannerController::class, 'posts' => PostController::class] as $name => $class) {
            $r->get("/admin/$name", [$class, 'index']);
            $r->get("/admin/$name/new", [$class, 'create']);
            $r->post("/admin/$name", [$class, 'store']);
            $r->get("/admin/$name/{id:int}", [$class, 'edit']);
            $r->post("/admin/$name/{id:int}", [$class, 'update']);
            $r->post("/admin/$name/{id:int}/delete", [$class, 'destroy']);
        }
    });

    $r->admin('sales', static function (Router $r): void {
        $r->get('/admin/sales', [SalesController::class, 'index']);

        foreach (['promos' => PromoController::class] as $name => $class) {
            $r->get("/admin/$name", [$class, 'index']);
            $r->get("/admin/$name/new", [$class, 'create']);
            $r->post("/admin/$name", [$class, 'store']);
            $r->get("/admin/$name/{id:int}", [$class, 'edit']);
            $r->post("/admin/$name/{id:int}", [$class, 'update']);
            $r->post("/admin/$name/{id:int}/delete", [$class, 'destroy']);
        }
    });

    $r->admin('owner', static function (Router $r): void {
        foreach (['staff' => StaffController::class] as $name => $class) {
            $r->get("/admin/$name", [$class, 'index']);
            $r->get("/admin/$name/new", [$class, 'create']);
            $r->post("/admin/$name", [$class, 'store']);
            $r->get("/admin/$name/{id:int}", [$class, 'edit']);
            $r->post("/admin/$name/{id:int}", [$class, 'update']);
            $r->post("/admin/$name/{id:int}/delete", [$class, 'destroy']);
        }
        $r->post('/admin/staff/code', [StaffController::class, 'codeRule']);
        $r->post('/admin/staff/{id:int}/code', [StaffController::class, 'resetCode']);
        $r->post('/admin/staff/{id:int}/password', [StaffController::class, 'resetPassword']);
        $r->get('/admin/log', [StaffController::class, 'log']);

        $r->post('/admin/customers/{id:int}/password', [CustomerController::class, 'resetPassword']);
        $r->post('/admin/customers/{id:int}/delete', [CustomerController::class, 'destroy']);

        $r->get('/admin/settings', [SettingsController::class, 'index']);
        $r->post('/admin/settings', [SettingsController::class, 'update']);
        $r->post('/admin/settings/services', [SettingsController::class, 'updateServices']);
        $r->post('/admin/settings/protection', [SettingsController::class, 'updateProtection']);
        $r->post('/admin/settings/delivery', [SettingsController::class, 'updateDelivery']);
    });
};
