<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

final class ContactMessage extends Model
{
    protected const TABLE = 'contact_messages';

    public static function adminList(int $page, int $perPage = 20): array
    {
        $total = (int) Database::value('SELECT COUNT(*) FROM contact_messages');
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        return [
            'items' => Database::all('SELECT * FROM contact_messages ORDER BY id DESC LIMIT ? OFFSET ?', [$perPage, ($page - 1) * $perPage]),
            'total' => $total, 'pages' => $pages, 'page' => $page,
        ];
    }

    public static function unreadCount(): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0');
    }
}
