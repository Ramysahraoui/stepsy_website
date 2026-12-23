<?php
declare(strict_types=1);

namespace App\Core;

/** Counts attempts per action and identifier (IP address or email) in the database. */
final class RateLimiter
{
    public static function tooMany(string $action, string $identifier, int $max, int $minutes): bool
    {
        return (int) Database::value(
            'SELECT COUNT(*) FROM rate_limits WHERE action = ? AND identifier = ? AND created_at > NOW() - INTERVAL ? MINUTE',
            [$action, self::key($identifier), $minutes]
        ) >= $max;
    }

    public static function hit(string $action, string $identifier): void
    {
        Database::run('INSERT INTO rate_limits (action, identifier) VALUES (?, ?)', [$action, self::key($identifier)]);
        if (random_int(1, 50) === 1) {
            Database::run('DELETE FROM rate_limits WHERE created_at < NOW() - INTERVAL 1 DAY');
        }
    }

    public static function clear(string $action, string $identifier): void
    {
        Database::run('DELETE FROM rate_limits WHERE action = ? AND identifier = ?', [$action, self::key($identifier)]);
    }

    public static function ip(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }

    private static function key(string $identifier): string
    {
        return hash('sha256', mb_strtolower($identifier));
    }
}
