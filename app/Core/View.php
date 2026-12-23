<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    /** @param array<string,mixed> $data */
    public static function partial(string $view, array $data = []): string
    {
        return (static function (string $__file, array $__data): string {
            extract($__data, EXTR_SKIP);
            ob_start();
            try {
                require $__file;
                return (string) ob_get_clean();
            } catch (\Throwable $e) {
                ob_end_clean();
                throw $e;
            }
        })(BASE_PATH . '/app/Views/' . $view . '.php', $data);
    }

    /** @param array<string,mixed> $data */
    public static function render(string $view, array $data, string $layout): string
    {
        return self::partial('layouts/' . $layout, ['content' => self::partial($view, $data)] + $data);
    }
}
