<?php
declare(strict_types=1);

namespace App\Core;

/** Counts attempts per action and identifier (address, email or account) in the database. */
final class RateLimiter
{
    public static function tooMany(string $action, string $identifier, int $max, int $minutes): bool
    {
        return self::count($action, $identifier, $minutes) >= $max;
    }

    /**
     * Count this attempt first, then say whether it is allowed. Because it is counted before the
     * password is checked, a hundred attempts sent at the same moment cannot slip through together.
     */
    public static function attempt(string $action, string $identifier, int $max, int $minutes): bool
    {
        if (self::tooMany($action, $identifier, $max, $minutes)) {
            return false;
        }
        self::hit($action, $identifier);
        return self::count($action, $identifier, $minutes) <= $max;
    }

    public static function hit(string $action, string $identifier): void
    {
        Database::run('INSERT INTO rate_limits (action, identifier) VALUES (?, ?)', [$action, self::key($identifier)]);
        if (random_int(1, 50) === 1) {
            Database::run('DELETE FROM rate_limits WHERE created_at < NOW() - INTERVAL 1 DAY');
        }
    }

    /** The attempt was right after all: take it off the count, and leave the wrong ones. */
    public static function forgive(string $action, string $identifier): void
    {
        Database::run('DELETE FROM rate_limits WHERE action = ? AND identifier = ? ORDER BY id DESC LIMIT 1', [$action, self::key($identifier)]);
    }

    public static function clear(string $action, string $identifier): void
    {
        Database::run('DELETE FROM rate_limits WHERE action = ? AND identifier = ?', [$action, self::key($identifier)]);
    }

    /** Who is asking, for counting. One IPv6 line owns billions of addresses, so its whole /64 counts as one. */
    public static function ip(): string
    {
        $packed = @inet_pton(self::address());
        if ($packed === false || strlen($packed) !== 16) {
            return self::address();
        }
        // ::ffff:1.2.3.4 is an IPv4 address in disguise.
        return str_starts_with($packed, str_repeat("\0", 10) . "\xff\xff") ? inet_ntop(substr($packed, 12)) : inet_ntop(substr($packed, 0, 8) . str_repeat("\0", 8)) . '/64';
    }

    public static function address(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }

    private static function count(string $action, string $identifier, int $minutes): int
    {
        return (int) Database::value(
            'SELECT COUNT(*) FROM rate_limits WHERE action = ? AND identifier = ? AND created_at > NOW() - INTERVAL ? MINUTE',
            [$action, self::key($identifier), $minutes]
        );
    }

    private static function key(string $identifier): string
    {
        return hash('sha256', mb_strtolower($identifier));
    }
}
