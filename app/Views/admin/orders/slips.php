<?php
/** One A4 page per order: the label for the outside on top, the note for the inside below. @var array $orders each with its items */
use App\Models\Setting;
$shop = App\Core\Env::get('APP_NAME', 'Stepsy Pyjama');
$phone = Setting::get('shop_phone') ?: Setting::get('whatsapp_number');
$codes = array_column(App\Models\Wilaya::all(), 'code', 'name');
?>
<div class="paper-bar"><button type="button" class="btn-main" data-print data-js-only hidden><?= e(t('Print')) ?></button><p data-no-js><?= e(t('Print this page from your browser’s menu.')) ?></p>
    <p><?= e(t('Cut along the line. Stick the top on the parcel, put the bottom inside.')) ?></p><a class="link" href="<?= e(url(count($orders) === 1 ? '/admin/orders/' . $orders[0]['id'] : '/admin/orders?status=Confirmed')) ?>"><?= e(t('Back')) ?></a></div>
<?php foreach ($orders as $order): $gift = !empty($order['gift_wrap']); $discreet = !empty($order['discreet']); ?>
<article class="slip">
    <section class="slip-out">
        <div class="slip-row"><p><?= e(t('Sender')) ?><br><strong><?= e($discreet ? ($phone ?: '') : $shop) ?></strong><?php if (!$discreet && $phone): ?><br><?= e($phone) ?><?php endif; ?></p><p class="slip-end"><strong><?= e($order['order_number']) ?></strong><br><?= e(format_date($order['created_at'])) ?></p></div>
        <div class="slip-to"><p><?= e(t('To')) ?></p><p class="slip-name" dir="auto"><?= e($order['customer_name']) ?></p><p class="slip-phone"><?= e($order['phone']) ?></p>
            <p dir="auto"><?= e($order['address']) ?></p><p dir="auto"><?= e($order['city']) ?></p><p class="slip-wilaya"><?= isset($codes[$order['wilaya']]) ? sprintf('%02d', $codes[$order['wilaya']]) . ' ' : '' ?><?= e($order['wilaya']) ?></p>
            <?php if ($order['notes'] !== ''): ?><p class="slip-notes" dir="auto"><?= nl2br(e($order['notes'])) ?></p><?php endif; ?></div>
        <p class="slip-cash"><span><?= e(t('To collect in cash')) ?></span> <strong><?= e(money($order['total'])) ?></strong></p>
    </section>
    <section class="slip-in">
        <div class="slip-row"><p class="slip-shop font-display"><?= e($shop) ?></p><p class="slip-end"><?= e(t('Order :number', ['number' => $order['order_number']])) ?></p></div>
        <ul><?php foreach ($order['items'] as $item): ?><li><span class="slip-box" aria-hidden="true"></span><span><?= (int) $item['quantity'] ?> × <strong><?= e($item['product_name']) ?></strong>, <?= e($item['color']) ?>, <?= e(t('size :size', ['size' => $item['size']])) ?></span><?php if (!$gift): ?><span class="slip-end"><?= e(money($item['unit_price'] * $item['quantity'])) ?></span><?php endif; ?></li><?php endforeach; ?></ul>
        <?php if (!$gift): /* a gift travels without its prices */ ?><dl>
            <div><dt><?= e(t('Delivery')) ?></dt><dd><?= e(money($order['delivery_fee'])) ?></dd></div>
            <?php if (($order['discount'] ?? 0) > 0): ?><div><dt><?= e(t('Code :code', ['code' => $order['promo_code']])) ?></dt><dd><?= e(money(-$order['discount'])) ?></dd></div><?php endif; ?>
            <div class="slip-total"><dt><?= e(t('Total')) ?></dt><dd><?= e(money($order['total'])) ?></dd></div></dl><?php endif; ?>
    </section>
</article>
<?php endforeach; ?>
