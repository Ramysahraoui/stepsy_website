<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Collection;
use App\Models\Product;

final class CollectionController extends Controller
{
    public function index(): void
    {
        $collections = Collection::active();
        if (!$collections) {
            self::redirect('/shop');
        }
        $this->view('collections/index', ['title' => t('Collections'), 'collections' => $collections]);
    }

    public function show(string $slug): void
    {
        $collections = Collection::active();
        $at = array_search($slug, array_column($collections, 'slug'), true);
        $collection = $this->findOr404($at === false ? null : $collections[$at]);
        $this->view('collections/show', [
            'title' => $collection['name'],
            'description' => mb_strimwidth($collection['tagline'] ?: $collection['story'], 0, 155, '…'),
            'ogImage' => empty($collection['is_private']) ? $collection['image'] : null,
            'overPhoto' => true,
            'collection' => $collection,
            'products' => Product::inCollection((int) $collection['id']),
            'next' => count($collections) > 1 ? $collections[($at + 1) % count($collections)] : null,
        ]);
    }
}
