<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Setting;

/** The homepage photo, the gift page and the photos of the wrapping. Each stays out of the shop until the owner adds it. */
final class Showcase
{
    public const PHOTOS = ['still_image', 'gift_image', 'wrap_image', 'parcel_image'];
    public const TEXTS = ['still_title' => ['Title on the photo', 60], 'still_label' => ['Words of the link', 40], 'gift_text' => ['Text of the gift page', 1200]];

    /** The full-screen photo under the sign: one photo, a short title, one link. */
    public static function still(): ?array
    {
        return Setting::get('still_image') === '' ? null : [
            'image' => Setting::get('still_image'),
            'title' => Setting::translated('still_title'),
            'label' => Setting::translated('still_label') ?: t('Shop pyjamas'),
            'link' => Setting::get('still_link') ?: '/shop',
        ];
    }

    public static function giftPage(): bool
    {
        return Setting::get('gift_page') === '1';
    }

    /**
     * Amounts written by the owner, "4000, 7000", become three choices: up to 4000, 4000 to 7000, over 7000.
     * @return list<array{min:?int,max:?int,label:string}>
     */
    public static function budgets(): array
    {
        $steps = self::steps(Setting::get('gift_budgets'));
        if (!$steps) {
            return [];
        }
        $budgets = [['min' => null, 'max' => $steps[0], 'label' => t('Up to :price', ['price' => money($steps[0])])]];
        for ($i = 1; $i < count($steps); $i++) {
            $budgets[] = ['min' => $steps[$i - 1], 'max' => $steps[$i], 'label' => t(':from to :to', ['from' => money($steps[$i - 1]), 'to' => money($steps[$i])])];
        }
        $last = $steps[count($steps) - 1];
        return [...$budgets, ['min' => $last, 'max' => null, 'label' => t('Over :price', ['price' => money($last)])]];
    }

    /** @return list<int> sorted, without repeats */
    public static function steps(string $text): array
    {
        $steps = array_filter(array_map('intval', preg_split('/[^\d]+/', $text) ?: []));
        sort($steps);
        return array_values(array_unique($steps));
    }

    /** How a parcel leaves the shop, in photos. A photo only shows with the service it illustrates. @return list<array{image:string,title:string,text:string}> */
    public static function packaging(): array
    {
        $gift = Extras::giftPrice();
        $all = [];
        if ($gift !== null && Setting::get('wrap_image') !== '') {
            $all[] = ['image' => Setting::get('wrap_image'), 'title' => t('Gift wrapping'), 'text' => $gift > 0 ? t('Wrapped, with a handwritten card, for :price', ['price' => money($gift)]) : t('Wrapped, with a handwritten card, free of charge')];
        }
        if (Extras::discreet() && Setting::get('parcel_image') !== '') {
            $all[] = ['image' => Setting::get('parcel_image'), 'title' => t('Discreet parcel'), 'text' => t('Discreet if you ask: nothing outside says what is inside')];
        }
        return $all;
    }
}
