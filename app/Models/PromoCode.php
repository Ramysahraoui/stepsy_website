<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/** A code typed at checkout: a percentage, an amount, or the delivery. Orders copy it, so deleting one is safe. */
final class PromoCode extends Model
{
    protected const TABLE = 'promo_codes';
    public const KINDS = ['percent' => 'A percentage off', 'amount' => 'An amount off, in DA', 'delivery' => 'Free delivery'];

    /** False until database/upgrade-dashboard.sql is imported. */
    public static function installed(): bool
    {
        return Database::has('orders', 'discount');
    }

    public static function normalize(string $code): string
    {
        return mb_strtoupper(preg_replace('/\s+/u', '', $code));
    }

    /** Is there any code a customer could use today? The field stays hidden otherwise. */
    public static function anyOpen(): bool
    {
        return self::installed() && (bool) Database::value('SELECT 1 FROM promo_codes WHERE is_active = 1 AND (ends_on IS NULL OR ends_on >= CURDATE()) LIMIT 1');
    }

    /** All codes, with how often each was used and what it cost. Cancelled orders give their use back. */
    public static function withUses(): array
    {
        return Database::all(
            "SELECT p.*, COUNT(o.id) AS uses, COALESCE(SUM(o.discount), 0) AS given
             FROM promo_codes p LEFT JOIN orders o ON o.promo_code = p.code AND o.status <> 'Cancelled' GROUP BY p.id ORDER BY p.id DESC"
        );
    }

    /**
     * Can this code be used on this cart? Give the phone once it is known.
     * @return array{?array<string,mixed>,string} the code, or null and the reason
     */
    public static function check(string $code, float $subtotal, ?string $phone = null): array
    {
        $promo = $code !== '' && self::installed()
            ? Database::first('SELECT * FROM promo_codes WHERE code = ? AND is_active = 1', [self::normalize($code)])
            : null;
        if (!$promo) {
            return [null, t('This promo code does not exist.')];
        }
        if ($promo['ends_on'] !== null && $promo['ends_on'] < date('Y-m-d')) {
            return [null, t('This promo code has ended.')];
        }
        if ($promo['max_uses'] !== null && self::uses($promo['code']) >= (int) $promo['max_uses']) {
            return [null, t('This promo code has been used up.')];
        }
        if ($subtotal < (float) $promo['min_subtotal']) {
            return [null, t('This promo code works from :amount.', ['amount' => money($promo['min_subtotal'])])];
        }
        if ($phone !== null && $promo['once_per_phone'] && self::uses($promo['code'], $phone) > 0) {
            return [null, t('You already used this promo code.')];
        }
        return [$promo, ''];
    }

    /** Inside a transaction: other orders with this code wait for this one, so the last use cannot be taken twice. */
    public static function lock(string $code): void
    {
        Database::first('SELECT id FROM promo_codes WHERE code = ? FOR UPDATE', [self::normalize($code)]);
    }

    public static function discount(array $promo, float $subtotal, float $deliveryFee): float
    {
        return match ($promo['kind']) {
            'percent' => round($subtotal * (float) $promo['value'] / 100),
            'amount' => min($subtotal, (float) $promo['value']),
            'delivery' => $deliveryFee,
        };
    }

    /** What the customer was shown. If it no longer matches when she orders, she gets to see the new total first. */
    public static function terms(array $promo): string
    {
        return "{$promo['code']}|{$promo['kind']}|{$promo['value']}";
    }

    private static function uses(string $code, ?string $phone = null): int
    {
        return (int) Database::value(
            "SELECT COUNT(*) FROM orders WHERE promo_code = ? AND status <> 'Cancelled'" . ($phone === null ? '' : ' AND phone = ?'),
            $phone === null ? [$code] : [$code, $phone]
        );
    }
}
