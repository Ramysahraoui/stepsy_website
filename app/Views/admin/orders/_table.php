<div class="relative overflow-x-auto"><table class="table"><thead><tr><th><?= e(t('Order')) ?></th><th><?= e(t('Customer')) ?></th><th><?= e(t('Total')) ?></th><th><?= e(t('Status')) ?></th></tr></thead><tbody>
<?php foreach ($orders as $order): ?>
    <tr class="relative hover:bg-blush"><td class="whitespace-nowrap"><a class="font-semibold after:absolute after:inset-0" href="<?= e(url('/admin/orders/' . $order['id'])) ?>"><?= e($order['order_number']) ?></a><span class="block text-sm text-soft"><?= e(time_ago($order['created_at'])) ?></span></td>
    <td><?= e($order['customer_name']) ?><span class="block text-sm text-soft"><?= e($order['wilaya']) ?></span></td>
    <td class="whitespace-nowrap"><?= e(money($order['total'])) ?><span class="block text-sm text-soft"><?= e(t((int) $order['item_count'] === 1 ? t(':n item') : t(':n items'), ['n' => (int) $order['item_count']])) ?></span></td>
    <td><?= App\Core\View::partial('admin/_status', ['status' => $order['status']]) ?></td></tr>
<?php endforeach; ?></tbody></table></div>
