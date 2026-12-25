<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\CustomerAuth;
use App\Core\Database;
use App\Core\Env;

/** Favourites: in the account when signed in, in a cookie on this device otherwise. */
final class Wishlist
{
    private const COOKIE = 'stepsy_wishlist';
    private const MAX = 60;

    /** @var list<int>|null */
    private static ?array $ids = null;

    /** @return list<int> newest first */
    public static function ids(): array
    {
        if (self::$ids !== null) {
            return self::$ids;
        }
        $customer = self::customer();
        return self::$ids = $customer
            ? array_map('intval', array_column(Database::all('SELECT product_id FROM wishlist_items WHERE customer_id = ? ORDER BY created_at DESC, product_id DESC LIMIT ?', [$customer, self::MAX]), 'product_id'))
            : self::fromCookie();
    }

    public static function has(int $productId): bool
    {
        return in_array($productId, self::ids(), true);
    }

    /** Add, or take out when it is already there. Returns whether it is in the list now. */
    public static function toggle(int $productId): bool
    {
        $on = !self::has($productId);
        $ids = array_slice($on ? [$productId, ...self::ids()] : array_values(array_diff(self::ids(), [$productId])), 0, self::MAX);
        if ($customer = self::customer()) {
            Database::run($on ? 'INSERT IGNORE INTO wishlist_items (customer_id, product_id) VALUES (?, ?)' : 'DELETE FROM wishlist_items WHERE customer_id = ? AND product_id = ?', [$customer, $productId]);
        } else {
            self::keep($ids);
        }
        self::$ids = $ids;
        return $on;
    }

    /** Signing in: what she liked as a guest joins her account, and leaves this device. */
    public static function adopt(int $customerId): void
    {
        self::$ids = null;
        $ids = self::fromCookie();
        if (!$ids || !self::installed()) {
            return;
        }
        foreach ($ids as $id) {
            Database::run('INSERT IGNORE INTO wishlist_items (customer_id, product_id) SELECT ?, id FROM products WHERE id = ?', [$customerId, $id]);
        }
        self::keep([]);
    }

    private static function installed(): bool
    {
        return Database::has('wishlist_items', 'product_id');
    }

    private static function customer(): ?int
    {
        $customer = self::installed() ? CustomerAuth::user() : null;
        return $customer ? (int) $customer['id'] : null;
    }

    /** @return list<int> */
    private static function fromCookie(): array
    {
        $value = $_COOKIE[self::COOKIE] ?? '';
        if (!is_string($value) || !preg_match('/^\d{1,9}(-\d{1,9}){0,' . (self::MAX - 1) . '}$/D', $value)) {
            return [];
        }
        return array_values(array_unique(array_map('intval', explode('-', $value))));
    }

    /** @param list<int> $ids */
    private static function keep(array $ids): void
    {
        $_COOKIE[self::COOKIE] = implode('-', $ids);
        setcookie(self::COOKIE, $_COOKIE[self::COOKIE], [
            'expires' => $ids ? time() + 31536000 : 1,
            'path' => base_path() . '/',
            'secure' => str_starts_with((string) Env::get('APP_URL', ''), 'https://'),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}
