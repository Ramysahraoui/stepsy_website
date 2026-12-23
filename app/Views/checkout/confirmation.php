<?php /** @var array $order @var array $items */ ?>
<div class="wrap max-w-3xl pt-8 sm:pt-12">
    <div class="piped rounded-[2.5rem] bg-butter px-8 py-12 sm:px-14 sm:py-16">
        <h1 class="font-display text-4xl leading-tight font-medium sm:text-5xl"><?= $order['status'] === 'Pending' ? 'Order placed. Sleep well.' : 'Your order is ' . e(strtolower($order['status'])) ?></h1>
        <p class="mt-4 text-lg">Your order number is <strong><?= e($order['order_number']) ?></strong>.<?php if ($order['status'] === 'Pending'): ?> We will call <strong><?= e($order['phone']) ?></strong> to confirm it before sending.<?php endif; ?></p>
        <p class="mt-2">Keep this page’s link to check your order later.</p>
    </div>
    <h2 class="mt-10 text-xl font-bold">What you ordered</h2>
    <ul class="mt-3 divide-y divide-line border-y border-line">
        <?php foreach ($items as $item): ?>
        <li class="flex items-center gap-4 py-4"><img src="<?= e(image_url($item['image'], true)) ?>" alt="" class="aspect-4/5 w-16 rounded-t-2xl rounded-b-md bg-blush object-cover">
            <div class="flex-1"><p class="font-semibold"><?= e($item['product_name']) ?></p><p class="text-soft"><?= e($item['color']) ?>, size <?= e($item['size']) ?>, quantity <?= (int) $item['quantity'] ?></p></div>
            <p><?= e(money($item['unit_price'] * $item['quantity'])) ?></p></li>
        <?php endforeach; ?>
    </ul>
    <dl class="mt-4 space-y-1.5">
        <div class="flex justify-between"><dt>Subtotal</dt><dd><?= e(money($order['subtotal'])) ?></dd></div>
        <div class="flex justify-between"><dt>Delivery to <?= e($order['wilaya']) ?></dt><dd><?= $order['delivery_fee'] > 0 ? e(money($order['delivery_fee'])) : 'Free' ?></dd></div>
        <div class="flex justify-between text-xl font-bold"><dt>To pay on delivery</dt><dd><?= e(money($order['total'])) ?></dd></div>
    </dl>
    <p class="mt-6"><strong>Delivering to:</strong> <?= e($order['customer_name']) ?>, <?= e($order['address']) ?>, <?= e($order['city']) ?>, <?= e($order['wilaya']) ?></p>
    <a class="btn-quiet mt-8" href="<?= e(url('shop')) ?>">Keep shopping</a>
</div>
