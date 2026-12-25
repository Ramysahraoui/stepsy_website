<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl font-bold"><?= e(t('Orders')) ?></h1><?php if ($counts['Confirmed']): ?><a class="btn-sm" href="<?= e(url('/admin/orders/slips')) ?>" target="_blank"><?= e(t('Print the slips of confirmed orders')) ?></a><?php endif; ?></div>
<nav class="no-bar mb-4 flex gap-2 overflow-x-auto" aria-label="<?= e(t('Order status')) ?>">
    <?php foreach (['' => array_sum($counts)] + $counts as $name => $count): ?>
        <a class="chip shrink-0 <?= $status === $name ? 'chip-on' : '' ?>" <?= $status === $name ? 'aria-current="page"' : '' ?> href="<?= e(url('/admin/orders', array_filter(['status' => $name, 'q' => $q]))) ?>"><?= e($name ? t($name) : t('All')) ?>&nbsp;<span class="opacity-75"><?= $count ?></span></a>
    <?php endforeach; ?>
</nav>
<form class="mb-4 flex max-w-md gap-2" method="get"><?php if ($status): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
    <input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="<?= e(t('Order number, name or phone')) ?>" aria-label="<?= e(t('Search orders')) ?>"><button class="btn-main"><?= e(t('Search')) ?></button></form>
<div class="panel"><?php if ($results['items']): ?><?= App\Core\View::partial('admin/orders/_table', ['orders' => $results['items']]) ?><?php else: ?><p class="text-soft"><?= e(t('No orders match.')) ?></p><?php endif; ?></div>
<?= App\Core\View::partial('partials/pagination', ['results' => $results, 'path' => '/admin/orders', 'query' => ['status' => $status, 'q' => $q]]) ?>
