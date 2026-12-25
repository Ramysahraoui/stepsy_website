<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** A private note about a phone number. Only the dashboard ever shows it. */
final class CustomerNote
{
    /** False until database/upgrade-dashboard.sql is imported. */
    public static function installed(): bool
    {
        return Database::has('customer_notes', 'phone');
    }

    public static function get(string $phone): string
    {
        return self::installed() ? (string) Database::value('SELECT note FROM customer_notes WHERE phone = ?', [$phone]) : '';
    }

    /** An empty note is erased. */
    public static function set(string $phone, string $note): void
    {
        $note === ''
            ? Database::run('DELETE FROM customer_notes WHERE phone = ?', [$phone])
            : Database::run('INSERT INTO customer_notes (phone, note) VALUES (?, ?) ON DUPLICATE KEY UPDATE note = VALUES(note)', [$phone, $note]);
    }
}
