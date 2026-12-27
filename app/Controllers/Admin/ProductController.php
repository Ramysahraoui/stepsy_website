<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Category;
use App\Models\Outfit;
use App\Models\Product;
use App\Models\StockRequest;
use App\Services\ImageUploader;
use App\Services\UploadException;

final class ProductController extends Controller
{
    protected string $layout = 'admin';

    public function index(): void
    {
        $q = mb_substr($this->query('q'), 0, 80);
        $this->view('admin/products/index', ['title' => t('Products'), 'q' => $q, 'results' => Product::adminList($q, $this->page())]);
    }

    public function create(): void
    {
        $this->form(null);
    }

    public function edit(int $id): void
    {
        $this->form($this->findOr404(Product::find($id)));
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function update(int $id): void
    {
        $this->save($this->findOr404(Product::find($id)));
    }

    public function togglePublish(int $id): void
    {
        $product = $this->findOr404(Product::find($id));
        Product::update($id, ['is_published' => (int) !$product['is_published']]);
        Session::flash('success', t($product['is_published'] ? t('“:name” is unpublished.') : t('“:name” is published.'), ['name' => $product['name']]));
        self::redirect('/admin/products');
    }

    public function destroy(int $id): void
    {
        $product = $this->findOr404(Product::find($id));
        $images = Product::images($id);
        Product::delete($id);
        array_map(ImageUploader::delete(...), [...array_column($images, 'path'), $product['fabric_image'] ?? null, $product['look_image'] ?? null]);
        Session::flash('success', t('“:name” is deleted.', ['name' => $product['name']]));
        self::redirect('/admin/products');
    }

    private function form(?array $product): void
    {
        $id = (int) ($product['id'] ?? 0);
        $old = Session::hasOld();
        $variants = $old ? array_values(array_filter((array) old('variants', []), 'is_array')) : ($id ? Product::variants($id) : []);
        $this->view('admin/products/form', [
            'title' => $product ? $product['name'] : t('New product'),
            'product' => $product,
            'categories' => Category::withCounts(),
            'selected' => $old ? array_map('intval', array_filter((array) old('categories', []), 'is_string')) : ($id ? Product::categoryIds($id) : []),
            'images' => $id ? Product::images($id) : [],
            'variants' => $variants,
            'matches' => $old ? array_map('intval', array_filter((array) old('matches', []), 'is_string')) : Outfit::ids($id),
        ]);
    }

    private function save(?array $product): void
    {
        $id = (int) ($product['id'] ?? 0);
        $formUrl = $id ? "/admin/products/$id" : '/admin/products/new';
        $v = new Validator($_POST);
        $data = [
            'name' => $v->text('name', t('a name'), 150),
            'description' => $v->text('description', t('a description'), 5000),
            'fabric' => $v->text('fabric', t('the fabric'), 255, false),
            'care' => $v->text('care', t('the care advice'), 255, false),
            'price' => $v->number('price', t('the price'), 1, 9999999),
            'compare_at_price' => $v->number('compare_at_price', t('the old price'), 1, 9999999, false),
            'low_stock_threshold' => (int) $v->number('low_stock_threshold', t('the low-stock level'), 0, 1000),
            'is_published' => (int) isset($_POST['is_published']),
            'is_featured' => (int) isset($_POST['is_featured']),
            'translations' => $this->translationsFrom($v, Product::translatable()),
        ];
        if (Outfit::installed()) {
            $data['fabric_note'] = $v->text('fabric_note', t('the text about the fabric'), 1200, false);
        }
        if ($data['compare_at_price'] && $data['price'] && $data['compare_at_price'] <= $data['price']) {
            $v->fail('compare_at_price', t('The old price must be higher than the price. Leave it empty if there is no discount.'));
        }
        $variants = $this->variants($v);
        if (!$v->passes()) {
            if (ImageUploader::files('images') || ImageUploader::files('fabric_image') || ImageUploader::files('look_image')) {
                Session::flash('info', t('Choose your new images again: browsers do not keep them after an error.'));
            }
            $this->backWithErrors($formUrl, $v);
        }
        $uploads = $single = [];
        $field = 'images';
        try {
            $uploads = ImageUploader::storeAll(ImageUploader::files('images'));
            foreach (Outfit::installed() ? ['fabric_image', 'look_image'] : [] as $field) {
                if ($file = array_slice(ImageUploader::files($field), 0, 1)) {
                    $single[$field] = ImageUploader::storeAll($file)[0];
                } elseif (isset($_POST["remove_$field"])) {
                    $single[$field] = null;
                }
            }
        } catch (UploadException $e) {
            array_map(ImageUploader::delete(...), [...$uploads, ...array_values($single)]);
            $v->fail($field, $e->getMessage());
            $this->backWithErrors($formUrl, $v);
        }
        $data += $single;

        try {
            $removed = [];
            $id = Database::transaction(function () use ($id, $data, $variants, $uploads, &$removed): int {
                // The web address stays the same after a rename so shared links keep working.
                $id ? Product::update($id, $data) : $id = Product::create($data + ['slug' => Product::uniqueSlug($data['name'])]);
                if (Outfit::installed()) {
                    Outfit::sync($id, array_map('intval', array_filter((array) ($_POST['matches'] ?? []), 'is_string')));
                }
                Product::syncCategories($id, array_map('intval', array_filter((array) ($_POST['categories'] ?? []), 'is_string')));
                $this->saveVariants($id, $variants);
                $removed = $this->saveImages($id, $uploads);
                return $id;
            });
        } catch (\Throwable $e) {
            array_map(ImageUploader::delete(...), [...$uploads, ...array_values($single)]);
            throw $e;
        }
        array_map(ImageUploader::delete(...), [...$removed, ...array_values(array_intersect_key($product ?? [], $single))]);
        Session::flash('success', t('“:name” is saved.', ['name' => $data['name']]));
        self::redirect("/admin/products/$id");
    }

    /** @return list<array<string,mixed>> */
    private function variants(Validator $v): array
    {
        $rows = [];
        $seen = [];
        foreach ((array) ($_POST['variants'] ?? []) as $row) {
            if (!is_array($row)) {
                continue;
            }
            $row = array_map(static fn ($x) => is_string($x) ? trim($x) : '', $row) + ['id' => '', 'size' => '', 'color' => '', 'color_hex' => '', 'stock' => '', 'stock_was' => '0'];
            if ($row['size'] === '' && $row['color'] === '') {
                continue;
            }
            $key = mb_strtolower($row['size'] . '|' . $row['color']);
            $error = match (true) {
                $row['size'] === '' || $row['color'] === '' => t('Every option needs a colour and a size.'),
                mb_strlen($row['size']) > 20 || mb_strlen($row['color']) > 40 => t('Keep sizes under 20 characters and colours under 40.'),
                !preg_match('/^#[0-9a-f]{6}$/iD', $row['color_hex']) => t('Pick a swatch for every colour.'),
                !ctype_digit($row['stock']) || strlen($row['stock']) > 6 => t('Stock must be a whole number, 0 or more.'),
                isset($seen[$key]) => t(':option is listed twice.', ['option' => $row['color'] . ', ' . t('size :size', ['size' => $row['size']])]),
                default => null,
            };
            if ($error) {
                $v->fail('variants', $error);
            }
            $seen[$key] = true;
            $rows[] = $row;
        }
        if (!$rows) {
            $v->fail('variants', t('Add at least one colour and size.'));
        }
        return $rows;
    }

    private function saveVariants(int $productId, array $rows): void
    {
        $existing = array_column(Database::all('SELECT * FROM product_variants WHERE product_id = ? FOR UPDATE', [$productId]), null, 'id');
        $kept = array_intersect(array_map(static fn ($r) => (int) $r['id'], $rows), array_keys($existing));
        foreach (array_diff(array_keys($existing), $kept) as $gone) {
            Database::run('DELETE FROM product_variants WHERE id = ?', [$gone]);
        }
        // Park names first so swapping two rows cannot collide with the unique key.
        foreach ($kept as $id) {
            Database::run('UPDATE product_variants SET size = ? WHERE id = ?', ["~$id", $id]);
        }
        foreach ($rows as $row) {
            $id = (int) $row['id'];
            $values = [$row['size'], $row['color'], strtolower($row['color_hex'])];
            if (!isset($existing[$id])) {
                Database::run('INSERT INTO product_variants (size, color, color_hex, stock, product_id) VALUES (?, ?, ?, ?, ?)', [...$values, (int) $row['stock'], $productId]);
                continue;
            }
            // Apply the owner's change to today's stock: orders placed while the form was open still count.
            $stock = max(0, (int) $existing[$id]['stock'] + (int) $row['stock'] - (int) $row['stock_was']);
            Database::run('UPDATE product_variants SET size = ?, color = ?, color_hex = ?, stock = ? WHERE id = ?', [...$values, $stock, $id]);
            if ($stock > 0 && (int) $existing[$id]['stock'] === 0) {
                StockRequest::restocked($id);
            }
        }
    }

    /** @return list<string> files to delete once the transaction is committed */
    private function saveImages(int $productId, array $uploads): array
    {
        $removed = [];
        $input = (array) ($_POST['image'] ?? []);
        foreach (Product::images($productId) as $image) {
            $row = $input[$image['id']] ?? null;
            if (!is_array($row)) {
                continue;
            }
            if (!empty($row['delete'])) {
                Database::run('DELETE FROM product_images WHERE id = ?', [$image['id']]);
                $removed[] = $image['path'];
                continue;
            }
            Database::run('UPDATE product_images SET sort_order = ?, color = ? WHERE id = ?', [
                max(0, min(9999, (int) (is_string($row['sort_order'] ?? null) ? $row['sort_order'] : 0))),
                mb_substr(is_string($row['color'] ?? null) ? trim($row['color']) : '', 0, 40),
                $image['id'],
            ]);
        }
        $next = (int) Database::value('SELECT COALESCE(MAX(sort_order), -1) + 1 FROM product_images WHERE product_id = ?', [$productId]);
        $color = mb_substr($this->input('images_color'), 0, 40);
        $new = (array) ($_POST['new'] ?? []); // place and colour chosen for each new photo, in upload order
        foreach ($uploads as $i => $path) {
            $row = is_array($new[$i] ?? null) ? $new[$i] : [];
            $order = is_string($row['sort_order'] ?? null) && ctype_digit($row['sort_order']) ? min(9999, (int) $row['sort_order']) : $next++;
            $own = is_string($row['color'] ?? null) ? mb_substr(trim($row['color']), 0, 40) : $color;
            Database::run('INSERT INTO product_images (product_id, path, color, sort_order) VALUES (?, ?, ?, ?)', [$productId, $path, $own, $order]);
        }
        return $removed;
    }
}
