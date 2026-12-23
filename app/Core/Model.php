<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Small table gateway. Column names only ever come from application code,
 * never from the request; they are still checked before being put into SQL.
 */
abstract class Model
{
    protected const TABLE = '';

    /** @return array<string,mixed>|null */
    public static function find(int $id): ?array
    {
        return Database::first('SELECT * FROM ' . static::TABLE . ' WHERE id = ?', [$id]);
    }

    /** @param array<string,mixed> $data */
    public static function create(array $data): int
    {
        $columns = self::columns($data);
        Database::run(
            'INSERT INTO ' . static::TABLE . ' (' . implode(', ', $columns) . ') VALUES ('
            . implode(', ', array_fill(0, count($data), '?')) . ')',
            array_values($data)
        );
        return (int) Database::connection()->lastInsertId();
    }

    /** @param array<string,mixed> $data */
    public static function update(int $id, array $data): void
    {
        $set = implode(', ', array_map(static fn ($c) => "$c = ?", self::columns($data)));
        Database::run('UPDATE ' . static::TABLE . " SET $set WHERE id = ?", [...array_values($data), $id]);
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM ' . static::TABLE . ' WHERE id = ?', [$id]);
    }

    /** Slug that no other row of this table uses. */
    public static function uniqueSlug(string $text, ?int $ignoreId = null): string
    {
        $base = $slug = slugify($text);
        for ($n = 2; Database::value('SELECT 1 FROM ' . static::TABLE . ' WHERE slug = ? AND id <> ?', [$slug, $ignoreId ?? 0]); $n++) {
            $slug = "$base-$n";
        }
        return $slug;
    }

    /** @return list<string> */
    private static function columns(array $data): array
    {
        return array_map(static function (string $column): string {
            if (!preg_match('/^[a-z_]+$/', $column)) {
                throw new \InvalidArgumentException("Bad column name: $column");
            }
            return "`$column`";
        }, array_keys($data));
    }
}
