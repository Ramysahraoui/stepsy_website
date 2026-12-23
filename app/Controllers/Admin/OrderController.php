<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\HttpException;
use App\Core\Session;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\OrderService;
use App\Services\StockException;

final class OrderController extends Controller
{
    protected string $layout = 'admin';

    public function index(): void
    {
        $status = $this->query('status');
        $status = in_array($status, Order::STATUSES, true) ? $status : '';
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
        ]);
    }

    public function updateStatus(int $id): void
    {
        $this->findOr404(Order::find($id));
        $status = $this->input('status');
        if (!in_array($status, Order::STATUSES, true)) {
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
