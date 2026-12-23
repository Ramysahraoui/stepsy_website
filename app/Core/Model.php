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

    /**
     * Columns that can be translated: column => [label in the dashboard, maximum length].
     * The column itself holds French; "translations" holds JSON such as {"ar":{"name":"…"},"en":{…}}.
     */
    public const TRANSLATABLE = [];

    /** Put the visitor's language in place of the French text. Missing translations stay in French. */
    public static function localize(?array $row): ?array
    {
        if ($row === null) {
            return null;
        }
        foreach (self::translations($row)[Lang::locale()] ?? [] as $column => $text) {
            if (isset(static::TRANSLATABLE[$column], $row[$column]) && is_string($text) && $text !== '') {
                $row[$column] = $text;
            }
        }
        unset($row['translations']);
        return $row;
    }

    /** @return array<string,array<string,string>> language => column => text */
    public static function translations(?array $row): array
    {
        $all = json_decode((string) ($row['translations'] ?? ''), true);
        return is_array($all) ? array_filter($all, 'is_array') : [];
    }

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
