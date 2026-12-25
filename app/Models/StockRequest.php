<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Lang;
use App\Core\Model;

/** "Tell me when it is back": a phone number waiting for one colour and size. */
final class StockRequest extends Model
{
    protected const TABLE = 'stock_requests';

    /** False until database/upgrade-service.sql is imported. */
    public static function installed(): bool
    {
        return Database::has('stock_requests', 'variant_id');
    }

    /** Asking twice for the same size keeps one row. */
    public static function add(int $variantId, string $phone, string $locale): void
    {
        Database::run('INSERT INTO stock_requests (variant_id, phone, locale) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE locale = VALUES(locale)', [$variantId, $phone, $locale]);
    }

    /** A sold-out option of a product on sale. */
    public static function soldOut(int $variantId): ?array
    {
        return Database::first(
            'SELECT v.id, v.size, v.color, p.slug FROM product_variants v JOIN products p ON p.id = v.product_id
             WHERE v.id = ? AND v.stock = 0 AND p.is_published = 1', [$variantId]
        );
    }

    /** Those who can be told now come first. */
    public static function waiting(int $page, int $perPage = 30): array
    {
        $total = (int) Database::value('SELECT COUNT(*) FROM stock_requests');
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        return [
            'items' => Database::all(
                'SELECT r.*, v.size, v.color, v.stock, p.id AS product_id, p.name, p.slug, p.translations, p.is_published
                 FROM stock_requests r JOIN product_variants v ON v.id = r.variant_id JOIN products p ON p.id = v.product_id
                 ORDER BY (v.stock > 0 AND p.is_published = 1) DESC, r.created_at, r.id LIMIT ? OFFSET ?', [$perPage, ($page - 1) * $perPage]
            ),
            'total' => $total, 'pages' => $pages, 'page' => $page,
        ];
    }

    public static function readyCount(): int
    {
        return !self::installed() ? 0 : (int) Database::value(
            'SELECT COUNT(*) FROM stock_requests r JOIN product_variants v ON v.id = r.variant_id JOIN products p ON p.id = v.product_id
             WHERE v.stock > 0 AND p.is_published = 1'
        );
    }

    /** An option went from sold out to in stock: ring the bell if somebody is waiting for it. */
    public static function restocked(int $variantId): void
    {
        if (!self::installed()) {
            return;
        }
        $row = Database::first(
            'SELECT p.name, v.size, v.color, COUNT(*) AS n FROM stock_requests r JOIN product_variants v ON v.id = r.variant_id
             JOIN products p ON p.id = v.product_id WHERE r.variant_id = ? GROUP BY p.name, v.size, v.color', [$variantId]
        );
        if ($row) {
            Lang::forOwner(static function () use ($row): void {
                Notification::push(
                    'message',
                    t($row['n'] == 1 ? 'Back in stock: 1 woman is waiting' : 'Back in stock: :n women are waiting', ['n' => $row['n']]),
                    "{$row['name']}, {$row['color']}, " . t('size :size', ['size' => $row['size']]),
                    '/admin/waiting'
                );
            });
        }
    }

    /** The WhatsApp text for one row, in the language she was reading. */
    public static function message(array $row): string
    {
        return Lang::in($row['locale'], static fn () => t('Hello, this is Stepsy. :name (:color, size :size) is back in stock: :link', [
            'name' => Product::localize($row)['name'],
            'color' => color_name($row['color']),
            'size' => $row['size'],
            'link' => full_url("/{$row['locale']}/product/{$row['slug']}"),
        ]));
    }
}
