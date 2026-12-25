<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Shop language. Every storefront address starts with it: /fr/shop, /ar/shop, /en/shop.
 * An address without one is redirected to the visitor's language. The dashboard is in French (app/Lang/admin.php).
 * The English text is the key; app/Lang/fr.php and ar.php hold the translations.
 */
final class Lang
{
    public const LOCALES = ['fr' => 'Français', 'ar' => 'العربية', 'en' => 'English'];
    public const DEFAULT = 'fr'; // also the language of the main columns in the database
    private const OWNER = 'fr';  // dashboard, alerts and emails

    private static string $locale = 'en';
    private static string $prefix = '';
    private static string $path = '/';
    /** @var array<string,array<string,string>> */
    private static array $lines = [];

    /** Read the language from the address and return the rest of the path. */
    public static function boot(string $path): string
    {
        self::$path = $path;
        if (preg_match('#^/(fr|ar|en)(/.*)?$#Ds', $path, $match) && !preg_match('#^/admin(/|$)#', $match[2] ?? '')) {
            self::$locale = $match[1];
            self::$prefix = '/' . $match[1];
            self::$path = $match[2] ?? '/';
            self::remember();
        } else {
            self::$locale = preg_match('#^/admin(/|$)#', $path) ? self::OWNER : self::preferred();
        }
        return self::$path;
    }

    public static function locale(): string
    {
        return self::$locale;
    }

    public static function direction(): string
    {
        return self::$locale === 'ar' ? 'rtl' : 'ltr';
    }

    /** '/fr' on the storefront, '' in the dashboard. */
    public static function prefix(): string
    {
        return self::$prefix;
    }

    /** This same page in another language, relative to APP_URL. */
    public static function pathIn(string $locale): string
    {
        return "/$locale" . self::$path . ($_GET ? '?' . http_build_query($_GET) : '');
    }

    /** Text for the shop owner (alerts, emails) must not follow the customer's language. */
    public static function forOwner(callable $build): mixed
    {
        return self::in(self::OWNER, $build);
    }

    /** Build a text in another language than the page, such as a message to a customer. */
    public static function in(string $locale, callable $build): mixed
    {
        $current = self::$locale;
        self::$locale = isset(self::LOCALES[$locale]) ? $locale : self::DEFAULT;
        try {
            return $build();
        } finally {
            self::$locale = $current;
        }
    }

    /** @param array<string,string|int|float> $values replaces :name in the text */
    public static function get(string $text, array $values = []): string
    {
        if (self::$locale !== 'en') {
            self::$lines[self::$locale] ??= (require BASE_PATH . '/app/Lang/' . self::$locale . '.php')
                + (self::$locale === self::OWNER ? require BASE_PATH . '/app/Lang/admin.php' : []);
            $text = self::$lines[self::$locale][$text] ?? $text;
        }
        $replace = [];
        foreach ($values as $name => $value) {
            $replace[":$name"] = (string) $value;
        }
        return $replace ? strtr($text, $replace) : $text;
    }

    private static function preferred(): string
    {
        $saved = $_COOKIE['stepsy_lang'] ?? '';
        if (is_string($saved) && isset(self::LOCALES[$saved])) {
            return $saved;
        }
        $wanted = [];
        foreach (explode(',', substr((string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''), 0, 300)) as $part) {
            if (preg_match('/^\s*(fr|ar|en)\b[^;]*(?:;\s*q=([\d.]+))?/i', $part, $match)) {
                $wanted[strtolower($match[1])] ??= (float) ($match[2] ?? 1);
            }
        }
        arsort($wanted);
        return array_key_first($wanted) ?? self::DEFAULT;
    }

    private static function remember(): void
    {
        if (($_COOKIE['stepsy_lang'] ?? '') !== self::$locale) {
            setcookie('stepsy_lang', self::$locale, [
                'expires' => time() + 31536000,
                'path' => base_path() . '/',
                'secure' => str_starts_with((string) Env::get('APP_URL', ''), 'https://'),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
    }
}
