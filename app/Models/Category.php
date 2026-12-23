<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

final class Category extends Model
{
    protected const TABLE = 'categories';

    public static function active(): array
    {
        static $rows = null;
        return $rows ??= Database::all('SELECT * FROM categories WHERE is_active = 1 ORDER BY sort_order, name');
    }

    public static function withCounts(): array
    {
        return Database::all(
            'SELECT c.*, COUNT(cp.product_id) AS product_count
             FROM categories c LEFT JOIN category_product cp ON cp.category_id = c.id
             GROUP BY c.id ORDER BY c.sort_order, c.name'
        );
    }
}
