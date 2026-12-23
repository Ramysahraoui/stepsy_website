<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\RateLimiter;
use App\Core\Session;
use App\Core\Validator;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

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
        // Per email and address together, so a stranger cannot lock the owner out.
        $pair = "$email|$ip";
        $v = new Validator($_POST);

        if (RateLimiter::tooMany('login', $pair, 5, 15) || RateLimiter::tooMany('login', $ip, 20, 15)) {
            $v->fail('email', t('Too many attempts. Wait 15 minutes and try again.'));
            $this->backWithErrors('/admin/login', $v);
        }
        $user = User::findByEmail($email);
        // Always verify something, so response time does not reveal which emails exist.
        $valid = password_verify($password, $user['password_hash'] ?? '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG');
        if (!$user || !$valid) {
            RateLimiter::hit('login', $pair);
            RateLimiter::hit('login', $ip);
            $v->fail('email', t('Email or password is wrong.'));
            $this->backWithErrors('/admin/login', $v);
        }
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            User::update((int) $user['id'], ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
            $user = User::find((int) $user['id']);
        }
        RateLimiter::clear('login', $pair);
        User::update((int) $user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);
        $intended = Session::get('intended', '/admin');
        Session::forget('intended');
        Auth::login($user);
        self::redirect($intended);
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
            'summary' => Order::summary(),
            'counts' => Order::countsByStatus(),
            'orders' => Order::adminList('', '', 1, 6)['items'],
            'lowStock' => Product::lowStock(6),
            'unreadMessages' => ContactMessage::unreadCount(),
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
        $current = is_string($_POST['current_password'] ?? null) ? $_POST['current_password'] : '';
        $new = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

        if (RateLimiter::tooMany('password', (string) $id, 5, 15)) {
            $v->fail('current_password', t('Too many attempts. Wait 15 minutes and try again.'));
        } elseif (!password_verify($current, $user['password_hash'])) {
            RateLimiter::hit('password', (string) $id);
            $v->fail('current_password', t('That is not your current password.'));
        }
        $owner = User::findByEmail($email);
        if ($owner && (int) $owner['id'] !== $id) {
            $v->fail('email', t('Another account uses this email.'));
        }
        if ($new === '' && $user['must_change_password']) {
            $v->fail('password', t('Choose a new password.'));
        }
        if ($new !== '') {
            if (mb_strlen($new) < 10) {
                $v->fail('password', t('Use at least 10 characters.'));
            } elseif (strlen($new) > 72) {
                $v->fail('password', t('Use a shorter password (72 characters at most).'));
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
