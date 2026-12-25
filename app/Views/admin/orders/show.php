<div class="mb-6 flex flex-wrap items-center gap-3"><h1 class="text-2xl font-bold"><?= e(t('Order :number', ['number' => $order['order_number']])) ?></h1><?= App\Core\View::partial('admin/_status', ['status' => $order['status']]) ?><span class="text-soft"><?= e(format_date($order['created_at'], 'd/m/Y H:i')) ?></span><a class="btn-sm ml-auto" href="<?= e(url("/admin/orders/{$order['id']}/slip")) ?>" target="_blank"><?= e(t('Print the slip')) ?></a></div>
<?php if ($refused && !in_array($order['status'], App\Models\Order::CLOSED, true)): ?><p class="notice notice-error mb-6"><?= e(t($refused === 1 ? 'This number refused 1 parcel. Call to confirm before you send another.' : 'This number refused :n parcels. Call to confirm before you send another.', ['n' => $refused])) ?></p><?php endif; ?>
<div class="grid gap-6 lg:grid-cols-[3fr_2fr]">
    <section class="panel self-start"><h2 class="panel-title"><?= e(t('Items')) ?></h2>
        <ul class="divide-y divide-line"><?php foreach ($items as $item): ?>
            <li class="flex items-center gap-4 py-3"><img src="<?= e(image_url($item['image'], true)) ?>" alt="" class="aspect-4/5 w-14 rounded-lg bg-blush object-cover">
            <div class="flex-1"><p class="font-semibold"><?php if ($item['product_id']): ?><a class="hover:text-link" href="<?= e(url('/admin/products/' . $item['product_id'])) ?>"><?= e($item['product_name']) ?></a><?php else: ?><?= e($item['product_name']) ?><?php endif; ?></p><p class="text-soft"><?= e($item['color'] . ', ' . t('size :size', ['size' => $item['size']])) ?></p></div>
            <p class="text-right"><?= (int) $item['quantity'] ?> × <?= e(money($item['unit_price'])) ?></p></li>
        <?php endforeach; ?></ul>
        <dl class="space-y-1 border-t border-line pt-4"><div class="flex justify-between"><dt><?= e(t('Subtotal')) ?></dt><dd><?= e(money($order['subtotal'])) ?></dd></div><div class="flex justify-between"><dt><?= e(t('Delivery')) ?></dt><dd><?= e(money($order['delivery_fee'])) ?></dd></div><?php if (($order['promo_code'] ?? '') !== ''): ?><div class="flex justify-between"><dt><?= e(t('Code :code', ['code' => $order['promo_code']])) ?></dt><dd><?= e(money(-$order['discount'])) ?></dd></div><?php endif; ?><?php if (!empty($order['gift_wrap'])): ?><div class="flex justify-between"><dt><?= e(t('Gift wrapping')) ?></dt><dd><?= e(money($order['gift_fee'])) ?></dd></div><?php endif; ?><div class="flex justify-between text-lg font-bold"><dt><?= e(t('To collect in cash')) ?></dt><dd><?= e(money($order['total'])) ?></dd></div></dl>
    </section>
    <div class="space-y-6">
        <?php if (!empty($order['gift_wrap']) || !empty($order['discreet'])): ?><section class="panel border-berry"><h2 class="panel-title mb-3"><?= e(t('Before you close the parcel')) ?></h2>
            <ul class="space-y-3"><?php if (!empty($order['gift_wrap'])): ?><li><strong><?= e(t('Wrap it as a gift.')) ?></strong> <?php if ($order['gift_message'] !== ''): ?><?= e(t('Copy this onto the card:')) ?><span class="mt-2 block rounded-lg bg-blush p-3" dir="auto"><?= nl2br(e($order['gift_message'])) ?></span><?php else: ?><?= e(t('She left no message for the card.')) ?><?php endif; ?></li><?php endif; ?>
            <?php if (!empty($order['discreet'])): ?><li><strong><?= e(t('Discreet parcel.')) ?></strong> <?= e(t('No shop name and no mention of the contents outside.')) ?></li><?php endif; ?></ul></section><?php endif; ?>
        <section class="panel"><h2 class="panel-title mb-3"><?= e(t('Status')) ?></h2>
            <form method="post" action="<?= e(url("/admin/orders/{$order['id']}/status")) ?>" class="flex gap-2"><?= csrf_field() ?>
                <select class="input" name="status" aria-label="<?= e(t('Order status')) ?>"><?php foreach (App\Models\Order::statuses() as $status): ?><option value="<?= $status ?>" <?= $status === $order['status'] ? 'selected' : '' ?>><?= e(t($status)) ?></option><?php endforeach; ?></select><button class="btn-main shrink-0 whitespace-nowrap"><?= e(t('Update')) ?></button></form>
            <p class="hint mt-2"><?= e(t(App\Models\PromoCode::installed() ? 'Cancelled or refused, the items go back in stock.' : 'Cancelling puts the items back in stock.')) ?></p>
            <ol class="mt-4 space-y-1.5"><?php foreach ($history as $step): ?><li class="flex justify-between gap-3"><span><?= e(t($step['status'])) ?><?= $step['user_name'] ? ' <span class="text-soft">' . e(t('by :name', ['name' => $step['user_name']])) . '</span>' : '' ?></span><span class="text-soft"><?= e(format_date($step['created_at'], 'd/m H:i')) ?></span></li><?php endforeach; ?></ol></section>
        <section class="panel"><h2 class="panel-title mb-3"><?= e(t('Customer')) ?></h2>
            <p class="font-semibold"><?= e($order['customer_name']) ?></p><p><a class="link" href="tel:<?= e($order['phone']) ?>"><?= e($order['phone']) ?></a></p>
            <address class="mt-2 not-italic"><?= e($order['address']) ?><br><?= e($order['city']) ?>, <?= e($order['wilaya']) ?></address>
            <?php if ($order['notes']): ?><p class="mt-3 rounded-lg bg-blush p-3"><?= nl2br(e($order['notes'])) ?></p><?php endif; ?>
            <p class="mt-3"><a class="link" href="<?= e(url('/admin/customers/' . $order['phone'])) ?>"><?= e(t($orderCount === 1 ? 'Her first order. See her page' : 'See her :n orders', ['n' => $orderCount])) ?></a></p>
            <div class="mt-5 border-t border-line pt-4"><?= App\Core\View::partial('admin/customers/_note', ['phone' => $order['phone'], 'note' => $note, 'order' => (int) $order['id']]) ?></div></section>
    </div>
</div>
