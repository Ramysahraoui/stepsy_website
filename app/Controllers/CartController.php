<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Product;
use App\Services\Cart;

final class CartController extends Controller
{
    public function index(): void
    {
        $this->view('cart/index', ['title' => 'Your cart', 'cart' => Cart::contents()]);
    }

    public function add(): void
    {
        $variantId = (int) $this->input('variant_id');
        $variant = Product::purchasable([$variantId])[$variantId] ?? null;
        $before = Cart::raw()[$variantId] ?? 0;
        $wanted = max(1, min(Cart::MAX_PER_ITEM, (int) $this->input('quantity')));
        $kept = $variant ? Cart::set($variantId, $before + $wanted) : 0;

        [$ok, $message] = match (true) {
            !$variant => [false, 'Choose a colour and a size first.'],
            (int) $variant['stock'] === 0 => [false, 'That size just sold out. Try another one.'],
            $kept === 0 => [false, 'Your cart is full. Remove something first.'],
            $kept === $before => [false, "You already have $before in your cart, the most we can sell you right now."],
            $kept < $before + $wanted => [true, "We added what we could: you now have $kept in your cart."],
            default => [true, "{$variant['name']} is in your cart."],
        };
        if ($this->isFetch()) {
            $this->json(['ok' => $ok, 'message' => $message, 'count' => Cart::count()], $ok ? 200 : 422);
            return;
        }
        Session::flash($ok ? 'success' : 'error', $message);
        self::redirect($ok || !$variant ? '/cart' : '/product/' . $variant['slug']);
    }

    public function update(): void
    {
        $variantId = (int) $this->input('variant_id');
        if (isset(Cart::raw()[$variantId])) {
            $wanted = (int) $this->input('quantity');
            $kept = Cart::set($variantId, $wanted);
            if ($wanted > 0 && $kept < $wanted) {
                Session::flash('info', $kept ? "Only $kept available for that item." : 'That item just sold out, so we removed it.');
            }
        }
        self::redirect('/cart');
    }
}
