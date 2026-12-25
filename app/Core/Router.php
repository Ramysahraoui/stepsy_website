<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\ActivityLog;

final class Router
{
    /** @var list<array{string,string,array{class-string,string},?string}> */
    private array $routes = [];
    private ?string $guard = null; // which area of the dashboard, null for the shop

    /** @param array{class-string,string} $handler */
    public function get(string $pattern, array $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    /** @param array{class-string,string} $handler */
    public function post(string $pattern, array $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    /** Routes registered inside $define need someone signed in who can open $area (see Auth::can). */
    public function admin(string $area, callable $define): void
    {
        $this->guard = $area;
        $define($this);
        $this->guard = null;
    }

    private function add(string $method, string $pattern, array $handler): void
    {
        $regex = '#^' . preg_replace(['/\{(\w+):int\}/', '/\{(\w+)\}/'], ['(?P<$1>[1-9]\d{0,9})', '(?P<$1>[A-Za-z0-9-]+)'], $pattern) . '$#D';
        $this->routes[] = [$method, $regex, $handler, $this->guard];
    }

    public function dispatch(string $method, string $path): void
    {
        $method = $method === 'HEAD' ? 'GET' : $method;
        $path = '/' . trim($path, '/');
        $pathExists = false;

        foreach ($this->routes as [$routeMethod, $regex, [$class, $action], $guard]) {
            if (!preg_match($regex, $path, $match)) {
                continue;
            }
            $pathExists = true;
            if ($routeMethod !== $method) {
                continue;
            }
            // Authenticate before anything else so a signed-out form post goes to the login page.
            if ($guard !== null) {
                Auth::requireAdmin($path, $guard);
            }
            // A shop page without a language in its address: send the visitor to theirs.
            if ($method === 'GET' && Lang::prefix() === '' && !preg_match('#^/admin(/|$)#', $path)) {
                header('Vary: Accept-Language, Cookie');
                header('Cache-Control: no-store');
                header('Location: ' . base_path() . Lang::pathIn(Lang::locale()), true, 302);
                return;
            }
            if ($method === 'POST') {
                $this->rejectOversizedPost();
                CSRF::verify();
                if ($guard !== null) {
                    ActivityLog::watch(Auth::user(), $class, $action, $path);
                }
            }
            $args = [];
            foreach ((new \ReflectionMethod($class, $action))->getParameters() as $parameter) {
                $value = $match[$parameter->getName()];
                $args[] = (string) $parameter->getType() === 'int' ? (int) $value : $value;
            }
            (new $class())->$action(...$args);
            return;
        }
        throw new HttpException($pathExists ? 405 : 404);
    }

    /** PHP silently empties $_POST when the body is over post_max_size. */
    private function rejectOversizedPost(): void
    {
        if (!$_POST && !$_FILES && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0
            && str_starts_with($_SERVER['CONTENT_TYPE'] ?? '', 'multipart/form-data')) {
            throw new HttpException(413, t('Those files are too large together. Upload fewer images at once.'));
        }
    }
}
