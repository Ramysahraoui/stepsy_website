<?php /** @var array $products */ use App\Core\View; ?>
<div class="wrap max-w-[96rem] pt-10 sm:pt-16 lg:px-10">
    <?= View::partial('partials/flash') ?>
    <h1 class="font-display text-5xl leading-tight sm:text-7xl"><?= e(t('Favourites')) ?></h1>
    <?php if ($products): ?>
        <?php if (!App\Core\CustomerAuth::user()): ?><p class="mt-4 text-soft"><?= e(t('Kept on this device.')) ?> <a class="link" href="<?= e(url('account')) ?>"><?= e(t('Sign in to find them everywhere')) ?></a></p><?php endif; ?>
        <div class="mt-10 grid grid-cols-2 gap-x-4 gap-y-10 lg:grid-cols-3 lg:gap-x-5"><?php foreach ($products as $product) { echo View::partial('shop/_card', compact('product')); } ?></div>
    <?php else: ?>
        <p class="mt-6 max-w-md text-lg text-soft"><?= e(t('Nothing here yet. Tap the heart beside a piece to keep it.')) ?></p>
        <a class="btn mt-8" href="<?= e(url('shop')) ?>"><?= e(t('Shop pyjamas')) ?></a>
    <?php endif; ?>
</div>
