<?php
declare(strict_types=1);

namespace App\Core;

final class Session
{
    /** @var array<string,mixed> Flash data written by the previous request. */
    private static array $flash = [];

    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        ini_set('session.use_strict_mode', '1');
        session_name('stepsy_session');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => base_path() . '/',
            'secure' => str_starts_with((string) Env::get('APP_URL', ''), 'https://'),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
        self::$flash = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function regenerate(): void
    {
        session_regenerate_id(true);
    }

    /** Store a value for the next request only. */
    public static function flash(string $key, mixed $value): void
    {
        $_SESSION['_flash'][$key] = $value;
    }

    public static function flashed(string $key, mixed $default = null): mixed
    {
        return self::$flash[$key] ?? $default;
    }

    /** Keep the current flash data for one more request (used by background requests). */
    public static function reflash(): void
    {
        $_SESSION['_flash'] = self::$flash + ($_SESSION['_flash'] ?? []);
    }

    public static function old(string $key, mixed $default = ''): mixed
    {
        return self::$flash['old'][$key] ?? $default;
    }

    public static function hasOld(): bool
    {
        return isset(self::$flash['old']);
    }

    public static function error(string $key): ?string
    {
        return self::$flash['errors'][$key] ?? null;
    }

    /** @return array<string,string> */
    public static function errors(): array
    {
        return self::$flash['errors'] ?? [];
    }
}
