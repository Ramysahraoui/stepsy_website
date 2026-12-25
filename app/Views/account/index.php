<?php /** @var array $customer @var array $results */ ?>
<div class="wrap max-w-3xl pt-8 sm:pt-12">
    <?= App\Core\View::partial('partials/flash') ?>
    <h1 class="font-display text-4xl leading-tight sm:text-5xl"><?= e(t('Hello, :name', ['name' => $customer['name']])) ?></h1>
    <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-1">
        <a class="link py-2" href="<?= e(url('account/profile')) ?>"><?= e(t('My details')) ?></a>
        <a class="link py-2" href="<?= e(url('wishlist')) ?>"><?= e(t('Favourites')) ?></a>
        <form method="post" action="<?= e(url('account/logout')) ?>"><?= csrf_field() ?><button class="min-h-11 text-soft underline underline-offset-4 hover:text-ink"><?= e(t('Sign out')) ?></button></form>
    </div>
    <h2 class="mt-10 text-xl font-bold"><?= e(t('My orders')) ?></h2>
    <?php if ($results['items']): ?>
    <ul class="mt-3 divide-y divide-line border-y border-line">
        <?php foreach ($results['items'] as $order): ?>
        <li class="relative flex items-center justify-between gap-4 py-4 hover:text-link">
            <div><a class="font-semibold after:absolute after:inset-0" href="<?= e(url('order/' . $order['public_token'])) ?>"><bdi><?= e($order['order_number']) ?></bdi></a><p class="text-sm text-soft"><?= e(long_date($order['created_at'])) ?></p></div>
            <div class="text-end"><p class="font-semibold"><?= e(t($order['status'])) ?></p><p class="text-sm text-soft"><?= e(money($order['total'])) ?></p></div>
        </li>
        <?php endforeach; ?>
    </ul>
    <?= App\Core\View::partial('partials/pagination', ['results' => $results, 'path' => 'account', 'query' => []]) ?>
    <?php else: ?>
    <p class="mt-3 text-soft"><?= e(t('No orders yet.')) ?></p>
    <a class="btn mt-6" href="<?= e(url('shop')) ?>"><?= e(t('Shop pyjamas')) ?></a>
    <?php endif; ?>
    <p class="mt-8"><a class="link" href="<?= e(url('account/order')) ?>"><?= e(t('Add an order placed without an account')) ?></a></p>
</div>
