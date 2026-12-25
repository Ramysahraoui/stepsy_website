<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\RateLimiter;
use App\Core\Session;
use App\Core\Validator;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\Mailer;

final class AdminController extends Controller
{
    protected string $layout = 'admin';

    public function loginForm(): void
    {
        if (Auth::user()) {
            self::redirect('/admin');
        }
        $this->layout = 'admin-guest';
        $this->view('admin/login', ['title' => t('Sign in')]);
    }

    public function login(): void
    {
        $email = $this->input('email');
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $ip = RateLimiter::ip();
        $v = new Validator($_POST);
        $user = $email === '' ? null : User::findByEmail($email);
        // Count per account, not per spelling: MySQL finds the same person under "ADMIN" and "àdmin".
        $who = $user ? 'user-' . $user['id'] : $email;
        $pair = "$who|$ip";

        $allowed = RateLimiter::attempt('login', $ip, 20, 15) && RateLimiter::attempt('login', $pair, 5, 15);
        // Someone trying from many addresses at once. A device that already signed in is not held up by it.
        if ($allowed && !($user && Auth::knowsDevice($user))) {
            $allowed = RateLimiter::attempt('login_account', $who, 10, 15);
            if (!$allowed && $user) {
                $this->warnOwner($user, t('Someone is trying passwords for :name', ['name' => $user['name']]), t('Sign-in is held for this account on unknown devices. Nobody got in.'), 'Too many wrong passwords');
            }
        }
        if (!$allowed) {
            $v->fail('email', t('Too many attempts. Wait 15 minutes and try again.'));
            $this->backWithErrors('/admin/login', $v);
        }
        // Always verify something, so response time does not reveal which emails exist.
        $valid = password_verify($password, $user['password_hash'] ?? '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG');
        if (!$user || !$valid || !Auth::allowed($user)) {
            $v->fail('email', t('Email or password is wrong.'));
            $this->backWithErrors('/admin/login', $v);
        }
        RateLimiter::clear('login', $pair);
        RateLimiter::forgive('login', $ip);
        if (!Auth::knowsDevice($user)) {
            RateLimiter::forgive('login_account', $who);
        }
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            User::update((int) $user['id'], ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
        }
        $user = User::find((int) $user['id']);
        if (User::hasCode($user)) {
            Auth::awaitCode($user);
            self::redirect('/admin/login/code');
        }
        $this->enter($user);
    }

    public function codeForm(): void
    {
        if (Auth::user()) {
            self::redirect('/admin');
        }
        $this->awaiting();
        $this->layout = 'admin-guest';
        $this->view('admin/login-code', ['title' => t('Your code')]);
    }

    public function checkCode(): void
    {
        $user = $this->awaiting();
        $who = 'user-' . $user['id'];
        $pair = "$who|" . RateLimiter::ip();
        // Whoever is here has the password already, so guesses are few and the owner hears about them.
        $allowed = RateLimiter::attempt('code', $pair, 5, 15) && (Auth::knowsDevice($user) || RateLimiter::attempt('code_account', $who, 10, 60));
        if (!$allowed || !User::useCode($user, $this->input('code'))) {
            $v = new Validator($_POST);
            $v->fail('code', $allowed ? t('This code is wrong or was already used.') : t('Too many attempts. Wait and try again later.'));
            if (!$allowed) {
                $this->warnOwner($user, t('Someone knows the password of :name', ['name' => $user['name']]), t('They fail at the phone code, so they did not get in. Change this password.'), 'Too many wrong codes');
            }
            $this->backWithErrors('/admin/login/code', $v);
        }
        RateLimiter::clear('code', $pair);
        RateLimiter::forgive('code_account', $who);
        $this->enter($user);
    }

    private function awaiting(): array
    {
        $user = Auth::awaiting();
        if (!$user) {
            Session::forget('login_step');
            self::redirect('/admin/login');
        }
        return $user;
    }

    /** Everything asked was right: open the door. */
    private function enter(array $user): never
    {
        $newDevice = !Auth::knowsDevice($user);
        User::update((int) $user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);
        ActivityLog::add($user, $newDevice ? 'Signed in on a new device' : 'Signed in');
        if ($newDevice && $user['last_login_at'] && User::staffInstalled()) {
            $title = t('New device: :name', ['name' => $user['name']]);
            Notification::push('security', $title, t('Signed in from :address. If nobody recognises it, change the password.', ['address' => RateLimiter::address()]), '/admin/log');
            Mailer::security($title, RateLimiter::address());
        }
        $intended = Session::get('intended', '/admin');
        Session::forget('intended');
        Auth::login(User::find((int) $user['id']));
        self::redirect($intended);
    }

    /** One alert an hour while someone is guessing a password or a code. */
    private function warnOwner(array $user, string $title, string $body, string $action): void
    {
        if (User::staffInstalled() && RateLimiter::attempt('login_alert', "$action|{$user['id']}", 1, 60)) {
            Notification::push('security', $title, $body, '/admin/log');
            ActivityLog::add(null, $action, $user['name']);
            Mailer::security($title, RateLimiter::address());
        }
    }

    public function logout(): void
    {
        Auth::logout();
        Session::flash('info', t('You are signed out.'));
        self::redirect('/admin/login');
    }

    public function dashboard(): void
    {
        $this->view('admin/dashboard', [
            'title' => t('Dashboard'),
            'user' => Auth::user(),
            // Nothing is even read for someone who may not see it.
            'summary' => Auth::can('orders') || Auth::can('sales') ? Order::summary() : null,
            'counts' => Auth::can('orders') ? Order::countsByStatus() : null,
            'orders' => Auth::can('orders') ? Order::adminList('', '', 1, 6)['items'] : [],
            'lowStock' => Auth::can('products') ? Product::lowStock(6) : [],
            'unreadMessages' => Auth::can('orders') ? ContactMessage::unreadCount() : 0,
        ]);
    }

    public function account(): void
    {
        $this->view('admin/account', ['title' => t('Account'), 'user' => Auth::user()]);
    }

    public function updateAccount(): void
    {
        $user = Auth::user();
        $id = (int) $user['id'];
        $v = new Validator($_POST);
        $name = $v->text('name', t('your name'), 100);
        $email = $v->email('email', true);
        $new = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

        Auth::confirmPassword($v);
        $owner = User::findByEmail($email);
        if ($owner && (int) $owner['id'] !== $id) {
            $v->fail('email', t('Another account uses this email.'));
        }
        if ($new === '' && $user['must_change_password']) {
            $v->fail('password', t('Choose a new password.'));
        }
        if ($new !== '') {
            if ($problem = User::passwordProblem($new, $name, $email)) {
                $v->fail('password', $problem);
            } elseif (password_verify($new, $user['password_hash'])) {
                $v->fail('password', t('Choose a password you are not using now.'));
            }
            if ($new !== ($_POST['password_confirmation'] ?? '')) {
                $v->fail('password_confirmation', t('The two passwords do not match.'));
            }
        }
        if (!$v->passes()) {
            $this->backWithErrors('/admin/account', $v);
        }
        User::update($id, ['name' => $name, 'email' => $email]);
        if ($new !== '') {
            User::setPassword($id, $new);
        }
        Auth::login(User::find($id));
        Session::flash('success', t('Account saved.'));
        self::redirect($user['must_change_password'] ? '/admin' : '/admin/account');
    }
}
