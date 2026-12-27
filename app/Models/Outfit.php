<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** The pieces the owner chose to go with a product: the robe over the pyjama. */
final class Outfit
{
    public const MAX = 6;

    /** False until database/upgrade-outfits.sql is imported. */
    public static function installed(): bool
    {
        return Database::has('products', 'look_image') && Database::has('product_matches', 'match_id');
    }

    /** @return list<int> */
    public static function ids(int $productId): array
    {
        return self::installed()
            ? array_map('intval', array_column(Database::all('SELECT match_id FROM product_matches WHERE product_id = ? ORDER BY sort_order, match_id', [$productId]), 'match_id'))
            : [];
    }

    /** Published pieces, each with the sizes that can be bought now. */
    public static function of(int $productId): array
    {
        return array_map(self::withSizes(...), Product::pick(self::ids($productId)));
    }

    public static function withSizes(array $piece): array
    {
        $piece['variants'] = array_values(array_filter(Product::variants((int) $piece['id']), static fn ($v) => (int) $v['stock'] > 0));
        return $piece;
    }

    /** @param list<int> $matchIds */
    public static function sync(int $productId, array $matchIds): void
    {
        Database::run('DELETE FROM product_matches WHERE product_id = ?', [$productId]);
        foreach (array_slice(array_values(array_unique(array_diff($matchIds, [$productId]))), 0, self::MAX) as $i => $id) {
            Database::run('INSERT INTO product_matches (product_id, match_id, sort_order) SELECT ?, id, ? FROM products WHERE id = ?', [$productId, $i, $id]);
        }
    }
}
