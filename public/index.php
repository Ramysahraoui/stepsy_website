<?php
declare(strict_types=1);

// PHP's built-in server: let it serve existing static files itself.
if (PHP_SAPI === 'cli-server') {
    $path = realpath(__DIR__ . rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/'));
    if ($path && is_file($path) && str_starts_with($path, __DIR__ . DIRECTORY_SEPARATOR)
        && $path !== __FILE__ && !str_starts_with(basename($path), '.')) {
        return false;
    }
}

require dirname(__DIR__) . '/app/bootstrap.php';

App\Core\App::run();
