<?php
declare(strict_types=1);

namespace App\Services;

/** Six-digit codes that change every 30 seconds (RFC 6238), as made by Google Authenticator and similar apps. */
final class Totp
{
    private const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    private const SECONDS = 30;

    /** 160 random bits, in the letters the apps accept. */
    public static function secret(): string
    {
        $secret = '';
        for ($i = 0; $i < 32; $i++) {
            $secret .= self::ALPHABET[random_int(0, 31)];
        }
        return $secret;
    }

    /** What the QR code holds. */
    public static function link(string $secret, string $email): string
    {
        return 'otpauth://totp/' . rawurlencode("Stepsy:$email") . '?' . http_build_query(['secret' => $secret, 'issuer' => 'Stepsy'], '', '&', PHP_QUERY_RFC3986);
    }

    /** The 30-second step this code belongs to, or 0. One step early or late is accepted, for a phone whose clock drifts. */
    public static function step(string $secret, string $code, ?int $now = null): int
    {
        $current = intdiv($now ?? time(), self::SECONDS);
        $found = 0;
        foreach ([$current - 1, $current, $current + 1] as $step) {
            if (hash_equals(self::code($secret, $step), $code)) {
                $found = $step;
            }
        }
        return $found;
    }

    public static function code(string $secret, int $step): string
    {
        $bits = '';
        foreach (str_split($secret) as $letter) {
            $bits .= sprintf('%05b', strpos(self::ALPHABET, $letter));
        }
        $key = implode('', array_map(static fn ($byte) => chr((int) bindec($byte)), str_split(substr($bits, 0, intdiv(strlen($bits), 8) * 8), 8)));
        $hash = hash_hmac('sha1', pack('J', $step), $key, true);
        $number = unpack('N', substr($hash, ord($hash[19]) & 15, 4))[1] & 0x7fffffff;
        return sprintf('%06d', $number % 1000000);
    }
}
