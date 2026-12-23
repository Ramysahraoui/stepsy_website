<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

final class Banner extends Model
{
    protected const TABLE = 'banners';

    public static function active(): array
    {
        return Database::all('SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order, id');
    }

    public static function adminList(): array
    {
        return Database::all('SELECT * FROM banners ORDER BY sort_order, id');
    }
}
