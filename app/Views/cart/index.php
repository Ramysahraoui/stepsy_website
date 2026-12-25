<?php /** @var array $cart */ ?>
<div class="wrap max-w-5xl pt-8 sm:pt-12">
    <h1 class="mb-6 font-display text-4xl "><?= e(t('Your cart')) ?></h1>
    <?= App\Core\View::partial('partials/flash') ?>
    <?php if ($cart['changed']): ?><p class="notice notice-info mb-6"><?= e(t('Some items sold out or have fewer left, so we updated your cart.')) ?></p><?php endif; ?>
    <?php if (!$cart['lines']): ?>
        <div class="rounded-sm bg-blush px-6 py-16 text-center">
            <p class="font-display text-2xl "><?= e(t('Nothing in here yet')) ?></p>
            <a class="btn mt-5" href="<?= e(url('shop')) ?>"><?= e(t('Shop pyjamas')) ?></a>
        </div>
    <?php else: ?>
    <div class="grid gap-10 lg:grid-cols-[1fr_20rem]">
        <ul class="divide-y divide-line border-y border-line">
            <?php foreach ($cart['lines'] as $line) { echo App\Core\View::partial('cart/_line', compact('line')); } ?>
        </ul>
        <aside class="self-start rounded-sm bg-blush p-6">
            <p class="flex justify-between text-lg font-semibold"><span><?= e(t('Subtotal')) ?></span><span><?= e(money($cart['subtotal'])) ?></span></p>
            <p class="mt-1"><?= e(t('Delivery is added once you choose your wilaya.')) ?></p>
            <a class="btn btn-jewel mt-5 w-full" href="<?= e(url('checkout')) ?>"><?= e(t('Check out')) ?></a>
            <a class="link mt-4 block text-center" href="<?= e(url('shop')) ?>"><?= e(t('Keep shopping')) ?></a>
        </aside>
    </div>
    <?php endif; ?>
</div>
