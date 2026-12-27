<?php
/** @var array $user @var ?array $summary @var ?array $counts @var array $orders @var array $lowStock @var int $unreadMessages */
use App\Core\Auth;
use App\Core\View;
use App\Models\Setting;

$hour = (int) date('G');
$figures = array_filter([
    $counts ? [t('Waiting to confirm'), $counts['Pending'], '/admin/orders?status=Pending'] : null,
    $counts ? [t('Orders today'), $summary['orders_today'], '/admin/orders'] : null,
    $counts ? [t('Orders this month'), $summary['orders_month'], '/admin/orders'] : null,
    Auth::can('sales') ? [t('Sales this month'), money($summary['sales_month']), '/admin/sales'] : null,
]);
?>
<div class="office-hello">
    <div><h1><?= e(t($hour >= 5 && $hour < 18 ? 'Good morning, :name' : 'Good evening, :name', ['name' => strtok($user['name'], ' ')])) ?></h1>
        <p class="mt-2 text-lg text-soft"><?= e(long_date(date('Y-m-d'))) ?></p></div>
    <img src="<?= e(asset('brand/sign-lit.webp')) ?>" alt="" width="1500" height="1152" class="office-sign">
</div>
<?php if ($figures): ?><dl class="office-figures"><?php foreach ($figures as [$label, $value, $href]): ?>
    <div class="relative"><dt><a class="after:absolute after:inset-0" href="<?= e(url($href)) ?>"><?= e($label) ?></a></dt><dd><?= e($value) ?></dd></div><?php endforeach; ?>
</dl><?php endif; ?>
<?php if (Auth::isOwner() && (!Setting::get('instagram_url') || !Setting::get('facebook_url') || !Setting::get('tiktok_url'))): ?><p class="notice notice-info mt-6"><?= e(t('Some social links are missing from the footer.')) ?> <a class="link" href="<?= e(url('/admin/settings')) ?>"><?= e(t('Add them')) ?></a></p><?php endif; ?>
<?php if ($unreadMessages): ?><p class="notice notice-info mt-6"><?= e(t($unreadMessages === 1 ? t(':n unread message') : t(':n unread messages'), ['n' => $unreadMessages])) ?>. <a class="link" href="<?= e(url('/admin/messages')) ?>"><?= e(t('Read')) ?></a></p><?php endif; ?>
<div class="mt-8 grid gap-6 <?= Auth::can('orders') && Auth::can('products') ? 'xl:grid-cols-[3fr_2fr]' : '' ?>">
    <?php if (Auth::can('orders')): ?><section class="panel min-w-0"><div class="mb-3 flex items-baseline justify-between gap-3"><h2 class="panel-title"><?= e(t('Latest orders')) ?></h2><a class="link" href="<?= e(url('/admin/orders')) ?>"><?= e(t('See all')) ?></a></div>
        <?php if ($orders): ?><?= View::partial('admin/orders/_table', compact('orders')) ?><?php else: ?><p class="text-soft"><?= e(t('No orders yet. You will see an alert on the bell when the first one arrives.')) ?></p><?php endif; ?>
    </section><?php endif; ?>
    <?php if (Auth::can('products')): ?><section class="panel min-w-0"><div class="mb-3 flex items-baseline justify-between gap-3"><h2 class="panel-title"><?= e(t('Running low')) ?></h2><?php if (Auth::can('sales')): ?><a class="link" href="<?= e(url('/admin/sales')) ?>"><?= e(t('See all')) ?></a><?php endif; ?></div>
        <?php if ($lowStock): ?><ul class="divide-y divide-line"><?php foreach ($lowStock as $row): ?>
            <li class="flex items-center justify-between gap-3 py-2.5"><a class="hover:text-link" href="<?= e(url('/admin/products/' . $row['product_id'])) ?>"><span class="font-semibold"><?= e($row['name']) ?></span><span class="block text-sm text-soft"><?= e($row['color'] . ', ' . t('size :size', ['size' => $row['size']])) ?></span></a>
            <span class="tag <?= $row['stock'] ? 'bg-glow' : 'bg-alarm-soft text-alarm' ?>"><?= e($row['stock'] ? t(':n left', ['n' => (int) $row['stock']]) : t('Sold out')) ?></span></li>
        <?php endforeach; ?></ul><?php else: ?><p class="text-soft"><?= e(t('Every size has enough stock.')) ?></p><?php endif; ?>
    </section><?php endif; ?>
</div>
