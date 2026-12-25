<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

final class Order extends Model
{
    protected const TABLE = 'orders';
    /** The parcel stays with the shop, or came back to it: its pieces are in stock again. */
    public const CLOSED = ['Cancelled', 'Refused'];

    /** "Refused" arrives with database/upgrade-dashboard.sql. @return list<string> */
    public static function statuses(): array
    {
        return ['Pending', 'Confirmed', 'Shipped', 'Delivered', 'Cancelled', ...(PromoCode::installed() ? ['Refused'] : [])];
    }

    /** Parcels this phone number refused, not counting one order. */
    public static function refusedBy(string $phone, int $except = 0): int
    {
        return (int) Database::value("SELECT COUNT(*) FROM orders WHERE phone = ? AND status = 'Refused' AND id <> ?", [$phone, $except]);
    }

    public static function findByToken(string $token): ?array
    {
        return Database::first('SELECT * FROM orders WHERE public_token = ?', [$token]);
    }

    public static function findForCustomer(int $id, string $phone): ?array
    {
        return Database::first('SELECT * FROM orders WHERE id = ? AND phone = ?', [$id, $phone]);
    }

    /** Attach an order to an account, unless it already belongs to one. */
    public static function claim(int $id, int $customerId): void
    {
        Database::run('UPDATE orders SET customer_id = ? WHERE id = ? AND customer_id IS NULL', [$customerId, $id]);
    }

    public static function latestFor(int $customerId): ?array
    {
        return Database::first('SELECT * FROM orders WHERE customer_id = ? ORDER BY id DESC LIMIT 1', [$customerId]);
    }

    public static function forCustomer(int $customerId, int $page, int $perPage = 10): array
    {
        $total = (int) Database::value('SELECT COUNT(*) FROM orders WHERE customer_id = ?', [$customerId]);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        return [
            'items' => Database::all('SELECT * FROM orders WHERE customer_id = ? ORDER BY id DESC LIMIT ? OFFSET ?', [$customerId, $perPage, ($page - 1) * $perPage]),
            'total' => $total, 'pages' => $pages, 'page' => $page,
        ];
    }

    /** Create the order row and give it a readable number such as SP-00042. */
    public static function place(array $data): array
    {
        $id = self::create($data + ['public_token' => bin2hex(random_bytes(16))]);
        self::update($id, ['order_number' => sprintf('SP-%05d', $id)]);
        self::logStatus($id, 'Pending', null);
        return self::find($id);
    }

    public static function logStatus(int $id, string $status, ?int $userId): void
    {
        Database::run('INSERT INTO order_status_history (order_id, status, user_id) VALUES (?, ?, ?)', [$id, $status, $userId]);
    }

    public static function history(int $id): array
    {
        return Database::all(
            'SELECT h.*, u.name AS user_name FROM order_status_history h LEFT JOIN users u ON u.id = h.user_id WHERE h.order_id = ? ORDER BY h.id', [$id]
        );
    }

    public static function adminList(string $status, string $q, int $page, int $perPage = 20, string $origin = ''): array
    {
        $where = ['1 = 1'];
        $params = [];
        if (in_array($status, self::statuses(), true)) {
            $where[] = 'o.status = ?';
            $params[] = $status;
        }
        if ($origin !== '') {
            $where[] = 'o.origin = ?';
            $params[] = $origin;
        }
        if ($q !== '') {
            $like = '%' . addcslashes($q, '\\%_') . '%';
            $where[] = '(o.order_number LIKE ? OR o.customer_name LIKE ? OR o.phone LIKE ?)';
            array_push($params, $like, $like, '%' . addcslashes(preg_replace('/\s+/', '', $q), '\\%_') . '%');
        }
        $sql = ' FROM orders o WHERE ' . implode(' AND ', $where);
        $total = (int) Database::value('SELECT COUNT(*)' . $sql, $params);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        return [
            'items' => Database::all(
                'SELECT o.*, (SELECT COALESCE(SUM(quantity), 0) FROM order_items i WHERE i.order_id = o.id) AS item_count,
                    (SELECT COUNT(*) FROM orders r WHERE r.phone = o.phone AND r.status = \'Refused\' AND r.id <> o.id) AS refused_before' . $sql
                . ' ORDER BY o.id DESC LIMIT ? OFFSET ?', [...$params, $perPage, ($page - 1) * $perPage]
            ),
            'total' => $total, 'pages' => $pages, 'page' => $page,
        ];
    }

    /** Orders still waiting that came from the same connection. */
    public static function waitingFrom(string $origin, int $except): int
    {
        return $origin === '' ? 0 : (int) Database::value("SELECT COUNT(*) FROM orders WHERE origin = ? AND status = 'Pending' AND id <> ?", [$origin, $except]);
    }

    /** Everything ordered with this phone number, or from the account that has it now. */
    public static function ofPhone(string $phone, ?int $customerId): array
    {
        return Database::all(
            'SELECT o.*, (SELECT COALESCE(SUM(quantity), 0) FROM order_items i WHERE i.order_id = o.id) AS item_count, 0 AS refused_before
             FROM orders o WHERE o.phone = ? OR o.customer_id = ? ORDER BY o.id DESC LIMIT 200', [$phone, $customerId ?? 0]
        );
    }

    /** Full rows for the delivery slips, oldest first. */
    public static function withStatus(string $status, int $limit): array
    {
        return Database::all('SELECT * FROM orders WHERE status = ? ORDER BY id LIMIT ?', [$status, $limit]);
    }

    /** @return array<string,int> */
    public static function countsByStatus(): array
    {
        $counts = array_column(Database::all('SELECT status, COUNT(*) AS n FROM orders GROUP BY status'), 'n', 'status');
        return array_map('intval', array_replace(array_fill_keys(self::statuses(), 0), $counts));
    }

    /** Figures for the dashboard. Cancelled orders and refused parcels do not count as sales. */
    public static function summary(): array
    {
        return Database::first(
            "SELECT COALESCE(SUM(created_at >= CURDATE()), 0) AS orders_today,
                    COUNT(*) AS orders_month,
                    COALESCE(SUM(IF(status NOT IN ('Cancelled', 'Refused'), total, 0)), 0) AS sales_month
             FROM orders WHERE created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')"
        );
    }
}
