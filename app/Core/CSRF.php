<?php
declare(strict_types=1);

namespace App\Core;

final class CSRF
{
    public static function token(): string
    {
        if (!Session::get('_csrf')) {
            Session::set('_csrf', bin2hex(random_bytes(32)));
        }
        return Session::get('_csrf');
    }

    public static function rotate(): void
    {
        Session::forget('_csrf');
    }

    /** Called by the router for every POST, so no form can forget it. */
    public static function verify(): void
    {
        $sent = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        $known = Session::get('_csrf');
        if (!is_string($sent) || !$known || !hash_equals($known, $sent)) {
            throw new HttpException(419, t('This page expired. Go back, reload it and try again.'));
        }
    }
}
