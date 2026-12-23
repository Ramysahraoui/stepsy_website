<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Setting
{
    /** @var array<string,string>|null */
    private static ?array $all = null;

    public static function get(string $name, string $default = ''): string
    {
        self::$all ??= array_column(Database::all('SELECT name, value FROM settings'), 'value', 'name');
        return self::$all[$name] ?? $default;
    }

    public static function set(string $name, string $value): void
    {
        Database::run('INSERT INTO settings (name, value) VALUES (?, ?) ON DUPLICATE KEY UPDATE value = VALUES(value)', [$name, $value]);
        self::$all = null;
    }
}
