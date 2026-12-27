<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected string $layout = 'main';

    /** @param array<string,mixed> $data */
    protected function view(string $view, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        echo View::render($view, $data, $this->layout);
    }

    /** @param array<string,mixed> $data */
    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
    }

    public static function redirect(string $path): never
    {
        header('Location: ' . url($path), true, 303);
        exit;
    }

    /** Return to the page the form was on, as long as it is one of ours. */
    protected function redirectBack(string $fallback = '/'): never
    {
        $from = parse_url($_SERVER['HTTP_REFERER'] ?? '') ?: [];
        $host = ($from['host'] ?? '') . (isset($from['port']) ? ':' . $from['port'] : '');
        $path = $from['path'] ?? '';
        if ($host === '' || $host !== ($_SERVER['HTTP_HOST'] ?? '') || !str_starts_with($path, '/') || str_starts_with($path, '//')) {
            self::redirect($fallback);
        }
        header('Location: ' . $path . (isset($from['query']) ? '?' . $from['query'] : ''), true, 303);
        exit;
    }

    /** Send the visitor back to the form with their input and the messages. */
    protected function backWithErrors(string $path, Validator $validator): never
    {
        Session::flash('errors', $validator->errors());
        Session::flash('old', array_diff_key($_POST, array_flip(['_token', 'password', 'current_password', 'password_confirmation'])));
        self::redirect($path);
    }

    /**
     * Arabic and English texts sent as name_ar, name_en, …
     * @param array<string,array{string,int}> $columns a model's TRANSLATABLE list
     */
    protected function translationsFrom(Validator $v, array $columns): ?string
    {
        $all = [];
        foreach (['ar' => 'Arabic', 'en' => 'English'] as $locale => $language) {
            foreach ($columns as $column => [$label, $max]) {
                $text = $v->text("{$column}_$locale", t("the $language text"), $max, false);
                if ($text !== '') {
                    $all[$locale][$column] = $text;
                }
            }
        }
        return $all ? json_encode($all, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) : null;
    }

    /** An address typed in the dashboard: a page of this shop or an http(s) site. */
    protected function link(Validator $v, string $key): string
    {
        $link = $v->text($key, t('the link'), 255, false);
        if ($link !== '' && !preg_match('#^(https?://|/(?!/))#i', $link)) {
            $v->fail($key, t('Start with / for a page of this shop (like /shop) or https:// for another site.'));
        }
        return $link;
    }

    protected function isFetch(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
    }

    /** Request value as a trimmed string; arrays and other junk become ''. */
    protected function input(string $key): string
    {
        $value = $_POST[$key] ?? '';
        return is_string($value) ? trim($value) : '';
    }

    protected function query(string $key): string
    {
        $value = $_GET[$key] ?? '';
        return is_string($value) ? trim($value) : '';
    }

    protected function page(): int
    {
        return min(100000, max(1, (int) $this->query('page')));
    }

    /** @return array<string,mixed> */
    protected function findOr404(?array $row): array
    {
        return $row ?? throw new HttpException(404);
    }
}
