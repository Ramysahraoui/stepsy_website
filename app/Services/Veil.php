<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Session;

/**
 * Private collections: their photos are never sent to the browser until the visitor asks to see them.
 * Her choice lasts for this visit, on this device, and she can cover them again.
 */
final class Veil
{
    public const COVER = 'assets/collections/veil.webp';

    public static function lifted(): bool
    {
        return (bool) Session::get('veil_lifted', false);
    }

    public static function set(bool $lifted): void
    {
        if ($lifted) {
            Session::set('veil_lifted', true);
            Session::flash('veil_lifting', true); // the next page plays the silk sliding away
        } else {
            Session::forget('veil_lifted');
        }
    }

    /** Swap the photos of a private product for the satin. */
    public static function cover(array $product): array
    {
        $product['is_covered'] = !empty($product['is_private']) && !self::lifted();
        if ($product['is_covered']) {
            $product['image'] = self::COVER;
            $product['second_image'] = null;
        }
        return $product;
    }

    /** The full-screen photo of a private collection becomes plain satin too. */
    public static function collection(array $collection): array
    {
        if (!empty($collection['is_private']) && !self::lifted()) {
            $collection['image'] = null;
        }
        return $collection;
    }
}
