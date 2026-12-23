<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

final class OrderItem extends Model
{
    protected const TABLE = 'order_items';

    public static function forOrder(int $orderId): array
    {
        return Database::all(
            'SELECT i.*, COALESCE(
                (SELECT path FROM product_images m WHERE m.product_id = i.product_id AND m.color = i.color ORDER BY m.sort_order, m.id LIMIT 1),
                (SELECT path FROM product_images m WHERE m.product_id = i.product_id ORDER BY m.sort_order, m.id LIMIT 1)) AS image
             FROM order_items i WHERE i.order_id = ? ORDER BY i.id', [$orderId]
        );
    }
}
