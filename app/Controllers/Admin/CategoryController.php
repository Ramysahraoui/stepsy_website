<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Validator;
use App\Models\Category;

final class CategoryController extends ContentController
{
    protected string $model = Category::class;
    protected string $path = 'categories';
    protected string $singular = 'category';

    protected function rows(): array
    {
        return Category::withCounts();
    }

    protected function validated(Validator $v, ?array $row): array
    {
        $data = [
            'name' => $v->text('name', t('a name'), 80),
            'description' => $v->text('description', t('the description'), 255, false),
            'sort_order' => (int) $v->number('sort_order', t('the position'), 0, 999),
            'is_active' => (int) isset($_POST['is_active']),
        ];
        return $row ? $data : $data + ['slug' => Category::uniqueSlug($data['name'])];
    }
}
