<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\Customer;
use App\Models\Order;
use App\Services\Wishlist;

/** Shop customers. Kept apart from Auth, so a customer session can never open the dashboard. */
final class CustomerAuth
{
    /** @param array<string,mixed> $customer */
    public static function login(array $customer): void
    {
        Session::regenerate();
        CSRF::rotate();
        Session::set('customer', [
            'id' => (int) $customer['id'],
            // Changing the password signs out every other session.
            'fingerprint' => hash('sha256', $customer['password_hash']),
        ]);
        Wishlist::adopt((int) $customer['id']);
    }

    public static function logout(): void
    {
        Session::forget('customer');
        Session::forget('last_order'); // the next person on this device must not see it
        Session::regenerate();
        CSRF::rotate();
    }

    /** @return array<string,mixed>|null */
    public static function user(): ?array
    {
        $session = Session::get('customer');
        if (!$session) {
            return null;
        }
        $customer = Customer::find($session['id']);
        if (!$customer || !hash_equals($session['fingerprint'], hash('sha256', $customer['password_hash']))) {
            Session::forget('customer');
            return null;
        }
        return $customer;
    }

    /** Add the order just placed on this device, as a guest, to the account. */
    public static function claimLastOrder(int $customerId): void
    {
        $token = Session::get('last_order');
        $order = $token ? Order::findByToken((string) $token) : null;
        if ($order) {
            Order::claim((int) $order['id'], $customerId);
        }
    }
}
