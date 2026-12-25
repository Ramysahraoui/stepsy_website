<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\Setting;

/** Gift wrapping, discreet parcels and the size guide. Each one exists only once the owner has filled it in. */
final class Extras
{
    public const MEASURES = ['bust' => 'Bust', 'waist' => 'Waist', 'hips' => 'Hips'];

    /** False until database/upgrade-service.sql is imported. */
    public static function installed(): bool
    {
        return Database::has('orders', 'gift_fee');
    }

    /** Price of the wrapping, 0 when it is free, null when the shop does not offer it. */
    public static function giftPrice(): ?float
    {
        $price = Setting::get('gift_price');
        return $price !== '' && self::installed() ? (float) $price : null;
    }

    public static function discreet(): bool
    {
        return Setting::get('discreet_parcel') === '1' && self::installed();
    }

    /** @return list<array{size:string,bust:string,waist:string,hips:string}> */
    public static function sizeGuide(): array
    {
        return json_decode(Setting::get('size_guide', '[]'), true) ?: [];
    }

    /** Only the sizes this product comes in. @param list<string> $sizes */
    public static function guideFor(array $sizes): array
    {
        $sizes = array_map('mb_strtoupper', $sizes);
        return array_values(array_filter(self::sizeGuide(), static fn ($row) => in_array(mb_strtoupper($row['size']), $sizes, true)));
    }
}
