<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Post;
use App\Models\Product;
use App\Services\Showcase;

final class HomeController extends Controller
{
    public function index(): void
    {
        $banners = Banner::active();
        $this->view('home', [
            'title' => null,
            'overPhoto' => true,
            'hero' => array_shift($banners),
            'promos' => $banners,
            'categories' => Category::active(),
            'still' => Showcase::still(),
            'collection' => Collection::active()[0] ?? null,
            'selections' => array_slice(Collection::active(), 1, 5),
            'packaging' => Showcase::packaging(),
            'featured' => Product::featured(4),
            'newest' => Product::newest(8),
            'articles' => Post::articles(2),
        ]);
    }
}
