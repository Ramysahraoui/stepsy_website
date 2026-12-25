<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/** A chapter of the shop: a name, a full-screen photo, a short story and the pieces that belong to it. */
final class Collection extends Model
{
    protected const TABLE = 'collections';
    public const TRANSLATABLE = ['name' => ['Name', 80], 'tagline' => ['Line on the photo', 160], 'story' => ['Story', 3000]];

    /** False on a shop that was updated before importing database/upgrade-collections.sql: it then simply has no collections. */
    public static function installed(): bool
    {
        static $installed = null;
        return $installed ??= (bool) Database::value(
            "SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'collection_product'"
        );
    }

    /** Shown in the shop: switched on, with at least one piece for sale. */
    public static function active(): array
    {
        static $rows = null;
        return $rows ??= !self::installed() ? [] : array_map(self::localize(...), Database::all(
            'SELECT * FROM collections c WHERE is_active = 1 AND EXISTS (
                SELECT 1 FROM collection_product cp JOIN products p ON p.id = cp.product_id
                WHERE cp.collection_id = c.id AND p.is_published = 1)
             ORDER BY sort_order, id DESC'
        ));
    }

    public static function withCounts(): array
    {
        return Database::all(
            'SELECT c.*, COUNT(cp.product_id) AS product_count
             FROM collections c LEFT JOIN collection_product cp ON cp.collection_id = c.id
             GROUP BY c.id ORDER BY c.sort_order, c.id DESC'
        );
    }

    /** The first visible collection this product belongs to. */
    public static function ofProduct(int $productId): ?array
    {
        if (!self::active()) {
            return null;
        }
        $ids = array_column(Database::all('SELECT collection_id FROM collection_product WHERE product_id = ?', [$productId]), 'collection_id');
        foreach (self::active() as $collection) {
            if (in_array($collection['id'], $ids, false)) {
                return $collection;
            }
        }
        return null;
    }

    /** @return list<int> */
    public static function productIds(int $id): array
    {
        return array_map('intval', array_column(Database::all('SELECT product_id FROM collection_product WHERE collection_id = ?', [$id]), 'product_id'));
    }

    /** @param list<int> $productIds */
    public static function syncProducts(int $id, array $productIds): void
    {
        Database::run('DELETE FROM collection_product WHERE collection_id = ?', [$id]);
        foreach (array_unique($productIds) as $productId) {
            Database::run('INSERT INTO collection_product (collection_id, product_id) SELECT ?, id FROM products WHERE id = ?', [$id, $productId]);
        }
    }
}
