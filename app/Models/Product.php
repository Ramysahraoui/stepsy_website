<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;
use App\Services\Veil;

final class Product extends Model
{
    protected const TABLE = 'products';
    public const TRANSLATABLE = ['name' => ['Name', 150], 'description' => ['Description', 5000], 'fabric' => ['Fabric', 255], 'care' => ['Care', 255], 'fabric_note' => ['About the fabric', 1200]];
    public const PER_PAGE = 12;

    /** The texts this shop can store: the fabric note needs database/upgrade-outfits.sql. */
    public static function translatable(): array
    {
        return Outfit::installed() ? self::TRANSLATABLE : array_diff_key(self::TRANSLATABLE, ['fabric_note' => 1]);
    }

    private static function card(): string
    {
        return 'SELECT p.*,
            (SELECT path FROM product_images i WHERE i.product_id = p.id ORDER BY i.sort_order, i.id LIMIT 1) AS image,
            (SELECT path FROM product_images i WHERE i.product_id = p.id ORDER BY i.sort_order, i.id LIMIT 1 OFFSET 1) AS second_image,
            (SELECT COALESCE(SUM(stock), 0) FROM product_variants v WHERE v.product_id = p.id) AS stock, ' . self::isPrivate('p.id') . '
            FROM products p';
    }

    /** SQL: does this product belong to a private collection? Its photos are then covered everywhere in the shop. */
    public static function isPrivate(string $productId): string
    {
        return (Database::has('collections', 'is_private')
            ? "EXISTS (SELECT 1 FROM collection_product pcp JOIN collections pc ON pc.id = pcp.collection_id WHERE pcp.product_id = $productId AND pc.is_private = 1)"
            : '0') . ' AS is_private';
    }

    /**
     * Storefront listing.
     * @param array{category?:string,size?:string,min?:?float,max?:?float,above?:?float,available?:bool,q?:string,sort?:string} $filters
     * @return array{items:array,total:int,pages:int,page:int}
     */
    public static function search(array $filters, int $page = 1): array
    {
        $where = ['p.is_published = 1'];
        $params = [];
        if (!empty($filters['category'])) {
            $where[] = 'EXISTS (SELECT 1 FROM category_product cp JOIN categories c ON c.id = cp.category_id
                        WHERE cp.product_id = p.id AND c.slug = ? AND c.is_active = 1)';
            $params[] = $filters['category'];
        }
        if (!empty($filters['size'])) {
            $where[] = 'EXISTS (SELECT 1 FROM product_variants v WHERE v.product_id = p.id AND v.size = ? AND v.stock > 0)';
            $params[] = $filters['size'];
        }
        if (isset($filters['min'])) {
            $where[] = 'p.price >= ?';
            $params[] = $filters['min'];
        }
        if (isset($filters['above'])) {
            $where[] = 'p.price > ?';
            $params[] = $filters['above'];
        }
        if (!empty($filters['available'])) {
            $where[] = 'EXISTS (SELECT 1 FROM product_variants v WHERE v.product_id = p.id AND v.stock > 0)';
        }
        if (isset($filters['max'])) {
            $where[] = 'p.price <= ?';
            $params[] = $filters['max'];
        }
        // Every word must match somewhere: "red check" finds the check pyjama in red.
        foreach (array_slice(preg_split('/\s+/u', $filters['q'] ?? '', -1, PREG_SPLIT_NO_EMPTY) ?: [], 0, 6) as $word) {
            $like = '%' . addcslashes($word, '\\%_') . '%';
            $translated = static fn (string $table): string => "CAST(JSON_EXTRACT($table.translations, '$.*.*') AS CHAR) COLLATE utf8mb4_unicode_ci LIKE ?";
            $colors = self::colorsNamed($word);
            $where[] = '(p.name LIKE ? OR p.description LIKE ? OR p.fabric LIKE ? OR ' . $translated('p') . '
                OR EXISTS (SELECT 1 FROM product_variants v WHERE v.product_id = p.id
                           AND (v.color LIKE ?' . str_repeat(' OR v.color = ?', count($colors)) . '))
                OR EXISTS (SELECT 1 FROM category_product cp JOIN categories c ON c.id = cp.category_id
                           WHERE cp.product_id = p.id AND c.is_active = 1 AND (c.name LIKE ? OR ' . $translated('c') . ')))';
            array_push($params, $like, $like, $like, $like, $like, ...$colors, ...[$like, $like]);
        }
        $order = match ($filters['sort'] ?? '') {
            'price_asc' => 'p.price ASC, p.id DESC',
            'price_desc' => 'p.price DESC, p.id DESC',
            default => 'p.created_at DESC, p.id DESC',
        };
        $sqlWhere = ' WHERE ' . implode(' AND ', $where);
        $total = (int) Database::value('SELECT COUNT(*) FROM products p' . $sqlWhere, $params);
        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        $page = min($page, $pages);
        $items = Database::all(
            self::card() . $sqlWhere . " ORDER BY $order LIMIT ? OFFSET ?",
            [...$params, self::PER_PAGE, ($page - 1) * self::PER_PAGE]
        );
        return ['items' => self::withColors($items), 'total' => $total, 'pages' => $pages, 'page' => $page];
    }

    public static function featured(int $limit = 4): array
    {
        return self::withColors(Database::all(
            self::card() . ' WHERE p.is_published = 1 AND p.is_featured = 1 ORDER BY p.updated_at DESC, p.id LIMIT ?', [$limit]
        ));
    }

    public static function newest(int $limit = 8): array
    {
        return self::withColors(Database::all(
            self::card() . ' WHERE p.is_published = 1 ORDER BY p.created_at DESC, p.id DESC LIMIT ?', [$limit]
        ));
    }

    /** Pieces of one collection, the favourites first. */
    public static function inCollection(int $collectionId): array
    {
        return self::withColors(Database::all(
            self::card() . ' JOIN collection_product cp ON cp.product_id = p.id
             WHERE cp.collection_id = ? AND p.is_published = 1 ORDER BY p.is_featured DESC, p.created_at DESC, p.id DESC', [$collectionId]
        ));
    }

    /** The published products among these ids, in the same order. @param list<int> $ids */
    public static function pick(array $ids): array
    {
        if (!$ids) {
            return [];
        }
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $rows = Database::all(self::card() . " WHERE p.is_published = 1 AND p.id IN ($marks)", $ids);
        $place = array_flip($ids);
        usort($rows, static fn ($a, $b) => $place[$a['id']] <=> $place[$b['id']]);
        return self::withColors($rows);
    }

    /** Every product with its cover, for the dashboard's pickers. */
    public static function choices(): array
    {
        return Database::all(self::card() . ' ORDER BY p.name');
    }

    public static function related(int $productId, int $limit = 4): array
    {
        return self::withColors(Database::all(
            self::card() . ' WHERE p.is_published = 1 AND p.id <> ? AND EXISTS (
                SELECT 1 FROM category_product a JOIN category_product b ON a.category_id = b.category_id
                WHERE a.product_id = p.id AND b.product_id = ?) ORDER BY p.is_featured DESC, p.created_at DESC LIMIT ?',
            [$productId, $productId, $limit]
        ));
    }

    public static function findPublished(string $slug): ?array
    {
        return self::localize(Database::first('SELECT p.*, ' . self::isPrivate('p.id') . ' FROM products p WHERE p.slug = ? AND p.is_published = 1', [$slug]));
    }

    /** Stored (French) colours whose name in any language contains this word. @return list<string> */
    private static function colorsNamed(string $word): array
    {
        $found = [];
        foreach ((require BASE_PATH . '/app/Lang/names.php')['colors'] as $color => $names) {
            if (mb_stripos(implode(' ', $names), $word) !== false) {
                $found[] = $color;
            }
        }
        return $found;
    }

    /** Admin list with search and paging. */
    public static function adminList(string $q, int $page, int $perPage = 20): array
    {
        $like = '%' . addcslashes($q, '\\%_') . '%';
        $total = (int) Database::value('SELECT COUNT(*) FROM products WHERE name LIKE ?', [$like]);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        return [
            'items' => Database::all(self::card() . ' WHERE p.name LIKE ? ORDER BY p.created_at DESC, p.id DESC LIMIT ? OFFSET ?', [$like, $perPage, ($page - 1) * $perPage]),
            'total' => $total, 'pages' => $pages, 'page' => $page,
        ];
    }

    public static function images(int $id): array
    {
        return Database::all('SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order, id', [$id]);
    }

    /** Variants ordered by colour as entered, then by wearable size. */
    public static function variants(int $id): array
    {
        $rows = Database::all('SELECT * FROM product_variants WHERE product_id = ? ORDER BY id', [$id]);
        $colors = array_flip(array_values(array_unique(array_column($rows, 'color'))));
        usort($rows, static fn ($a, $b) => [$colors[$a['color']], size_rank($a['size'])] <=> [$colors[$b['color']], size_rank($b['size'])]);
        return $rows;
    }

    /** @return list<int> */
    public static function categoryIds(int $id): array
    {
        return array_map('intval', array_column(Database::all('SELECT category_id FROM category_product WHERE product_id = ?', [$id]), 'category_id'));
    }

    public static function syncCategories(int $id, array $categoryIds): void
    {
        Database::run('DELETE FROM category_product WHERE product_id = ?', [$id]);
        foreach (array_unique($categoryIds) as $categoryId) {
            Database::run('INSERT INTO category_product (category_id, product_id) SELECT id, ? FROM categories WHERE id = ?', [$id, $categoryId]);
        }
    }

    /** Every size used by a product, sold out or not. @return list<string> */
    public static function sizes(): array
    {
        return array_column(Database::all('SELECT DISTINCT size FROM product_variants'), 'size');
    }

    /** @return list<string> */
    public static function availableSizes(): array
    {
        $sizes = array_column(Database::all(
            'SELECT DISTINCT v.size FROM product_variants v JOIN products p ON p.id = v.product_id WHERE p.is_published = 1 AND v.stock > 0'
        ), 'size');
        usort($sizes, static fn ($a, $b) => [size_rank($a), $a] <=> [size_rank($b), $b]);
        return $sizes;
    }

    /** Variants with their product, for the cart. Only what can be bought right now. Names are in French. */
    public static function purchasable(array $variantIds, bool $lock = false): array
    {
        if (!$variantIds) {
            return [];
        }
        $marks = implode(',', array_fill(0, count($variantIds), '?'));
        $rows = Database::all(
            "SELECT v.id AS variant_id, v.product_id, v.size, v.color, v.stock, p.name, p.translations, p.slug, p.price, p.low_stock_threshold, " . self::isPrivate('p.id') . ",
                COALESCE((SELECT path FROM product_images i WHERE i.product_id = p.id AND i.color = v.color ORDER BY i.sort_order, i.id LIMIT 1),
                         (SELECT path FROM product_images i WHERE i.product_id = p.id ORDER BY i.sort_order, i.id LIMIT 1)) AS image
             FROM product_variants v JOIN products p ON p.id = v.product_id
             WHERE p.is_published = 1 AND v.id IN ($marks) ORDER BY v.id" . ($lock ? ' FOR UPDATE' : ''),
            array_values($variantIds)
        );
        return array_column($rows, null, 'variant_id');
    }

    public static function lowStock(int $limit = 8): array
    {
        return Database::all(
            'SELECT v.*, p.name FROM product_variants v JOIN products p ON p.id = v.product_id
             WHERE p.is_published = 1 AND v.stock <= p.low_stock_threshold ORDER BY v.stock, p.name LIMIT ?', [$limit]
        );
    }

    /** Add the colour swatches shown on cards with a single extra query. */
    private static function withColors(array $products): array
    {
        if (!$products) {
            return [];
        }
        $ids = array_column($products, 'id');
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $colors = [];
        foreach (Database::all("SELECT product_id, color, MIN(color_hex) AS hex FROM product_variants WHERE product_id IN ($marks) GROUP BY product_id, color ORDER BY MIN(id)", $ids) as $row) {
            $colors[$row['product_id']][] = $row;
        }
        foreach ($products as &$product) {
            $product['colors'] = $colors[$product['id']] ?? [];
        }
        unset($product);
        return array_map(static fn ($p) => Veil::cover(self::localize($p)), $products);
    }
}
