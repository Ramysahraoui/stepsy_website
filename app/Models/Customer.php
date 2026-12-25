<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

final class Customer extends Model
{
    protected const TABLE = 'customers';

    public static function findByPhone(string $phone): ?array
    {
        return Database::first('SELECT * FROM customers WHERE phone = ?', [$phone]);
    }

    /** Every woman who ordered or has an account, one row per phone number, the latest order first. */
    public static function adminList(string $q, int $page, int $perPage = 20): array
    {
        $from = " FROM (SELECT phone FROM orders UNION SELECT phone FROM customers) p
             LEFT JOIN customers c ON c.phone = p.phone
             LEFT JOIN (SELECT phone, COUNT(*) AS order_count, MAX(id) AS last_id, SUM(status = 'Refused') AS refused,
                               SUM(IF(status = 'Delivered', total, 0)) AS spent FROM orders GROUP BY phone) o ON o.phone = p.phone
             LEFT JOIN orders l ON l.id = o.last_id
             WHERE COALESCE(c.name, l.customer_name) LIKE ? OR p.phone LIKE ?";
        $params = ['%' . addcslashes($q, '\\%_') . '%', '%' . addcslashes(preg_replace('/\s+/', '', $q), '\\%_') . '%'];
        $total = (int) Database::value('SELECT COUNT(*)' . $from, $params);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        return [
            'items' => Database::all(
                'SELECT p.phone, c.id AS account_id, COALESCE(c.name, l.customer_name) AS name, COALESCE(o.order_count, 0) AS order_count,
                        COALESCE(o.refused, 0) AS refused, COALESCE(o.spent, 0) AS spent, COALESCE(l.created_at, c.created_at) AS seen_at' . $from
                . ' ORDER BY seen_at DESC, p.phone LIMIT ? OFFSET ?', [...$params, $perPage, ($page - 1) * $perPage]
            ),
            'total' => $total, 'pages' => $pages, 'page' => $page,
        ];
    }

    /** Sizes she kept, the usual one first. @return array<string,int> size => pieces */
    public static function sizes(string $phone): array
    {
        return array_map('intval', array_column(Database::all(
            "SELECT i.size, SUM(i.quantity) AS n FROM order_items i JOIN orders o ON o.id = i.order_id
             WHERE o.phone = ? AND o.status NOT IN ('Cancelled', 'Refused') GROUP BY i.size ORDER BY n DESC, i.size LIMIT 4", [$phone]
        ), 'n', 'size'));
    }
}
