<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\User;

final class Auth
{
    private const IDLE_SECONDS = 7200;

    /** @var array<string,mixed>|null */
    private static ?array $user = null;

    /** @param array<string,mixed> $user */
    public static function login(array $user): void
    {
        Session::regenerate();
        CSRF::rotate();
        Session::set('admin', [
            'id' => (int) $user['id'],
            'seen' => time(),
            // Changing the password signs out every other session.
            'fingerprint' => hash('sha256', $user['password_hash']),
        ]);
        self::$user = null;
    }

    public static function logout(): void
    {
        Session::forget('admin');
        Session::regenerate();
        CSRF::rotate();
        self::$user = null;
    }

    /** @return array<string,mixed>|null */
    public static function user(): ?array
    {
        if (self::$user) {
            return self::$user;
        }
        $admin = Session::get('admin');
        if (!$admin) {
            return null;
        }
        $user = time() - $admin['seen'] <= self::IDLE_SECONDS ? User::find($admin['id']) : null;
        if (!$user || $user['role'] !== 'admin' || !hash_equals($admin['fingerprint'], hash('sha256', $user['password_hash']))) {
            Session::forget('admin');
            return null;
        }
        return self::$user = $user;
    }

    public static function requireAdmin(string $path): void
    {
        $user = self::user();
        $background = $path === '/admin/notifications/poll';
        if (!$user) {
            if ($background) {
                throw new HttpException(401, 'Signed out');
            }
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
                Session::set('intended', $path);
            }
            Session::flash('info', t('Sign in to continue.'));
            Controller::redirect('/admin/login');
        }
        if (!$background) {
            // The 30-second poll must not keep an abandoned session alive.
            $admin = Session::get('admin');
            $admin['seen'] = time();
            Session::set('admin', $admin);
        }
        if ($user['must_change_password'] && !in_array($path, ['/admin/account', '/admin/logout'], true) && !$background) {
            Session::flash('info', t('Choose your own password before using the dashboard.'));
            Controller::redirect('/admin/account');
        }
    }
}
