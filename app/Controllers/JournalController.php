<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;

final class JournalController extends Controller
{
    public function index(): void
    {
        $this->view('journal/index', ['title' => t('Journal'), 'description' => t('Sizing help, care advice and shop news.'), 'articles' => Post::articles()]);
    }

    public function show(string $slug): void
    {
        $post = $this->findOr404(Post::findArticle($slug));
        $this->view('journal/show', ['title' => $post['title'], 'description' => $post['excerpt'], 'ogImage' => $post['image'], 'post' => $post]);
    }
}
