<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

final class Post extends Model
{
    protected const TABLE = 'posts';
    public const TRANSLATABLE = ['title' => ['Title', 150], 'excerpt' => ['Summary', 255], 'body' => ['Text', 20000]];

    public static function articles(int $limit = 30): array
    {
        return array_map(self::localize(...), Database::all("SELECT * FROM posts WHERE type = 'article' AND is_published = 1 ORDER BY published_at DESC, id DESC LIMIT ?", [$limit]));
    }

    public static function findArticle(string $slug): ?array
    {
        return self::localize(Database::first("SELECT * FROM posts WHERE type = 'article' AND is_published = 1 AND slug = ?", [$slug]));
    }

    public static function announcement(): ?array
    {
        return self::localize(Database::first("SELECT * FROM posts WHERE type = 'announcement' AND is_published = 1 ORDER BY published_at DESC, id DESC LIMIT 1"));
    }

    public static function adminList(): array
    {
        return Database::all('SELECT * FROM posts ORDER BY id DESC');
    }
}
