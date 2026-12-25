<?php /** @var array $order @var array $items */ ?>
<div style="font-family:Arial,sans-serif;color:#3b1f3a;max-width:560px">
<h1 style="font-size:22px"><?= e(t('New order :number', ['number' => $order['order_number']])) ?></h1>
<p><strong><?= e($order['customer_name']) ?></strong><br>
<a href="tel:<?= e($order['phone']) ?>"><?= e($order['phone']) ?></a><br>
<?= e($order['address']) ?>, <?= e($order['city']) ?>, <?= e($order['wilaya']) ?></p>
<?php if ($order['notes']): ?><p><?= e(t('Notes: :notes', ['notes' => $order['notes']])) ?></p><?php endif; ?>
<?php if ($refused = App\Models\Order::refusedBy($order['phone'], (int) $order['id'])): ?><p><strong><?= e(t('Careful: this number already refused :n.', ['n' => $refused])) ?></strong></p><?php endif; ?>
<?php if (!empty($order['gift_wrap'])): ?><p><strong><?= e(t('Wrap it as a gift.')) ?></strong><?php if ($order['gift_message'] !== ''): ?> <?= e(t('Copy this onto the card:')) ?><br><?= nl2br(e($order['gift_message'])) ?><?php endif; ?></p><?php endif; ?>
<?php if (!empty($order['discreet'])): ?><p><strong><?= e(t('Discreet parcel.')) ?></strong> <?= e(t('No shop name and no mention of the contents outside.')) ?></p><?php endif; ?>
<table style="width:100%;border-collapse:collapse">
<?php foreach ($items as $item): ?><tr>
<td style="padding:8px 0;border-bottom:1px solid #ecdde5"><?= (int) $item['quantity'] ?> × <?= e($item['product_name']) ?> (<?= e($item['color']) ?>, <?= e($item['size']) ?>) </td>
<td style="padding:8px 0;border-bottom:1px solid #ecdde5;text-align:right"><?= e(money($item['unit_price'] * $item['quantity'])) ?></td>
</tr><?php endforeach; ?>
</table>
<p><?= e(t('Delivery: :fee', ['fee' => money($order['delivery_fee'])])) ?><br><?php if (!empty($order['gift_wrap'])): ?><?= e(t('Gift wrapping')) ?><?= e(' : ' . money($order['gift_fee'])) ?><br><?php endif; ?><?php if (($order['promo_code'] ?? '') !== ''): ?><?= e(t('Code :code', ['code' => $order['promo_code']]) . ' : ' . money(-$order['discount'])) ?><br><?php endif; ?><strong><?= e(t('To collect: :total', ['total' => money($order['total'])])) ?></strong></p>
<p><a href="<?= e(full_url('/admin/orders/' . $order['id'])) ?>"><?= e(t('Open the order')) ?></a></p>
</div>
