<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Lang;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\StockRequest;

final class OrderService
{
    /**
     * Turn a cart into an order: lock stock, copy prices, take stock, alert the owner.
     * All or nothing, so two shoppers can never buy the same last piece.
     * @param array<int,int> $cart
     * @param array{customer_name:string,phone:string,city:string,address:string,notes:string,gift_fee?:float} $customer who, where, and the wrapping she chose
     * @param array<string,mixed> $wilaya
     */
    public static function place(array $cart, array $customer, array $wilaya, float $expectedSubtotal, string $promoCode = ''): array
    {
        // One order at a time, so the limits hold even for orders sent at the same moment.
        $lock = 'orders-' . md5((string) Database::value('SELECT DATABASE()')); // the server is shared with other sites
        if (!Database::value('SELECT GET_LOCK(?, 8)', [$lock])) {
            throw new StockException(t('Many people are ordering right now. Press the button again.'));
        }
        try {
            OrderGuard::check($customer['phone'], (int) array_sum($cart));
            $order = self::record($cart, $customer, $wilaya, $expectedSubtotal, $promoCode);
        } finally {
            Database::value('SELECT RELEASE_LOCK(?)', [$lock]);
        }
        OrderGuard::watch();
        return $order;
    }

    private static function record(array $cart, array $customer, array $wilaya, float $expectedSubtotal, string $promoCode): array
    {
        return Database::transaction(static function () use ($cart, $customer, $wilaya, $expectedSubtotal, $promoCode): array {
            if ($promoCode !== '') {
                PromoCode::lock($promoCode); // before anything is read, so the uses counted below are up to date
            }
            $variants = Product::purchasable(array_keys($cart), true);
            $subtotal = 0.0;
            foreach ($cart as $id => $quantity) {
                if (($variants[$id]['stock'] ?? 0) < $quantity) {
                    throw new StockException(t('Your order was not placed: something in your cart just sold out or has fewer left. We updated your cart.'));
                }
                $subtotal += (float) $variants[$id]['price'] * $quantity;
            }
            if (abs($subtotal - $expectedSubtotal) > 0.009) {
                throw new StockException(t('A price changed while you were ordering. Check the new total, then place your order.'));
            }
            $fee = Cart::deliveryFee($subtotal, (float) $wilaya['delivery_fee']);
            $discount = 0.0;
            if ($promoCode !== '') {
                [$promo, $error] = PromoCode::check($promoCode, $subtotal, $customer['phone']);
                if (!$promo) {
                    throw new StockException($error);
                }
                $discount = PromoCode::discount($promo, $subtotal, $fee);
                $customer += ['promo_code' => $promo['code'], 'discount' => $discount];
            }
            $order = Order::place($customer + (OrderGuard::installed() ? ['origin' => OrderGuard::origin()] : []) + [
                'wilaya' => $wilaya['name'],
                'subtotal' => $subtotal,
                'delivery_fee' => $fee,
                'total' => $subtotal + $fee + ($customer['gift_fee'] ?? 0) - $discount,
            ]);
            foreach ($cart as $id => $quantity) {
                $v = $variants[$id];
                OrderItem::create([
                    'order_id' => $order['id'],
                    'product_id' => $v['product_id'],
                    'variant_id' => $id,
                    'product_name' => $v['name'],
                    'size' => $v['size'],
                    'color' => $v['color'],
                    'unit_price' => $v['price'],
                    'quantity' => $quantity,
                ]);
                self::take($v, $quantity);
            }
            $refused = Order::refusedBy($order['phone']);
            Lang::forOwner(static fn () => Notification::push(
                'order',
                t('New order :number', ['number' => $order['order_number']]),
                "{$order['customer_name']}, {$order['wilaya']}, " . money($order['total']) . ($refused ? '. ' . t('Careful: this number already refused :n.', ['n' => $refused]) : ''),
                "/admin/orders/{$order['id']}"
            ));
            return $order;
        });
    }

    /**
     * Cancelling, or a refused parcel, gives stock back; reopening the order takes it again.
     * With $only, nothing happens unless the order still has that status. Says whether it changed.
     */
    public static function changeStatus(int $orderId, string $status, int $userId, string $only = ''): bool
    {
        return Database::transaction(static function () use ($orderId, $status, $userId, $only): bool {
            $current = Database::value('SELECT status FROM orders WHERE id = ? FOR UPDATE', [$orderId]);
            if ($current === $status || $current === false || ($only !== '' && $current !== $only)) {
                return false;
            }
            $closing = in_array($status, Order::CLOSED, true);
            if ($closing !== in_array($current, Order::CLOSED, true)) {
                foreach (OrderItem::forOrder($orderId) as $item) {
                    if (!$item['variant_id']) {
                        continue; // variant was deleted since
                    }
                    if ($closing) {
                        Database::run('UPDATE product_variants SET stock = stock + ? WHERE id = ?', [$item['quantity'], $item['variant_id']]);
                        if ((int) Database::value('SELECT stock FROM product_variants WHERE id = ?', [$item['variant_id']]) === (int) $item['quantity']) {
                            StockRequest::restocked((int) $item['variant_id']); // it was sold out
                        }
                        continue;
                    }
                    $variant = Database::first(
                        'SELECT v.id AS variant_id, v.product_id, v.size, v.color, v.stock, p.name, p.low_stock_threshold
                         FROM product_variants v JOIN products p ON p.id = v.product_id WHERE v.id = ? FOR UPDATE', [$item['variant_id']]
                    );
                    if ($variant['stock'] < $item['quantity']) {
                        throw new StockException(t('Cannot reopen: only :n left of :item.', ['n' => $variant['stock'], 'item' => "{$item['product_name']} ({$item['color']}, " . $item['size'] . ')']));
                    }
                    self::take($variant, (int) $item['quantity']);
                }
            }
            Order::update($orderId, ['status' => $status]);
            Order::logStatus($orderId, $status, $userId);
            return true;
        });
    }

    /** @param array<string,mixed> $variant a locked variant row */
    private static function take(array $variant, int $quantity): void
    {
        Database::run('UPDATE product_variants SET stock = stock - ? WHERE id = ?', [$quantity, $variant['variant_id']]);
        $left = (int) $variant['stock'] - $quantity;
        $threshold = (int) $variant['low_stock_threshold'];
        if ($left === 0 || ($left <= $threshold && (int) $variant['stock'] > $threshold)) {
            Lang::forOwner(static fn () => Notification::lowStock((int) $variant['product_id'], $variant['name'], $variant['size'], $variant['color'], $left));
        }
    }
}
