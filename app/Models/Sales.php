<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** What sells and what runs out. Cancelled orders and refused parcels are not sales. */
final class Sales
{
    public const PERIODS = [30, 90, 365];
    private const SOLD = "o.status NOT IN ('Cancelled', 'Refused') AND o.created_at >= CURDATE() - INTERVAL ? DAY";

    public static function bestSellers(int $days, int $limit = 10): array
    {
        return Database::all(
            'SELECT i.product_id, COALESCE(p.name, MAX(i.product_name)) AS name, SUM(i.quantity) AS sold, SUM(i.quantity * i.unit_price) AS amount,
                (SELECT path FROM product_images m WHERE m.product_id = i.product_id ORDER BY m.sort_order, m.id LIMIT 1) AS image,
                (SELECT COALESCE(SUM(v.stock), 0) FROM product_variants v WHERE v.product_id = i.product_id) AS stock
             FROM order_items i JOIN orders o ON o.id = i.order_id LEFT JOIN products p ON p.id = i.product_id
             WHERE ' . self::SOLD . ' GROUP BY i.product_id, p.name, IF(i.product_id IS NULL, i.product_name, NULL)
             ORDER BY sold DESC, amount DESC LIMIT ?', [$days, $limit]
        );
    }

    /** Sizes at or under their low-stock level, the most wanted first: women waiting, then pieces sold. */
    public static function toRestock(int $days, int $limit = 50): array
    {
        $waiting = StockRequest::installed() ? '(SELECT COUNT(*) FROM stock_requests r WHERE r.variant_id = v.id)' : '0';
        return Database::all(
            "SELECT v.id, v.product_id, p.name, v.color, v.size, v.stock, $waiting AS waiting, COALESCE(s.sold, 0) AS sold
             FROM product_variants v JOIN products p ON p.id = v.product_id
             LEFT JOIN (SELECT i.variant_id, SUM(i.quantity) AS sold FROM order_items i JOIN orders o ON o.id = i.order_id WHERE " . self::SOLD . ' GROUP BY i.variant_id) s ON s.variant_id = v.id
             WHERE p.is_published = 1 AND v.stock <= p.low_stock_threshold
             ORDER BY waiting DESC, sold DESC, v.stock, p.name LIMIT ?', [$days, $limit]
        );
    }
}
