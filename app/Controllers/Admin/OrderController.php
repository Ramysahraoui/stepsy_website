<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\HttpException;
use App\Core\Session;
use App\Models\CustomerNote;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\OrderService;
use App\Services\StockException;

final class OrderController extends Controller
{
    protected string $layout = 'admin';
    private const SLIPS = 50; // printed at once

    public function index(): void
    {
        $status = $this->query('status');
        $status = in_array($status, Order::statuses(), true) ? $status : '';
        $q = mb_substr($this->query('q'), 0, 80);
        $this->view('admin/orders/index', [
            'title' => t('Orders'),
            'status' => $status,
            'q' => $q,
            'counts' => Order::countsByStatus(),
            'results' => Order::adminList($status, $q, $this->page()),
        ]);
    }

    public function show(int $id): void
    {
        $order = $this->findOr404(Order::find($id));
        Notification::markLinkRead("/admin/orders/$id");
        $this->view('admin/orders/show', [
            'title' => t('Order :number', ['number' => $order['order_number']]),
            'order' => $order,
            'items' => OrderItem::forOrder($id),
            'history' => Order::history($id),
            'refused' => Order::refusedBy($order['phone'], $id),
            'orderCount' => count(Order::ofPhone($order['phone'], null)),
            'note' => CustomerNote::get($order['phone']),
        ]);
    }

    /** One delivery slip. */
    public function slip(int $id): void
    {
        $this->slips([$this->findOr404(Order::find($id))]);
    }

    /** One slip per confirmed order, ready to print together. */
    public function confirmedSlips(): void
    {
        $orders = Order::withStatus('Confirmed', self::SLIPS);
        if (!$orders) {
            Session::flash('info', t('No confirmed order to print.'));
            self::redirect('/admin/orders');
        }
        $this->slips($orders);
    }

    private function slips(array $orders): void
    {
        foreach ($orders as &$order) {
            $order['items'] = OrderItem::forOrder((int) $order['id']);
        }
        unset($order);
        $this->layout = 'print';
        $this->view('admin/orders/slips', ['title' => t('Delivery slips'), 'orders' => $orders]);
    }

    public function updateStatus(int $id): void
    {
        $this->findOr404(Order::find($id));
        $status = $this->input('status');
        if (!in_array($status, Order::statuses(), true)) {
            throw new HttpException(422, t('Unknown order status.'));
        }
        try {
            OrderService::changeStatus($id, $status, (int) Auth::user()['id']);
            Session::flash('success', t('Order marked as “:status”.', ['status' => t($status)]));
        } catch (StockException $e) {
            Session::flash('error', $e->getMessage());
        }
        self::redirect("/admin/orders/$id");
    }
}
