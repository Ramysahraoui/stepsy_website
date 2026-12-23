<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Validator;
use App\Models\Post;

final class PostController extends ContentController
{
    protected string $model = Post::class;
    protected string $path = 'posts';
    protected string $singular = 'post';

    protected function rows(): array
    {
        return Post::adminList();
    }

    protected function validated(Validator $v, ?array $row): array
    {
        $type = $this->input('type') === 'announcement' ? 'announcement' : 'article';
        $published = isset($_POST['is_published']);
        $data = [
            'type' => $type,
            'title' => $v->text('title', t('a title'), 150),
            'excerpt' => $v->text('excerpt', t('the summary'), 255, false),
            'body' => $v->text('body', t('the text'), 20000, $type === 'article'),
            'is_published' => (int) $published,
        ];
        if ($published && empty($row['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }
        return $row ? $data : $data + ['slug' => Post::uniqueSlug($data['title'])];
    }
}
