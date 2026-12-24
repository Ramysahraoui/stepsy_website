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

    public static function adminList(string $q, int $page, int $perPage = 20): array
    {
        $like = '%' . addcslashes($q, '\\%_') . '%';
        $digits = '%' . addcslashes(preg_replace('/\s+/', '', $q), '\\%_') . '%';
        $where = ' FROM customers c WHERE c.name LIKE ? OR c.phone LIKE ?';
        $total = (int) Database::value('SELECT COUNT(*)' . $where, [$like, $digits]);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        return [
            'items' => Database::all(
                'SELECT c.*, (SELECT COUNT(*) FROM orders o WHERE o.customer_id = c.id) AS order_count' . $where . ' ORDER BY c.id DESC LIMIT ? OFFSET ?',
                [$like, $digits, $perPage, ($page - 1) * $perPage]
            ),
            'total' => $total, 'pages' => $pages, 'page' => $page,
        ];
    }
}
