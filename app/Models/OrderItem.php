<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Lang;
use App\Core\Model;

final class OrderItem extends Model
{
    protected const TABLE = 'order_items';

    public static function displayName(array $item): string
    {
        return self::translations($item)[Lang::locale()]['name'] ?? '' ?: $item['product_name'];
    }

    public static function forOrder(int $orderId): array
    {
        return Database::all(
            // Names are copied when ordering; translate them only while the product still has that name.
            'SELECT i.*, (SELECT p.translations FROM products p WHERE p.id = i.product_id AND p.name = i.product_name) AS translations, COALESCE(
                (SELECT path FROM product_images m WHERE m.product_id = i.product_id AND m.color = i.color ORDER BY m.sort_order, m.id LIMIT 1),
                (SELECT path FROM product_images m WHERE m.product_id = i.product_id ORDER BY m.sort_order, m.id LIMIT 1)) AS image, ' . Product::isPrivate('i.product_id') . '
             FROM order_items i WHERE i.order_id = ? ORDER BY i.id', [$orderId]
        );
    }
}
