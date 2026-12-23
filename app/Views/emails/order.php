<?php /** @var array $order @var array $items */ ?>
<div style="font-family:Arial,sans-serif;color:#3b1f3a;max-width:560px">
<h1 style="font-size:22px"><?= e(t('New order :number', ['number' => $order['order_number']])) ?></h1>
<p><strong><?= e($order['customer_name']) ?></strong><br>
<a href="tel:<?= e($order['phone']) ?>"><?= e($order['phone']) ?></a><br>
<?= e($order['address']) ?>, <?= e($order['city']) ?>, <?= e($order['wilaya']) ?></p>
<?php if ($order['notes']): ?><p><?= e(t('Notes: :notes', ['notes' => $order['notes']])) ?></p><?php endif; ?>
<table style="width:100%;border-collapse:collapse">
<?php foreach ($items as $item): ?><tr>
<td style="padding:8px 0;border-bottom:1px solid #ecdde5"><?= (int) $item['quantity'] ?> × <?= e($item['product_name']) ?> (<?= e($item['color']) ?>, <?= e(size_label($item['size'])) ?>) </td>
<td style="padding:8px 0;border-bottom:1px solid #ecdde5;text-align:right"><?= e(money($item['unit_price'] * $item['quantity'])) ?></td>
</tr><?php endforeach; ?>
</table>
<p><?= e(t('Delivery: :fee', ['fee' => money($order['delivery_fee'])])) ?><br><strong><?= e(t('To collect: :total', ['total' => money($order['total'])])) ?></strong></p>
<p><a href="<?= e(full_url('/admin/orders/' . $order['id'])) ?>"><?= e(t('Open the order')) ?></a></p>
</div>
