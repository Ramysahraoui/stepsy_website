<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\View;
use App\Models\Product;
use App\Services\Cart;

final class CartController extends Controller
{
    public function index(): void
    {
        if ($this->isFetch()) {
            header('Cache-Control: no-store');
            echo $this->bag();
            return;
        }
        $this->view('cart/index', ['title' => t('Your cart'), 'cart' => Cart::contents()]);
    }

    public function add(): void
    {
        $variantId = (int) $this->input('variant_id');
        $variant = Product::purchasable([$variantId])[$variantId] ?? null;
        $before = Cart::raw()[$variantId] ?? 0;
        $wanted = max(1, min(Cart::MAX_PER_ITEM, (int) $this->input('quantity')));
        $kept = $variant ? Cart::set($variantId, $before + $wanted) : 0;

        [$ok, $message] = match (true) {
            !$variant => [false, t('Choose a colour and a size first.')],
            (int) $variant['stock'] === 0 => [false, t('That size just sold out. Try another one.')],
            $kept === 0 => [false, t('Your cart is full. Remove something first.')],
            $kept === $before => [false, t('You already have :n in your cart, the most we can sell you right now.', ['n' => $before])],
            $kept < $before + $wanted => [true, t('We added what we could: you now have :n in your cart.', ['n' => $kept])],
            default => [true, t(':name is in your cart.', ['name' => Product::localize($variant)['name']])],
        };
        if ($this->isFetch()) {
            $this->json(['ok' => $ok, 'message' => $message, 'count' => Cart::count(), 'bag' => $ok ? $this->bag($kept < $before + $wanted ? $message : '') : null], $ok ? 200 : 422);
            return;
        }
        Session::flash($ok ? 'success' : 'error', $message);
        self::redirect($ok || !$variant ? '/cart' : '/product/' . $variant['slug']);
    }

    public function update(): void
    {
        $notice = '';
        $variantId = (int) $this->input('variant_id');
        if (isset(Cart::raw()[$variantId])) {
            $wanted = (int) $this->input('quantity');
            $kept = Cart::set($variantId, $wanted);
            if ($wanted > 0 && $kept < $wanted) {
                $notice = $kept ? t('Only :n available for that item.', ['n' => $kept]) : t('That item just sold out, so we removed it.');
            }
        }
        if ($this->isFetch()) {
            header('Cache-Control: no-store');
            echo $this->bag($notice);
            return;
        }
        if ($notice !== '') {
            Session::flash('info', $notice);
        }
        self::redirect('/cart');
    }

    /** The side panel, ready to drop into the page. */
    private function bag(string $notice = ''): string
    {
        return View::partial('cart/_bag', ['cart' => Cart::contents(), 'notice' => $notice]);
    }
}
