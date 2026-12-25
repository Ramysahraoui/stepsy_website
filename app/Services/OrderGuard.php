<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Env;
use App\Core\Lang;
use App\Core\RateLimiter;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Setting;

/**
 * Keeps fake orders from emptying the stock. Only orders still waiting for the shop's call count,
 * and only for a day: confirming or cancelling one makes room at once.
 */
final class OrderGuard
{
    /** Setting => default. 0 means no limit. The owner changes them in the settings. */
    public const LIMITS = ['max_waiting_orders' => 3, 'max_waiting_pieces' => 40];
    private const BUSY_HOUR = 15; // orders from everywhere
    private const BUSY_CONNECTION = 5; // orders from one connection

    public static function limit(string $name): int
    {
        return max(0, (int) Setting::get($name, (string) self::LIMITS[$name]));
    }

    /** False until database/upgrade-protection.sql is imported. */
    public static function installed(): bool
    {
        return Database::has('orders', 'origin');
    }

    /** The same connection always gives the same code, and the code does not give the address back. */
    public static function origin(): string
    {
        return substr(hash_hmac('sha256', 'order|' . RateLimiter::ip(), 'stepsy' . Env::get('DB_PASS', '')), 0, 16);
    }

    /** Call it while OrderService holds the lock, so simultaneous orders are counted one after the other. */
    public static function check(string $phone, int $pieces): void
    {
        $max = self::limit('max_waiting_orders');
        if ($max && (int) Database::value("SELECT COUNT(*) FROM orders WHERE phone = ? AND status = 'Pending' AND created_at > NOW() - INTERVAL 1 DAY", [$phone]) >= $max) {
            self::alert(static fn () => t('The number :phone reached its limit of waiting orders.', ['phone' => $phone]), '/admin/orders?' . http_build_query(['status' => 'Pending', 'q' => $phone]));
            throw new StockException(t('This number already has several orders waiting for our call. Contact us if you want to add one.'));
        }
        $max = self::installed() ? self::limit('max_waiting_pieces') : 0;
        if (!$max) {
            return;
        }
        $waiting = (int) Database::value(
            "SELECT COALESCE(SUM(i.quantity), 0) FROM orders o JOIN order_items i ON i.order_id = o.id
             WHERE o.origin = ? AND o.status = 'Pending' AND o.created_at > NOW() - INTERVAL 1 DAY", [self::origin()]
        );
        if ($waiting + $pieces > $max) {
            if ($waiting) {
                self::alert(static fn () => t('One connection reached its limit of waiting pieces.'), self::link());
            }
            throw new StockException(t('That is a lot of pieces to order online at once. Order fewer, or contact us and we will prepare it with you.'));
        }
    }

    /** After an order: does this look like a wave? */
    public static function watch(): void
    {
        $recent = "SELECT COUNT(*) FROM orders WHERE status = 'Pending' AND created_at > NOW() - INTERVAL 1 HOUR";
        if (self::installed() && ($n = (int) Database::value("$recent AND origin = ?", [self::origin()])) >= self::BUSY_CONNECTION) {
            self::alert(static fn () => t(':n orders from the same connection in one hour.', ['n' => $n]), self::link());
        } elseif (($n = (int) Database::value($recent)) >= self::BUSY_HOUR) {
            self::alert(static fn () => t(':n orders in one hour.', ['n' => $n]), '/admin/orders?status=Pending');
        }
    }

    private static function link(): string
    {
        return '/admin/orders?' . http_build_query(['status' => 'Pending', 'origin' => self::origin()]);
    }

    /** One alert an hour is enough. Kept as an order alert, so staff who handle orders see it too. */
    private static function alert(callable $body, string $link): void
    {
        if (!RateLimiter::attempt('order_alert', 'shop', 1, 60)) {
            return;
        }
        Lang::forOwner(static fn () => Notification::push('order', t('Check these orders'), $body() . ' ' . t('Call before you prepare them.'), $link));
    }
}
