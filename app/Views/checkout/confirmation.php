<?php /** @var array $order @var array $items */ ?>
<div class="wrap max-w-3xl pt-8 sm:pt-12">
    <div class="border-s-4 border-berry bg-blush px-6 py-10 sm:px-12 sm:py-14">
        <h1 class="font-display text-4xl leading-tight  sm:text-5xl"><?= e(t($order['status'] === 'Pending' ? 'Order placed. Sleep well.' : 'Your order is ' . strtolower($order['status']))) ?></h1>
        <p class="mt-4 text-lg"><?= strtr(e(t('Your order number is :number.')), [':number' => '<strong><bdi>' . e($order['order_number']) . '</bdi></strong>']) ?><?php if ($order['status'] === 'Pending'): ?> <?= strtr(e(t('We will call :phone to confirm it before sending.')), [':phone' => '<strong><bdi dir="ltr">' . e($order['phone']) . '</bdi></strong>']) ?><?php endif; ?></p>
        <p class="mt-2"><?= e(t('Keep this page’s link to check your order later.')) ?></p>
    </div>
    <?php if (!App\Core\CustomerAuth::user() && App\Core\Session::get('last_order') === $order['public_token']): ?><p class="mt-6"><a class="link" href="<?= e(url('account/register')) ?>"><?= e(t('Create an account to find this order again')) ?></a></p><?php endif; ?>
    <h2 class="mt-10 text-xl font-bold"><?= e(t('What you ordered')) ?></h2>
    <ul class="mt-3 divide-y divide-line border-y border-line">
        <?php foreach ($items as $item): ?>
        <li class="flex items-center gap-4 py-4"><img src="<?= e(image_url($item['image'], true)) ?>" alt="" class="aspect-4/5 w-16  bg-tile object-cover">
            <div class="flex-1"><p class="font-semibold"><?= e(App\Models\OrderItem::displayName($item)) ?></p><p class="text-soft"><?= e(implode(t(',') . ' ', [color_name($item['color']), t('size :size', ['size' => $item['size']]), t('quantity :n', ['n' => $item['quantity']])])) ?></p></div>
            <p><?= e(money($item['unit_price'] * $item['quantity'])) ?></p></li>
        <?php endforeach; ?>
    </ul>
    <dl class="mt-4 space-y-1.5">
        <div class="flex justify-between"><dt><?= e(t('Subtotal')) ?></dt><dd><?= e(money($order['subtotal'])) ?></dd></div>
        <div class="flex justify-between"><dt><?= e(t('Delivery to :wilaya', ['wilaya' => wilaya_name($order['wilaya'])])) ?></dt><dd><?= $order['delivery_fee'] > 0 ? e(money($order['delivery_fee'])) : e(t('Free')) ?></dd></div>
        <?php if (($order['promo_code'] ?? '') !== ''): ?><div class="flex justify-between"><dt><?= e(t('Code :code', ['code' => $order['promo_code']])) ?></dt><dd><?= e(money(-$order['discount'])) ?></dd></div><?php endif; ?>
        <?php if (!empty($order['gift_wrap'])): ?><div class="flex justify-between"><dt><?= e(t('Gift wrapping')) ?></dt><dd><?= $order['gift_fee'] > 0 ? e(money($order['gift_fee'])) : e(t('Free')) ?></dd></div><?php endif; ?>
        <div class="flex justify-between text-xl font-bold"><dt><?= e(t('To pay on delivery')) ?></dt><dd><?= e(money($order['total'])) ?></dd></div>
    </dl>
    <p class="mt-6"><strong><?= e(t('Delivering to:')) ?></strong> <bdi><?= e($order['customer_name']) ?></bdi><?= e(t(',')) ?> <bdi><?= e($order['address']) ?></bdi><?= e(t(',')) ?> <bdi><?= e($order['city']) ?></bdi><?= e(t(',')) ?> <?= e(wilaya_name($order['wilaya'])) ?></p>
    <?php if (!empty($order['gift_wrap']) && $order['gift_message'] !== ''): ?><p class="mt-2"><strong><?= e(t('On the card:')) ?></strong> <bdi><?= nl2br(e($order['gift_message'])) ?></bdi></p><?php endif; ?>
    <?php if (!empty($order['discreet'])): ?><p class="mt-2"><?= e(t('Discreet parcel: nothing outside says what is inside.')) ?></p><?php endif; ?>
    <p class="mt-8 flex flex-wrap gap-3"><a class="btn-quiet" href="<?= e(url('shop')) ?>"><?= e(t('Keep shopping')) ?></a>
        <?php if ($whatsapp = whatsapp_link(t('Hello, I am writing about my order :number.', ['number' => $order['order_number']]))): ?><a class="btn-quiet" href="<?= e($whatsapp) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'size-5') ?><?= e(t('Ask about this order')) ?></a><?php endif; ?></p>
</div>
