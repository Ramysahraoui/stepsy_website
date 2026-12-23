<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

final class Notification extends Model
{
    protected const TABLE = 'notifications';

    public static function push(string $type, string $title, string $body, string $link): int
    {
        return self::create([
            'type' => $type,
            'title' => mb_substr($title, 0, 150),
            'body' => mb_substr($body, 0, 255),
            'link' => $link,
        ]);
    }

    /** One warning per variant until it has been read, so the bell does not repeat itself. */
    public static function lowStock(int $productId, string $productName, string $size, string $color, int $stock): void
    {
        $title = mb_substr(t($stock === 0 ? 'Sold out: :name' : 'Low stock: :name', ['name' => $productName]), 0, 150);
        $detail = "$color, " . t('size :size', ['size' => size_label($size)]);
        $body = $stock === 0 ? $detail : t(':detail: :stock left', ['detail' => $detail, 'stock' => $stock]);
        Database::run(
            "DELETE FROM notifications WHERE type = 'low_stock' AND is_read = 0 AND link = ? AND (body = ? OR body LIKE ?)",
            ["/admin/products/$productId", $detail, t(':detail: :stock left', ['detail' => addcslashes($detail, '\\%_'), 'stock' => '%'])]
        );
        self::push('low_stock', $title, $body, "/admin/products/$productId");
    }

    public static function unreadCount(): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM notifications WHERE is_read = 0');
    }

    public static function latest(int $limit = 8, int $offset = 0): array
    {
        return Database::all('SELECT * FROM notifications ORDER BY id DESC LIMIT ? OFFSET ?', [$limit, $offset]);
    }

    public static function markRead(?int $id = null): void
    {
        $id === null
            ? Database::run('UPDATE notifications SET is_read = 1 WHERE is_read = 0')
            : Database::run('UPDATE notifications SET is_read = 1 WHERE id = ?', [$id]);
    }

    /** Opening the order or message itself also clears its alert. */
    public static function markLinkRead(string $link): void
    {
        Database::run('UPDATE notifications SET is_read = 1 WHERE is_read = 0 AND link = ?', [$link]);
    }
}
