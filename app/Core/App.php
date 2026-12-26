<?php
declare(strict_types=1);

namespace App\Core;

final class App
{
    public static function run(): void
    {
        self::securityHeaders();
        try {
            $path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
            $base = base_path();
            if ($base !== '' && str_starts_with($path . '/', $base . '/')) {
                $path = substr($path, strlen($base));
            }
            if (preg_match('#^/admin(/|$)#', $path)) {
                header('X-Robots-Tag: noindex, nofollow');
            }
            $path = Lang::boot($path);
            Session::start();
            $router = new Router();
            (require BASE_PATH . '/app/routes.php')($router);
            $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $path);
        } catch (HttpException $e) {
            self::error($e->status, $e->getMessage());
        } catch (\Throwable $e) {
            error_log((string) $e);
            self::error(500, Env::get('APP_ENV') === 'local' ? $e->getMessage() . "\n" . $e->getTraceAsString() : '');
        }
    }

    private static function securityHeaders(): void
    {
        header_remove('X-Powered-By');
        header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; style-src 'self' 'unsafe-inline'; script-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; frame-src https://www.google.com");
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('Cross-Origin-Opener-Policy: same-origin');
        header('Cross-Origin-Resource-Policy: same-origin');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        if (str_starts_with((string) Env::get('APP_URL', ''), 'https://')) {
            header('Strict-Transport-Security: max-age=31536000');
        }
    }

    private static function error(int $status, string $detail): void
    {
        http_response_code($status);
        $wantsJson = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
        if ($wantsJson) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => $detail ?: t('Something went wrong. Reload the page and try again.')], JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
        // Standalone page: must render even when the database is down.
        echo View::partial('errors/error', ['status' => $status, 'detail' => $detail]);
    }
}
