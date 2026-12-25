<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\RateLimiter;
use App\Core\Session;
use App\Core\Validator;
use App\Models\User;
use App\Services\Mailer;
use App\Services\Totp;

/** Each person turns on, renews or turns off the sign-in code of their own account. */
final class TwoFactorController extends Controller
{
    protected string $layout = 'admin';

    public function __construct()
    {
        if (!User::codeInstalled()) {
            Session::flash('error', t('The sign-in code needs one database update first: import database/upgrade-protection.sql in phpMyAdmin.'));
            self::redirect('/admin/account');
        }
    }

    public function index(): void
    {
        $user = Auth::user();
        $secret = '';
        if (!User::hasCode($user)) {
            // Kept in the session until it is confirmed, so reloading the page does not change the QR code.
            $secret = Session::get('totp_setup') ?? Totp::secret();
            Session::set('totp_setup', $secret);
        }
        $this->view('admin/code', [
            'title' => t('Sign-in code'),
            'user' => $user,
            'secret' => $secret,
            'link' => $secret ? Totp::link($secret, $user['email']) : '',
            'left' => count(User::recoveryHashes($user)),
            'fresh' => Session::flashed('recovery_codes', []),
        ]);
    }

    public function enable(): void
    {
        $user = Auth::user();
        $secret = (string) Session::get('totp_setup', '');
        if ($secret === '' || User::hasCode($user)) {
            self::redirect('/admin/account/code');
        }
        $v = new Validator($_POST);
        Auth::confirmPassword($v);
        $step = Totp::step($secret, preg_replace('/\D/', '', $this->input('code')));
        if (!$step) {
            $v->fail('code', t('This code does not match. Wait for the next one, and check that your phone sets its time automatically.'));
        }
        if (!$v->passes()) {
            $this->backWithErrors('/admin/account/code', $v);
        }
        User::update((int) $user['id'], ['totp_secret' => $secret, 'totp_step' => $step]);
        Session::forget('totp_setup');
        $this->giveCodes((int) $user['id']);
        Session::flash('success', t('The sign-in code is on.'));
        self::redirect('/admin/account/code');
    }

    public function renew(): void
    {
        $user = $this->confirmed();
        $this->giveCodes((int) $user['id']);
        Session::flash('success', t('New recovery codes. The old ones no longer work.'));
        self::redirect('/admin/account/code');
    }

    public function disable(): void
    {
        $user = $this->confirmed();
        User::removeCode((int) $user['id']);
        Auth::login(User::find((int) $user['id']));
        Mailer::security(t('Sign-in code turned off: :name', ['name' => $user['name']]), RateLimiter::address());
        Session::flash('success', t('The sign-in code is off.'));
        self::redirect('/admin/account/code');
    }

    /** Password and code both, so an open screen is not enough. */
    private function confirmed(): array
    {
        $user = Auth::user();
        if (!User::hasCode($user)) {
            self::redirect('/admin/account/code');
        }
        $v = new Validator($_POST);
        Auth::confirmPassword($v);
        // A right password only: a code is used up by checking it.
        if ($v->passes()) {
            if (!RateLimiter::attempt('code', 'user-' . $user['id'] . '|settings', 5, 15)) {
                $v->fail('code', t('Too many attempts. Wait 15 minutes and try again.'));
            } elseif (!User::useCode($user, $this->input('code'))) {
                $v->fail('code', t('This code is wrong or was already used.'));
            }
        }
        if (!$v->passes()) {
            $this->backWithErrors('/admin/account/code', $v);
        }
        RateLimiter::clear('code', 'user-' . $user['id'] . '|settings');
        return $user;
    }

    /** Shown on the next page only. Signs this session in again, since the other ones just ended. */
    private function giveCodes(int $id): void
    {
        Session::flash('recovery_codes', User::newRecoveryCodes($id));
        Auth::login(User::find($id));
    }
}
