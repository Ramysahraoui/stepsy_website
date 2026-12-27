<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\View;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Outfit;
use App\Models\Product;
use App\Services\Extras;
use App\Services\Veil;

final class ShopController extends Controller
{
    public function index(): void
    {
        $filters = [
            'category' => mb_substr($this->query('category'), 0, 170),
            'size' => mb_substr($this->query('size'), 0, 20),
            'min' => $this->price('min'),
            'max' => $this->price('max'),
            'q' => mb_substr($this->query('q'), 0, 80),
            'sort' => $this->query('sort'),
        ];
        $categories = Category::active();
        $current = null;
        foreach ($categories as $category) {
            if ($category['slug'] === $filters['category']) {
                $current = $category;
            }
        }
        $data = [
            'title' => $current['name'] ?? t('All pyjamas'),
            'description' => $current['description'] ?? '',
            'filters' => $filters,
            'categories' => $categories,
            'current' => $current,
            'sizes' => Product::availableSizes(),
            'results' => Product::search($filters, $this->page()),
        ];
        // Same URL, two shapes: never let the browser cache one for the other.
        header('Vary: X-Requested-With');
        if ($this->isFetch()) {
            Session::reflash();
            header('Cache-Control: no-store');
            echo View::partial('shop/_results', $data);
            return;
        }
        $this->view('shop/index', $data);
    }

    /** Live search suggestions. */
    public function search(): void
    {
        Session::reflash();
        $q = mb_substr($this->query('q'), 0, 80);
        $results = mb_strlen($q) < 2 ? ['items' => [], 'total' => 0] : Product::search(['q' => $q]);
        $this->json([
            'total' => $results['total'],
            'items' => array_map(static fn ($p) => [
                'name' => $p['name'],
                'price' => money($p['price']),
                'image' => image_url($p['image'], true),
                'url' => url('product/' . $p['slug']),
            ], array_slice($results['items'], 0, 6)),
        ]);
    }

    public function show(string $slug): void
    {
        $product = $this->findOr404(Product::findPublished($slug));
        $id = (int) $product['id'];
        $variants = Product::variants($id);
        $private = (bool) $product['is_private'];
        $covered = $private && !Veil::lifted();
        $images = $covered ? [] : Product::images($id);
        $outfit = Outfit::of($id);
        // The photo of the outfit stays covered as long as one of its pieces is.
        $look = $outfit && !$covered && !array_filter(array_column($outfit, 'is_covered')) ? $product['look_image'] : null;
        $this->view('shop/show', [
            'title' => $product['name'],
            'description' => mb_strimwidth($product['description'], 0, 155, '…'),
            'ogImage' => $private ? null : $images[0]['path'] ?? null,
            'product' => $product,
            'images' => $images,
            'covered' => $covered,
            'guide' => Extras::guideFor(array_column($variants, 'size')),
            'variants' => $variants,
            'outfit' => $outfit,
            'look' => $look,
            'collection' => Collection::ofProduct($id),
            'related' => Product::related($id),
        ]);
    }

    private function price(string $key): ?float
    {
        $value = $this->query($key);
        return is_numeric($value) && (float) $value >= 0 && (float) $value < 1e8 ? (float) $value : null;
    }
}
