<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Lang;
use App\Core\RateLimiter;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Product;
use App\Models\Setting;
use App\Models\StockRequest;
use App\Services\Veil;
use App\Services\Wishlist;

/** The attentions around the shop: favourites, waiting for a size, covered photos, exchanges. */
final class ServiceController extends Controller
{
    public function wishlist(): void
    {
        header('X-Robots-Tag: noindex');
        header('Cache-Control: no-store');
        $this->view('wishlist', ['title' => t('Favourites'), 'products' => Product::pick(Wishlist::ids())]);
    }

    public function toggleWishlist(): void
    {
        $product = Product::pick([(int) $this->input('product_id')])[0] ?? null;
        $on = $product && Wishlist::toggle((int) $product['id']);
        if ($this->isFetch()) {
            $product ? $this->json(['on' => $on]) : $this->json(['error' => t('This piece is no longer in the shop.')], 404);
            return;
        }
        $this->redirectBack('/wishlist');
    }

    /** Uncover the photos of private collections for this visit, or cover them again. */
    public function veil(): void
    {
        Veil::set($this->input('show') === '1');
        if ($this->isFetch()) {
            $this->json(['ok' => true]);
            return;
        }
        $this->redirectBack('/shop');
    }

    /** "Tell me when it is back" for one sold-out colour and size. */
    public function wait(): void
    {
        $variantId = (int) $this->input('variant_id');
        $variant = $this->findOr404(StockRequest::installed() ? StockRequest::soldOut($variantId) : null);
        $back = '/product/' . $variant['slug'];
        $v = new Validator($_POST);
        $phone = $v->phone('phone');
        if ($v->passes() && RateLimiter::tooMany('stock_request', RateLimiter::ip(), 20, 60)) {
            $v->fail('phone', t('Too many tries. Wait an hour, or contact us.'));
        }
        if (!$v->passes()) {
            $this->backWithErrors($back . '#waiting', $v);
        }
        if ($this->input('website') === '') {
            StockRequest::add($variantId, $phone, Lang::locale());
            RateLimiter::hit('stock_request', RateLimiter::ip());
        }
        Session::flash('success', t('Noted. We will call or message you when :color, size :size is back.', ['color' => color_name($variant['color']), 'size' => $variant['size']]));
        self::redirect($back);
    }

    public function exchanges(): void
    {
        $text = Setting::translated('exchange_policy');
        $this->findOr404($text === '' ? null : [$text]);
        $this->view('exchanges', ['title' => t('Exchanges'), 'text' => $text]);
    }
}
