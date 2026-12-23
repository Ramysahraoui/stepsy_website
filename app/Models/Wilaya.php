<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Wilaya
{
    public static function all(): array
    {
        return Database::all('SELECT * FROM wilayas ORDER BY code');
    }

    public static function active(): array
    {
        return Database::all('SELECT * FROM wilayas WHERE is_active = 1 ORDER BY code');
    }

    public static function findActive(int $code): ?array
    {
        return Database::first('SELECT * FROM wilayas WHERE code = ? AND is_active = 1', [$code]);
    }

    public static function update(int $code, float $fee, bool $active): void
    {
        Database::run('UPDATE wilayas SET delivery_fee = ?, is_active = ? WHERE code = ?', [$fee, $active, $code]);
    }
}
