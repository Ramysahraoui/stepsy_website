<div class="mb-6 flex flex-wrap items-center gap-3"><h1 class="text-2xl font-bold"><?= e(t('Order :number', ['number' => $order['order_number']])) ?></h1><?= App\Core\View::partial('admin/_status', ['status' => $order['status']]) ?><span class="text-soft"><?= e(format_date($order['created_at'], 'd/m/Y H:i')) ?></span></div>
<div class="grid gap-6 lg:grid-cols-[3fr_2fr]">
    <section class="panel self-start"><h2 class="panel-title"><?= e(t('Items')) ?></h2>
        <ul class="divide-y divide-line"><?php foreach ($items as $item): ?>
            <li class="flex items-center gap-4 py-3"><img src="<?= e(image_url($item['image'], true)) ?>" alt="" class="aspect-4/5 w-14 rounded-lg bg-blush object-cover">
            <div class="flex-1"><p class="font-semibold"><?php if ($item['product_id']): ?><a class="hover:text-link" href="<?= e(url('/admin/products/' . $item['product_id'])) ?>"><?= e($item['product_name']) ?></a><?php else: ?><?= e($item['product_name']) ?><?php endif; ?></p><p class="text-soft"><?= e($item['color'] . ', ' . t('size :size', ['size' => size_label($item['size'])])) ?></p></div>
            <p class="text-right"><?= (int) $item['quantity'] ?> × <?= e(money($item['unit_price'])) ?></p></li>
        <?php endforeach; ?></ul>
        <dl class="space-y-1 border-t border-line pt-4"><div class="flex justify-between"><dt><?= e(t('Subtotal')) ?></dt><dd><?= e(money($order['subtotal'])) ?></dd></div><div class="flex justify-between"><dt><?= e(t('Delivery')) ?></dt><dd><?= e(money($order['delivery_fee'])) ?></dd></div><div class="flex justify-between text-lg font-bold"><dt><?= e(t('To collect in cash')) ?></dt><dd><?= e(money($order['total'])) ?></dd></div></dl>
    </section>
    <div class="space-y-6">
        <section class="panel"><h2 class="panel-title mb-3"><?= e(t('Status')) ?></h2>
            <form method="post" action="<?= e(url("/admin/orders/{$order['id']}/status")) ?>" class="flex gap-2"><?= csrf_field() ?>
                <select class="input" name="status" aria-label="<?= e(t('Order status')) ?>"><?php foreach (App\Models\Order::STATUSES as $status): ?><option value="<?= $status ?>" <?= $status === $order['status'] ? 'selected' : '' ?>><?= e(t($status)) ?></option><?php endforeach; ?></select><button class="btn-main shrink-0 whitespace-nowrap"><?= e(t('Update')) ?></button></form>
            <p class="hint mt-2"><?= e(t('Cancelling puts the items back in stock.')) ?></p>
            <ol class="mt-4 space-y-1.5"><?php foreach ($history as $step): ?><li class="flex justify-between gap-3"><span><?= e(t($step['status'])) ?><?= $step['user_name'] ? ' <span class="text-soft">' . e(t('by :name', ['name' => $step['user_name']])) . '</span>' : '' ?></span><span class="text-soft"><?= e(format_date($step['created_at'], 'd/m H:i')) ?></span></li><?php endforeach; ?></ol></section>
        <section class="panel"><h2 class="panel-title mb-3"><?= e(t('Customer')) ?></h2>
            <p class="font-semibold"><?= e($order['customer_name']) ?></p><p><a class="link" href="tel:<?= e($order['phone']) ?>"><?= e($order['phone']) ?></a></p>
            <address class="mt-2 not-italic"><?= e($order['address']) ?><br><?= e($order['city']) ?>, <?= e($order['wilaya']) ?></address>
            <?php if ($order['notes']): ?><p class="mt-3 rounded-lg bg-blush p-3"><?= nl2br(e($order['notes'])) ?></p><?php endif; ?></section>
    </div>
</div>
