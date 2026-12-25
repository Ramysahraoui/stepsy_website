<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\CustomerAuth;
use App\Core\RateLimiter;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Models\Wilaya;
use App\Services\Cart;
use App\Services\Extras;
use App\Services\Mailer;
use App\Services\OrderService;
use App\Services\StockException;
use App\Services\Veil;

final class CheckoutController extends Controller
{
    private const SOLD_OUT = 'Everything in your cart just sold out, so your order was not placed.';

    public function index(): void
    {
        $cart = Cart::contents();
        if (!$cart['lines']) {
            // Keep the reason if the last item sold out while ordering.
            $reason = Session::flashed('error') ?? ($cart['changed'] ? t(self::SOLD_OUT) : null);
            $reason
                ? Session::flash('error', $reason)
                : Session::flash('info', t('Your cart is empty. Add something before checking out.'));
            self::redirect('/cart');
        }
        $account = CustomerAuth::user();
        $this->view('checkout/index', [
            'account' => $account,
            'known' => $account ? (Order::latestFor((int) $account['id']) ?? []) + ['customer_name' => $account['name'], 'phone' => $account['phone']] : [],
            'title' => t('Checkout'),
            'cart' => $cart,
            'wilayas' => Wilaya::active(),
            'giftPrice' => Extras::giftPrice(),
            'discreet' => Extras::discreet(),
            'freeFrom' => (float) Setting::get('free_delivery_from', '0'),
        ]);
    }

    public function store(): void
    {
        $cart = Cart::contents();
        if (!$cart['lines'] && $cart['changed']) {
            Session::flash('error', t(self::SOLD_OUT));
            self::redirect('/cart');
        }
        if (!$cart['lines']) {
            // Double tap on "Place order": the first one already went through.
            $last = Session::get('last_order');
            self::redirect($last ? "/order/$last" : '/cart');
        }

        $v = new Validator($_POST);
        $customer = [
            'customer_name' => $v->text('customer_name', t('your full name'), 120, true, 3),
            'phone' => $v->phone('phone'),
            'city' => $v->text('city', t('your city or commune'), 80),
            'address' => $v->text('address', t('your address'), 255, true, 5),
            'notes' => $v->text('notes', t('delivery notes'), 500, false),
        ];
        $giftPrice = Extras::giftPrice();
        if ($gift = $this->input('gift_wrap') === '1') {
            $message = $v->text('gift_message', t('the card'), 300, false);
        }
        // Only when signed in: orders without an account leave the column empty.
        if ($account = CustomerAuth::user()) {
            $customer['customer_id'] = (int) $account['id'];
        }
        $wilaya = Wilaya::findActive((int) $this->input('wilaya'));
        if (!$wilaya) {
            $v->fail('wilaya', t('Choose your wilaya.'));
        }
        if (!$v->passes()) {
            $this->backWithErrors('/checkout', $v);
        }
        if ($cart['changed']) {
            Session::flash('error', t('Something in your cart sold out or has fewer left. We updated it: check it before ordering.'));
            $this->keepInput();
        }
        if ($gift && ($giftPrice === null || abs((float) $this->input('gift_price') - $giftPrice) > 0.009)) {
            Session::flash('error', t('Gift wrapping changed while you were ordering. Check the new total, then place your order.'));
            $this->keepInput();
        }
        if ($gift) {
            $customer += ['gift_wrap' => 1, 'gift_message' => $message, 'gift_fee' => $giftPrice];
        }
        if ($this->input('discreet') === '1' && Extras::discreet()) {
            $customer['discreet'] = 1;
        }
        // Generous limit: many customers share one mobile network address.
        if ($this->input('website') !== '' || RateLimiter::tooMany('order', RateLimiter::ip(), 30, 60)) {
            Session::flash('error', t('Too many orders from this connection. Wait a few minutes, or contact us.'));
            $this->keepInput();
        }

        try {
            $order = OrderService::place(Cart::raw(), $customer, $wilaya, (float) $this->input('subtotal'));
        } catch (StockException $e) {
            Session::flash('error', $e->getMessage());
            $this->keepInput();
        }
        Cart::clear();
        Session::set('last_order', $order['public_token']);
        RateLimiter::hit('order', RateLimiter::ip());
        Mailer::newOrder($order);
        self::redirect('/order/' . $order['public_token']);
    }

    /** The long random token in the link is what keeps this page private. */
    public function confirmation(string $token): void
    {
        $order = $this->findOr404(Order::findByToken($token));
        header('X-Robots-Tag: noindex');
        header('Cache-Control: no-store');
        $this->view('checkout/confirmation', [
            'title' => t('Order :number', ['number' => $order['order_number']]),
            'order' => $order,
            'items' => array_map(Veil::cover(...), OrderItem::forOrder((int) $order['id'])),
        ]);
    }

    private function keepInput(): never
    {
        Session::flash('old', array_diff_key($_POST, ['_token' => 1]));
        self::redirect('/checkout');
    }
}
