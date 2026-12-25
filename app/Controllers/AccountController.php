<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\CustomerAuth;
use App\Core\RateLimiter;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Customer;
use App\Models\Order;

/** Customer accounts: sign in with a phone number and a password. Ordering without one still works. */
final class AccountController extends Controller
{
    private const MIN_PASSWORD = 8;

    public function __construct()
    {
        header('X-Robots-Tag: noindex');
        header('Cache-Control: no-store');
    }

    /** Orders when signed in, the sign-in form otherwise. */
    public function index(): void
    {
        $customer = CustomerAuth::user();
        if (!$customer) {
            $this->view('account/login', ['title' => t('My account'), 'next' => $this->next($this->query('next'))]);
            return;
        }
        if ($customer['must_change_password']) {
            Session::flash('info', t('Choose your own password to continue.'));
            self::redirect('/account/profile');
        }
        $this->view('account/index', [
            'title' => t('My account'),
            'customer' => $customer,
            'results' => Order::forCustomer((int) $customer['id'], $this->page()),
        ]);
    }

    public function login(): void
    {
        $next = $this->next($this->input('next'));
        $back = '/account' . ($next ? "?next=$next" : '');
        $v = new Validator($_POST);
        $phone = $v->phone('phone');
        if (!$v->passes()) {
            $this->backWithErrors($back, $v);
        }
        $password = $this->password('password');
        $ip = RateLimiter::ip();
        // Per phone and address together, so a stranger cannot lock a customer out.
        $pair = "$phone|$ip";
        // The last limit is per account: it stops someone trying from many addresses at once.
        if (!RateLimiter::attempt('customer_login', $ip, 40, 15) || !RateLimiter::attempt('customer_login', $pair, 5, 15) || !RateLimiter::attempt('customer_login', $phone, 20, 15)) {
            $v->fail('phone', t('Too many attempts. Wait 15 minutes and try again.'));
            $this->backWithErrors($back, $v);
        }
        $customer = Customer::findByPhone($phone);
        // Always verify something, so response time does not reveal which numbers have an account.
        $valid = password_verify($password, $customer['password_hash'] ?? '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG');
        if (!$customer || !$valid) {
            $v->fail('phone', t('Phone number or password is wrong.'));
            $this->backWithErrors($back, $v);
        }
        RateLimiter::clear('customer_login', $pair);
        RateLimiter::forgive('customer_login', $ip);
        RateLimiter::forgive('customer_login', $phone);
        $data = ['last_login_at' => date('Y-m-d H:i:s')];
        if (password_needs_rehash($customer['password_hash'], PASSWORD_DEFAULT)) {
            $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }
        Customer::update((int) $customer['id'], $data);
        $this->enter((int) $customer['id'], $customer['must_change_password'] ? '' : $next);
    }

    public function registerForm(): void
    {
        if (CustomerAuth::user()) {
            self::redirect('/account');
        }
        $this->view('account/register', ['title' => t('Create an account'), 'next' => $this->next($this->query('next'))]);
    }

    public function register(): void
    {
        $next = $this->next($this->input('next'));
        $back = '/account/register' . ($next ? "?next=$next" : '');
        $v = new Validator($_POST);
        $name = $v->text('name', t('your full name'), 120, true, 3);
        $phone = $v->phone('phone');
        $password = $this->newPassword($v);
        if ($v->passes() && ($this->input('website') !== '' || RateLimiter::tooMany('register', RateLimiter::ip(), 20, 60))) {
            $v->fail('phone', t('Too many tries. Wait an hour, or contact us.'));
        }
        if ($v->passes()) {
            RateLimiter::hit('register', RateLimiter::ip());
            try {
                $id = Customer::create(['name' => $name, 'phone' => $phone, 'password_hash' => password_hash($password, PASSWORD_DEFAULT), 'last_login_at' => date('Y-m-d H:i:s')]);
            } catch (\PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                $v->fail('phone', t('This number already has an account. Sign in, or contact us if it is yours.'));
            }
        }
        if (!$v->passes()) {
            $this->backWithErrors($back, $v);
        }
        Session::flash('success', t('Your account is ready.'));
        $this->enter($id, $next);
    }

    public function logout(): void
    {
        CustomerAuth::logout();
        Session::flash('info', t('You are signed out.'));
        self::redirect('/account');
    }

    public function profile(): void
    {
        $this->view('account/profile', ['title' => t('My details'), 'customer' => $this->customer()]);
    }

    public function updateProfile(): void
    {
        $customer = $this->customer();
        $id = (int) $customer['id'];
        $v = new Validator($_POST);
        $data = ['name' => $v->text('name', t('your full name'), 120, true, 3), 'phone' => $v->phone('phone')];

        if (!RateLimiter::attempt('customer_password', (string) $id, 5, 15)) {
            $v->fail('current_password', t('Too many attempts. Wait 15 minutes and try again.'));
        } elseif (!password_verify($this->password('current_password'), $customer['password_hash'])) {
            $v->fail('current_password', t('That is not your current password.'));
        } else {
            RateLimiter::clear('customer_password', (string) $id);
        }
        if ($this->password('password') !== '' || $customer['must_change_password']) {
            $new = $this->newPassword($v);
            if ($new !== '' && password_verify($new, $customer['password_hash'])) {
                $v->fail('password', t('Choose a password you are not using now.'));
            }
            $data += ['password_hash' => password_hash($new, PASSWORD_DEFAULT), 'must_change_password' => 0];
        }
        if ($v->passes()) {
            try {
                Customer::update($id, $data);
            } catch (\PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                $v->fail('phone', t('This number already has an account. Sign in, or contact us if it is yours.'));
            }
        }
        if (!$v->passes()) {
            $this->backWithErrors('/account/profile', $v);
        }
        CustomerAuth::login(Customer::find($id));
        Session::flash('success', t('Details saved.'));
        self::redirect('/account');
    }

    public function orderForm(): void
    {
        $this->view('account/order', ['title' => t('Track an order')]);
    }

    /** Orders placed without an account: the number and the phone together open them. */
    public function findOrder(): void
    {
        $v = new Validator($_POST);
        $number = $v->text('order_number', t('the order number'), 20);
        $phone = $v->phone('phone');
        if ($v->passes()) {
            // Order numbers follow each other, so guesses are limited per connection and per order.
            $id = (int) preg_replace('/\D/', '', $number);
            if (RateLimiter::tooMany('find_order', RateLimiter::ip(), 20, 60) || RateLimiter::tooMany('find_order', "order-$id", 10, 60)) {
                $v->fail('order_number', t('Too many tries. Wait an hour, or contact us.'));
            } elseif ($order = Order::findForCustomer($id, $phone)) {
                if ($customer = CustomerAuth::user()) {
                    Order::claim($id, (int) $customer['id']);
                }
                self::redirect('/order/' . $order['public_token']);
            } else {
                RateLimiter::hit('find_order', RateLimiter::ip());
                RateLimiter::hit('find_order', "order-$id");
                $v->fail('order_number', t('No order has this number and this phone. Check both, or contact us.'));
            }
        }
        $this->backWithErrors('/account/order', $v);
    }

    /** Sign in, then go to the checkout if the customer came from there. */
    private function enter(int $id, string $next): never
    {
        CustomerAuth::login(Customer::find($id));
        CustomerAuth::claimLastOrder($id);
        self::redirect($next ? "/$next" : '/account');
    }

    /** @return array<string,mixed> */
    private function customer(): array
    {
        $customer = CustomerAuth::user();
        if (!$customer) {
            Session::flash('info', t('Sign in to continue.'));
            self::redirect('/account');
        }
        return $customer;
    }

    private function next(string $value): string
    {
        return $value === 'checkout' ? $value : '';
    }

    private function password(string $key): string
    {
        return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
    }

    private function newPassword(Validator $v): string
    {
        $password = $this->password('password');
        if (mb_strlen($password) < self::MIN_PASSWORD) {
            $v->fail('password', t('Use at least 8 characters.'));
        } elseif (strlen($password) > 72) {
            $v->fail('password', t('Use a shorter password (72 characters at most).'));
        } elseif ($password !== $this->password('password_confirmation')) {
            $v->fail('password_confirmation', t('The two passwords do not match.'));
        }
        return $password;
    }
}
