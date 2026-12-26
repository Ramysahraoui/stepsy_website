<?php
declare(strict_types=1);

use App\Core\CSRF;
use App\Core\Env;
use App\Core\Lang;
use App\Core\Session;

/** Escape for HTML text and quoted attributes. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Path prefix when the shop is installed in a sub-folder ('' at the domain root). */
function base_path(): string
{
    static $base = null;
    return $base ??= rtrim((string) parse_url((string) Env::get('APP_URL', ''), PHP_URL_PATH), '/');
}

/** Shop text in the visitor's language. @param array<string,string|int|float> $values */
function t(string $text, array $values = []): string
{
    return Lang::get($text, $values);
}

/**
 * Link inside the site. Shop pages get the current language in front (/fr/shop).
 * @param array<string,mixed> $query
 */
function url(string $path = '/', array $query = []): string
{
    $path = ltrim($path, '/');
    if (!preg_match('#^(admin|assets|uploads)(/|$)#', $path)) {
        // A link pasted from the shop may already carry a language: use the visitor's instead.
        $path = ltrim(Lang::prefix() . '/' . preg_replace('#^(fr|ar|en)(/|$)#', '', $path), '/');
    }
    $url = base_path() . '/' . $path;
    return $query ? $url . '?' . http_build_query($query) : $url;
}

/** Absolute URL, for emails and social tags. */
function full_url(string $path = '/'): string
{
    return rtrim((string) Env::get('APP_URL', ''), '/') . '/' . ltrim($path, '/');
}

/** Asset URL with a version so browsers can cache for a long time. */
function asset(string $path): string
{
    $file = BASE_PATH . '/public/assets/' . $path;
    return url('assets/' . $path) . (is_file($file) ? '?v=' . filemtime($file) : '');
}

/** URL of a stored image. Uploads have a smaller "-thumb" twin; bundled SVGs do not. */
function image_url(?string $path, bool $thumb = false): string
{
    if (!$path) {
        return asset('brand/placeholder.svg');
    }
    if ($thumb && str_starts_with($path, 'uploads/')) {
        $path = preg_replace('/\.webp$/', '-thumb.webp', $path);
    }
    return url($path);
}

/** Only allow links to this shop or to http(s) sites (blocks javascript: and friends). */
function safe_link(?string $link): string
{
    $link = trim((string) $link);
    if (preg_match('#^https?://#i', $link)) {
        return $link;
    }
    return str_starts_with($link, '/') && !str_starts_with($link, '//') ? url($link) : url('/');
}

/** Link that opens WhatsApp with a ready message: to the shop, or to the number given. Empty when there is no number. */
function whatsapp_link(string $text = '', ?string $phone = null): string
{
    $phone ??= App\Models\Setting::get('whatsapp_number');
    if ($phone === '') {
        return '';
    }
    return 'https://wa.me/' . preg_replace('/^0/', '213', $phone) . ($text === '' ? '' : '?text=' . rawurlencode($text));
}

function money(float|int|string|null $amount): string
{
    $amount = (float) $amount;
    $number = number_format(abs($amount), fmod($amount, 1.0) == 0.0 ? 0 : 2, ',', "\u{202F}");
    // The invisible marks keep the minus sign in front of the number in Arabic too.
    return ($amount < 0 ? "\u{2066}−$number\u{2069}" : $number) . "\u{00A0}" . t('DA');
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(CSRF::token()) . '">';
}

/** Previously submitted value after a failed validation. */
function old(string $key, mixed $default = ''): mixed
{
    return Session::old($key, $default);
}

function field_error(string $key): string
{
    $message = Session::error($key);
    return $message ? '<p class="field-error" id="' . e($key) . '-error">' . e($message) . '</p>' : '';
}

/** A phone link that also works from abroad: 0782… becomes +213782… */
function tel_link(string $phone): string
{
    return 'tel:' . preg_replace('/^0(?=\d{8,9}$)/', '+213', preg_replace('/[^\d+]/', '', $phone));
}

/** The address of a Google map, from the address itself or from the whole code Google gives to copy. '' when it is something else. */
function map_address(string $pasted): string
{
    $address = preg_match('/\ssrc="([^"]+)"/i', $pasted, $m) ? html_entity_decode($m[1], ENT_QUOTES) : trim($pasted);
    return preg_match('#^https://www\.google\.com/maps/embed\?pb=[\w!.:%+\-]+$#D', $address) ? $address : '';
}

/** The map of the shop: what to show, and where "Directions" goes. @return array{embed:string,link:string}|null */
function shop_map(): ?array
{
    $address = map_address(App\Models\Setting::get('map_url'));
    if ($address === '') {
        return null;
    }
    // Drawn map instead of satellite, in the visitor's language.
    $embed = preg_replace(['/!5e\d/', '/!1s[a-z]{2}!2s/'], ['!5e0', '!1s' . App\Core\Lang::locale() . '!2s'], $address);
    // Google's number for the place opens its own page, with directions. Without one, keep to the coordinates.
    if (preg_match('/!1s0x[0-9a-f]+(?::|%3A)0x([0-9a-f]{1,16})!/i', $address, $m)) {
        return ['embed' => $embed, 'link' => 'https://www.google.com/maps?cid=' . sprintf('%u', unpack('J', hex2bin(str_pad($m[1], 16, '0', STR_PAD_LEFT)))[1])];
    }
    return preg_match('/!2d(-?[\d.]+)!3d(-?[\d.]+)/', $address, $m) ? ['embed' => $embed, 'link' => "https://www.google.com/maps/search/?api=1&query=$m[2],$m[1]"] : null;
}

/** ARIA attributes for a field that failed validation. */
function invalid(string $key): string
{
    return Session::error($key) ? ' aria-invalid="true" aria-describedby="' . e($key) . '-error"' : '';
}

function slugify(string $text): string
{
    $ascii = function_exists('transliterator_transliterate')
        ? transliterator_transliterate('Any-Latin; Latin-ASCII', $text)
        : iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
    $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower((string) $ascii)), '-');
    return substr($slug, 0, 150) ?: 'item-' . bin2hex(random_bytes(3));
}

function format_date(?string $date, string $format = 'd/m/Y'): string
{
    return $date ? date($format, strtotime($date)) : '';
}

/** "21 December 2026" in the visitor's language. */
function long_date(string $date): string
{
    $time = strtotime($date);
    return date('j', $time) . ' ' . t(date('F', $time)) . ' ' . date('Y', $time);
}

/** Known colour names in the visitor's language; others as the shop typed them. */
function color_name(string $color): string
{
    static $index = null;
    if ($index === null) {
        foreach ((require BASE_PATH . '/app/Lang/names.php')['colors'] as $fr => [$en, $ar]) {
            $index[mb_strtolower($fr)] = $index[mb_strtolower($en)] = $index[$ar] = compact('fr', 'en', 'ar');
        }
    }
    return $index[mb_strtolower($color)][Lang::locale()] ?? $color;
}

/** Wilayas are stored in French, as couriers write them. */
function wilaya_name(string $name): string
{
    static $arabic = null;
    if (Lang::locale() !== 'ar') {
        return $name;
    }
    $arabic ??= (require BASE_PATH . '/app/Lang/names.php')['wilayas'];
    return $arabic[$name] ?? $name;
}

function time_ago(string $date): string
{
    $s = max(0, time() - strtotime($date));
    return match (true) {
        $s < 60 => t('just now'),
        $s < 3600 => t(':n min ago', ['n' => intdiv($s, 60)]),
        $s < 86400 => t(':n h ago', ['n' => intdiv($s, 3600)]),
        $s < 604800 => t(':n d ago', ['n' => intdiv($s, 86400)]),
        default => format_date($date),
    };
}

/** Sort key so sizes read 36, 38 … XS, S, M, L, XL. */
function size_rank(string $size): int
{
    $order = ['XXS' => 100, 'XS' => 101, 'S' => 102, 'M' => 103, 'L' => 104, 'XL' => 105, 'XXL' => 106, '2XL' => 106, '3XL' => 107, '4XL' => 108];
    $key = strtoupper(trim($size));
    if (isset($order[$key])) {
        return $order[$key];
    }
    return preg_match('/^\d+/', $key, $m) ? 10 + min(80, (int) $m[0]) : 200;
}

/** Split a headline into up to three lines of similar length. @return list<string> */
function headline(string $text): array
{
    $words = preg_split('/\s+/u', trim($text)) ?: [];
    $count = count($words);
    if ($count < 3) {
        return $words;
    }
    $best = [];
    $bestScore = INF;
    for ($a = 1; $a < $count - 1; $a++) {
        for ($b = $a + 1; $b < $count; $b++) {
            $lines = [implode(' ', array_slice($words, 0, $a)), implode(' ', array_slice($words, $a, $b - $a)), implode(' ', array_slice($words, $b))];
            $score = array_sum(array_map(static fn ($line) => mb_strlen($line) ** 2, $lines));
            if ($score < $bestScore) {
                [$best, $bestScore] = [$lines, $score];
            }
        }
    }
    return $best;
}

/** Inline SVG icon (24px grid, inherits text colour). */
function icon(string $name, string $class = 'size-6'): string
{
    static $paths = [
        'bag' => '<path d="M5 8h14l-1 12H6L5 8Z"/><path d="M9 8V7a3 3 0 0 1 6 0v1"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4.500 20.500c.8-4 3.700-6 7.500-6s6.700 2 7.500 6"/>',
        'search' => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
        'bell' => '<path d="M6 16V11a6 6 0 0 1 12 0v5l1.5 2h-15L6 16Z"/><path d="M10 21h4"/>',
        'chevron' => '<path d="m9 6 6 6-6 6"/>',
        'filter' => '<path d="M4 7h16M7 12h10M10 17h4"/>',
        'check' => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        'trash' => '<path d="M5 7h14M10 7V4h4v3M7 7l1 13h8l1-13"/>',
        'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17" cy="7" r=".6" fill="currentColor"/>',
        'facebook' => '<path d="M14 21v-7.5h2.8l.5-3.5H14V8c0-1.100.6-1.800 1.900-1.800h1.600V3.200C17 3.100 16.100 3 15.200 3 12.600 3 11 4.600 11 7.400V10H8v3.500h3V21Z" fill="currentColor" stroke="none"/>',
        'tiktok' => '<path d="M16.200 3h-3.100v12.300a2.500 2.500 0 1 1-1.800-2.400V9.700a5.700 5.700 0 1 0 4.900 5.600V9.100A7 7 0 0 0 20 10.200V7.100a3.900 3.900 0 0 1-3.800-4.100Z" fill="currentColor" stroke="none"/>',
        'expand' => '<path d="M14 4h6v6M10 20H4v-6M20 4l-7 7M4 20l7-7"/>',
        'move' => '<path d="M12 3v18M3 12h18M9 6l3-3 3 3M9 18l3 3 3-3M6 9l-3 3 3 3M18 9l3 3-3 3"/>',
        'heart' => '<path d="M12 20.500S3.500 15.600 3.500 9.400A4.700 4.700 0 0 1 12 6.700a4.700 4.700 0 0 1 8.500 2.700c0 6.200-8.500 11.100-8.500 11.100Z"/>',
        'whatsapp' => '<path d="M4 20l1.200-4.100A8.300 8.300 0 1 1 8.300 19L4 20Z"/><path d="M9 8.200c-.5.4-.8 1-.7 1.700.3 2.700 3 5.500 5.700 5.900.8.1 1.500-.3 1.900-.9l-1.900-1.400-1 .7c-1.100-.5-1.900-1.300-2.400-2.400l.7-1L10 8.500 9 8.200Z" fill="currentColor" stroke="none"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
    ];
    return '<svg class="' . e($class) . ' shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
}

/**
 * Label + input + hint + error, wired together for screen readers.
 * @param array<string,scalar> $attrs extra input attributes; type "textarea" renders a textarea
 */
function field(string $name, string $label, mixed $value = '', array $attrs = [], string $hint = ''): string
{
    $type = (string) ($attrs['type'] ?? 'text');
    unset($attrs['type']);
    $html = '';
    foreach ($attrs as $key => $attr) {
        $html .= $attr === false ? '' : ($attr === true ? " $key" : " $key=\"" . e($attr) . '"');
    }
    $value = $type === 'password' ? '' : old($name, $value);
    $value = is_scalar($value) ? $value : '';
    $describe = invalid($name) ?: ($hint ? ' aria-describedby="' . e($name) . '-hint"' : '');
    $common = 'id="' . e($name) . '" name="' . e($name) . '" class="input"' . $html . $describe;
    $optional = empty($attrs['required']) && empty($attrs['data-required']) ? ' <span class="optional">' . e(t('(optional)')) . '</span>' : '';
    return '<div class="field"><label for="' . e($name) . '">' . e($label) . $optional . '</label>'
        . ($type === 'textarea' ? "<textarea $common>" . e($value) . '</textarea>' : '<input type="' . e($type) . "\" $common value=\"" . e($value) . '">')
        . ($hint ? '<p class="hint" id="' . e($name) . '-hint">' . e($hint) . '</p>' : '')
        . field_error($name) . '</div>';
}
