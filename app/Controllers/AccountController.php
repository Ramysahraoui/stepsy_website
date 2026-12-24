<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\RateLimiter;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Order;

/** Customers order without a password, so they find an order with its number and their phone. */
final class AccountController extends Controller
{
    public function index(): void
    {
        $last = Session::get('last_order');
        header('X-Robots-Tag: noindex');
        header('Cache-Control: no-store');
        $this->view('account', [
            'title' => t('My orders'),
            'last' => $last ? Order::findByToken((string) $last) : null,
        ]);
    }

    public function find(): void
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
                self::redirect('/order/' . $order['public_token']);
            } else {
                RateLimiter::hit('find_order', RateLimiter::ip());
                RateLimiter::hit('find_order', "order-$id");
                $v->fail('order_number', t('No order has this number and this phone. Check both, or contact us.'));
            }
        }
        $this->backWithErrors('/account', $v);
    }
}
