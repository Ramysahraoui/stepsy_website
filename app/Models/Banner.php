<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

final class Banner extends Model
{
    protected const TABLE = 'banners';
    public const TRANSLATABLE = ['title' => ['Title', 120], 'subtitle' => ['Text', 255], 'button_label' => ['Button text', 40]];

    public static function active(): array
    {
        return array_map(self::localize(...), Database::all('SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order, id'));
    }

    public static function adminList(): array
    {
        return Database::all('SELECT * FROM banners ORDER BY sort_order, id');
    }
}
