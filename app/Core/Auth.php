<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\User;

/** The dashboard's own sign-in: the owner and the staff. Customers are in CustomerAuth. */
final class Auth
{
    private const IDLE_SECONDS = 7200;
    private const MAX_SECONDS = 43200; // even a busy session ends after 12 hours
    private const CODE_SECONDS = 600;
    private const DEVICE_COOKIE = 'stepsy_device';

    /** @var array<string,mixed>|null */
    private static ?array $user = null;

    /** @param array<string,mixed> $user */
    public static function login(array $user): void
    {
        Session::regenerate();
        CSRF::rotate();
        Session::forget('login_step');
        Session::set('admin', [
            'id' => (int) $user['id'],
            'since' => time(),
            'seen' => time(),
            // Changing the password or the sign-in code signs out every other session.
            'fingerprint' => self::fingerprint($user),
        ]);
        self::rememberDevice($user);
        self::$user = null;
    }

    public static function logout(): void
    {
        Session::forget('admin');
        Session::regenerate();
        CSRF::rotate();
        self::$user = null;
    }

    /** Read from the database on every page, so a removed or changed account is stopped at once. @return array<string,mixed>|null */
    public static function user(): ?array
    {
        if (self::$user) {
            return self::$user;
        }
        $admin = Session::get('admin');
        if (!$admin) {
            return null;
        }
        $fresh = time() - $admin['seen'] <= self::IDLE_SECONDS && time() - ($admin['since'] ?? 0) <= self::MAX_SECONDS;
        $user = $fresh ? User::find($admin['id']) : null;
        if (!$user || !self::allowed($user) || !hash_equals($admin['fingerprint'], self::fingerprint($user))) {
            Session::forget('admin');
            return null;
        }
        return self::$user = $user;
    }

    private static function fingerprint(array $user): string
    {
        return hash('sha256', $user['password_hash'] . ($user['totp_secret'] ?? ''));
    }

    /** The password was right and the code is still to come. This opens nothing: it only remembers who is at the door. */
    public static function awaitCode(array $user): void
    {
        Session::regenerate();
        Session::set('login_step', ['id' => (int) $user['id'], 'at' => time(), 'fingerprint' => self::fingerprint($user)]);
    }

    /** Who still has to type a code, for ten minutes at most. */
    public static function awaiting(): ?array
    {
        $step = Session::get('login_step');
        $user = $step && time() - $step['at'] <= self::CODE_SECONDS ? User::find($step['id']) : null;
        return $user && self::allowed($user) && User::hasCode($user) && hash_equals($step['fingerprint'], self::fingerprint($user)) ? $user : null;
    }

    /** May this account sign in at all? */
    public static function allowed(array $user): bool
    {
        return $user['role'] === 'admin' || ($user['role'] === 'staff' && !empty($user['is_active']));
    }

    public static function isOwner(): bool
    {
        return (self::user()['role'] ?? '') === 'admin';
    }

    /** "any" is everyone who is signed in, "owner" the owner alone, the rest are the keys of User::AREAS. */
    public static function can(string $area): bool
    {
        $user = self::user();
        return $user && ($user['role'] === 'admin' || $area === 'any' || ($area !== 'owner' && in_array($area, User::areas($user), true)));
    }

    public static function requireAdmin(string $path, string $area): void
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
        if (!$user['must_change_password'] && !$background && User::mustAddCode($user) && !in_array($path, ['/admin/account', '/admin/account/code', '/admin/logout'], true)) {
            Session::flash('info', t('Turn on the sign-in code before using the dashboard.'));
            Controller::redirect('/admin/account/code');
        }
        if (!self::can($area)) {
            throw new HttpException(403, t('Your account does not open this part of the dashboard. Ask the owner if you need it.'));
        }
    }

    /** Ask for the password again before something serious, so an open screen or a stolen session is not enough. */
    public static function confirmPassword(Validator $v): void
    {
        $user = self::user();
        $sent = is_string($_POST['current_password'] ?? null) ? $_POST['current_password'] : '';
        if (!RateLimiter::attempt('password', (string) $user['id'], 5, 15)) {
            $v->fail('current_password', t('Too many attempts. Wait 15 minutes and try again.'));
        } elseif (!password_verify($sent, $user['password_hash'])) {
            $v->fail('current_password', t('That is not your current password.'));
        } else {
            RateLimiter::clear('password', (string) $user['id']);
        }
    }

    /**
     * Has this person already signed in on this device? The cookie is a signature made with the password
     * hash, so it cannot be invented and stops working when the password changes. It opens nothing by itself.
     */
    public static function knowsDevice(array $user): bool
    {
        $sent = $_COOKIE[self::DEVICE_COOKIE] ?? '';
        return is_string($sent) && hash_equals(self::deviceKey($user), $sent);
    }

    private static function rememberDevice(array $user): void
    {
        setcookie(self::DEVICE_COOKIE, self::deviceKey($user), [
            'expires' => time() + 180 * 86400,
            'path' => base_path() . '/admin',
            'secure' => str_starts_with((string) Env::get('APP_URL', ''), 'https://'),
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
    }

    private static function deviceKey(array $user): string
    {
        return hash_hmac('sha256', 'device|' . $user['id'], $user['password_hash']);
    }
}
