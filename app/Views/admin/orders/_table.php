<div class="relative overflow-x-auto"><table class="table"><thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead><tbody>
<?php foreach ($orders as $order): ?>
    <tr class="relative hover:bg-blush"><td class="whitespace-nowrap"><a class="font-semibold after:absolute after:inset-0" href="<?= e(url('/admin/orders/' . $order['id'])) ?>"><?= e($order['order_number']) ?></a><span class="block text-sm text-soft"><?= e(time_ago($order['created_at'])) ?></span></td>
    <td><?= e($order['customer_name']) ?><span class="block text-sm text-soft"><?= e($order['wilaya']) ?></span></td>
    <td class="whitespace-nowrap"><?= e(money($order['total'])) ?><span class="block text-sm text-soft"><?= (int) $order['item_count'] ?> <?= (int) $order['item_count'] === 1 ? 'item' : 'items' ?></span></td>
    <td><?= App\Core\View::partial('admin/_status', ['status' => $order['status']]) ?></td></tr>
<?php endforeach; ?></tbody></table></div>
