<h1 class="mb-6 text-2xl font-bold">Dashboard</h1>
<dl class="grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-line bg-line lg:grid-cols-4">
    <?php foreach ([['Waiting to confirm', $counts['Pending'], '/admin/orders?status=Pending'], ['Orders today', $summary['orders_today'], '/admin/orders'], ['Orders this month', $summary['orders_month'], '/admin/orders'], ['Sales this month', money($summary['sales_month']), '/admin/orders']] as [$label, $value, $href]): ?>
        <div class="relative bg-white p-4 hover:bg-blush sm:p-5"><dt class="text-soft"><a class="after:absolute after:inset-0" href="<?= e(url($href)) ?>"><?= $label ?></a></dt><dd class="mt-1 text-2xl font-bold sm:text-3xl"><?= e($value) ?></dd></div>
    <?php endforeach; ?>
</dl>
<?php if (!App\Models\Setting::get('instagram_url') || !App\Models\Setting::get('facebook_url') || !App\Models\Setting::get('tiktok_url')): ?><p class="notice notice-info mt-6">Some social links are missing from the footer. <a class="link" href="<?= e(url('/admin/settings')) ?>">Add them</a></p><?php endif; ?>
<?php if ($unreadMessages): ?><p class="notice notice-info mt-6"><?= $unreadMessages ?> unread <?= $unreadMessages === 1 ? 'message' : 'messages' ?>. <a class="link" href="<?= e(url('/admin/messages')) ?>">Read</a></p><?php endif; ?>
<div class="mt-6 grid gap-6 xl:grid-cols-[3fr_2fr]">
    <section class="panel min-w-0"><div class="mb-2 flex justify-between"><h2 class="panel-title">Latest orders</h2><a class="link" href="<?= e(url('/admin/orders')) ?>">All orders</a></div>
        <?php if ($orders): ?><?= App\Core\View::partial('admin/orders/_table', compact('orders')) ?><?php else: ?><p class="text-soft">No orders yet. You will see an alert on the bell when the first one arrives.</p><?php endif; ?>
    </section>
    <section class="panel min-w-0"><h2 class="panel-title mb-2">Running low</h2>
        <?php if ($lowStock): ?><ul class="divide-y divide-line"><?php foreach ($lowStock as $row): ?>
            <li class="flex items-center justify-between gap-3 py-2.5"><a class="hover:text-link" href="<?= e(url('/admin/products/' . $row['product_id'])) ?>"><span class="font-semibold"><?= e($row['name']) ?></span><span class="block text-sm text-soft"><?= e($row['color']) ?>, size <?= e($row['size']) ?></span></a>
            <span class="tag <?= $row['stock'] ? 'bg-lamp/60' : 'bg-alarm-soft text-alarm' ?>"><?= $row['stock'] ? (int) $row['stock'] . ' left' : 'Sold out' ?></span></li>
        <?php endforeach; ?></ul><?php else: ?><p class="text-soft">Every size has enough stock.</p><?php endif; ?>
    </section>
</div>
