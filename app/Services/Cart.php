<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Session;
use App\Models\Product;
use App\Models\Setting;

/** Session cart: only variant ids and quantities. Prices and stock always come from the database. */
final class Cart
{
    public const MAX_PER_ITEM = 10;
    public const MAX_LINES = 30;

    /** @return array<int,int> variant id => quantity */
    public static function raw(): array
    {
        return Session::get('cart', []);
    }

    public static function count(): int
    {
        return array_sum(self::raw());
    }

    /** Set a quantity (0 removes). Returns what was actually kept. */
    public static function set(int $variantId, int $quantity): int
    {
        $cart = self::raw();
        $variant = Product::purchasable([$variantId])[$variantId] ?? null;
        $quantity = min(max(0, $quantity), self::MAX_PER_ITEM, (int) ($variant['stock'] ?? 0));
        if ($quantity > 0 && !isset($cart[$variantId]) && count($cart) >= self::MAX_LINES) {
            return 0;
        }
        if ($quantity === 0) {
            unset($cart[$variantId]);
        } else {
            $cart[$variantId] = $quantity;
        }
        Session::set('cart', $cart);
        return $quantity;
    }

    public static function clear(): void
    {
        Session::forget('cart');
    }

    /**
     * Cart lines at today's price and stock. Quantities that no longer fit are lowered,
     * and $changed tells the page to say so.
     * @return array{lines:list<array<string,mixed>>,subtotal:float,changed:bool}
     */
    public static function contents(): array
    {
        $cart = self::raw();
        $variants = Product::purchasable(array_keys($cart));
        $lines = [];
        $subtotal = 0.0;
        $kept = [];
        foreach ($cart as $id => $quantity) {
            $variant = $variants[$id] ?? null;
            $quantity = min($quantity, self::MAX_PER_ITEM, (int) ($variant['stock'] ?? 0));
            if ($quantity < 1) {
                continue;
            }
            $kept[$id] = $quantity;
            $variant['quantity'] = $quantity;
            $variant['line_total'] = (float) $variant['price'] * $quantity;
            $subtotal += $variant['line_total'];
            $lines[] = Veil::cover(Product::localize($variant));
        }
        if ($changed = $kept !== $cart) {
            Session::set('cart', $kept);
        }
        return ['lines' => $lines, 'subtotal' => $subtotal, 'changed' => $changed];
    }

    public static function deliveryFee(float $subtotal, float $wilayaFee): float
    {
        $freeFrom = (float) Setting::get('free_delivery_from', '0');
        return $freeFrom > 0 && $subtotal >= $freeFrom ? 0.0 : $wilayaFee;
    }
}
