<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\RateLimiter;

/** Who did what in the dashboard. Written by the router for every change, so no page can forget it. */
final class ActivityLog
{
    private const KEEP_DAYS = 365;

    /** Controller::method => sentence. Anything missing here is still written, under its address. */
    private const SENTENCES = [
        'OrderController::updateStatus' => 'Changed the status of an order',
        'ProductController::store' => 'Added a product', 'ProductController::update' => 'Edited a product',
        'ProductController::togglePublish' => 'Published or hid a product', 'ProductController::destroy' => 'Deleted a product',
        'CategoryController::store' => 'Added a category', 'CategoryController::update' => 'Edited a category', 'CategoryController::destroy' => 'Deleted a category',
        'CollectionController::store' => 'Added a collection', 'CollectionController::update' => 'Edited a collection', 'CollectionController::destroy' => 'Deleted a collection',
        'ShowcaseController::update' => 'Changed the homepage photo or the gift page',
        'BannerController::store' => 'Added a banner', 'BannerController::update' => 'Edited a banner', 'BannerController::destroy' => 'Deleted a banner',
        'PostController::store' => 'Added a post', 'PostController::update' => 'Edited a post', 'PostController::destroy' => 'Deleted a post',
        'PromoController::store' => 'Added a promo code', 'PromoController::update' => 'Edited a promo code', 'PromoController::destroy' => 'Deleted a promo code',
        'CustomerController::saveNote' => 'Wrote a note about a customer', 'CustomerController::resetPassword' => 'Gave a customer a temporary password', 'CustomerController::destroy' => 'Deleted a customer account',
        'WaitingController::destroy' => 'Told a customer her size is back', 'MessageController::destroy' => 'Deleted a message',
        'SettingsController::update' => 'Changed the settings', 'SettingsController::updateServices' => 'Changed the services', 'SettingsController::updateDelivery' => 'Changed the delivery fees',
        'StaffController::store' => 'Added a member of staff', 'StaffController::update' => 'Edited a member of staff', 'StaffController::resetPassword' => 'Gave a member of staff a temporary password', 'StaffController::destroy' => 'Removed a member of staff',
        'StaffController::resetCode' => 'Turned off the sign-in code of a member of staff', 'StaffController::codeRule' => 'Changed the sign-in code rule', 'SettingsController::updateProtection' => 'Changed the limits on orders',
        'TwoFactorController::enable' => 'Turned on their sign-in code', 'TwoFactorController::renew' => 'Made new recovery codes', 'TwoFactorController::disable' => 'Turned off their sign-in code',
        'AdminController::updateAccount' => 'Edited their own account', 'AdminController::logout' => 'Signed out',
    ];
    private const SILENT = ['OrderController::cancelMany', /* writes its own line */ 'NotificationController::readAll', 'NotificationController::read'];

    /** False until database/upgrade-staff.sql is imported. */
    public static function installed(): bool
    {
        return Database::has('admin_log', 'action');
    }

    /** @param array<string,mixed>|null $user */
    public static function add(?array $user, string $action, string $detail = '', string $link = ''): void
    {
        if (!self::installed()) {
            return;
        }
        Database::run(
            'INSERT INTO admin_log (user_id, user_name, action, detail, link, ip) VALUES (?, ?, ?, ?, ?, ?)',
            [$user['id'] ?? null, $user['name'] ?? '', $action, mb_substr($detail, 0, 190), mb_substr($link, 0, 190), RateLimiter::address()]
        );
        if (random_int(1, 200) === 1) {
            Database::run('DELETE FROM admin_log WHERE created_at < NOW() - INTERVAL ? DAY', [self::KEEP_DAYS]);
        }
    }

    /** Write the change down once the page has answered, and only if it went through. */
    public static function watch(array $user, string $class, string $method, string $path): void
    {
        $name = substr($class, strrpos($class, '\\') + 1) . "::$method";
        if (in_array($name, self::SILENT, true)) {
            return;
        }
        $status = is_string($_POST['status'] ?? null) ? $_POST['status'] : '';
        register_shutdown_function(static function () use ($user, $name, $path, $status): void {
            // A refused form goes back with errors in the flash: nothing was changed.
            if (http_response_code() !== 303 || !empty($_SESSION['_flash']['errors']) || !empty($_SESSION['_flash']['error'])) {
                return;
            }
            try {
                $page = $path === '/admin/showcase' ? $path : (preg_match('#^/admin/(orders|products|categories|collections|banners|posts|promos|staff)/\d+|^/admin/customers/0\d+#', $path, $m) && !str_ends_with($path, '/delete') ? $m[0] : '');
                self::add($user, self::SENTENCES[$name] ?? 'Changed something', $name === 'OrderController::updateStatus' ? $status : (isset(self::SENTENCES[$name]) ? '' : $path), $page);
            } catch (\Throwable $e) {
                error_log('Activity log failed: ' . $e->getMessage());
            }
        });
    }

    /** @return array{items:list<array<string,mixed>>,total:int,pages:int,page:int} */
    public static function list(int $userId, int $page, int $perPage = 50): array
    {
        [$where, $params] = $userId ? [' WHERE l.user_id = ?', [$userId]] : ['', []];
        $total = (int) Database::value('SELECT COUNT(*) FROM admin_log l' . $where, $params);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        return [
            'items' => Database::all('SELECT l.*, o.order_number FROM admin_log l LEFT JOIN orders o ON l.link = CONCAT(\'/admin/orders/\', o.id)' . $where . ' ORDER BY l.id DESC LIMIT ? OFFSET ?', [...$params, $perPage, ($page - 1) * $perPage]),
            'total' => $total, 'pages' => $pages, 'page' => $page,
        ];
    }
}
