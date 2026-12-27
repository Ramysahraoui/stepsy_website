<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Validator;
use App\Models\Collection;

final class CollectionController extends ContentController
{
    protected string $model = Collection::class;
    protected string $path = 'collections';
    protected string $singular = 'collection';
    protected int $imageSize = 2400; // shown full screen

    public function __construct()
    {
        if (!Collection::installed()) {
            \App\Core\Session::flash('error', t('Collections need one database update first: import database/upgrade-collections.sql in phpMyAdmin.'));
            self::redirect('/admin');
        }
    }

    /** "New collection" can start from an idea: name and line are filled in, the pieces are hers to choose. */
    public function create(): void
    {
        $idea = Collection::IDEAS[$this->query('idea')] ?? null;
        $this->view('admin/collections/form', ['title' => t('New collection'), 'row' => null, 'idea' => $idea ? ['translations' => json_encode($idea['translations'], JSON_UNESCAPED_UNICODE)] + $idea : []]);
    }

    protected function rows(): array
    {
        return Collection::withCounts();
    }

    protected function validated(Validator $v, ?array $row): array
    {
        $data = [
            'name' => $v->text('name', t('a name'), 80),
            'tagline' => $v->text('tagline', t('the line on the photo'), 160, false),
            'story' => $v->text('story', t('the collection story'), 3000, false),
            'sort_order' => (int) $v->number('sort_order', t('the position'), 0, 999),
            'is_active' => (int) isset($_POST['is_active']),
        ];
        if (Database::has('collections', 'is_private')) {
            $data['is_private'] = (int) isset($_POST['is_private']);
        }
        return $row ? $data : $data + ['slug' => Collection::uniqueSlug($data['name'])];
    }

    protected function saved(int $id): void
    {
        Collection::syncProducts($id, array_map('intval', array_filter((array) ($_POST['products'] ?? []), 'is_string')));
    }
}
