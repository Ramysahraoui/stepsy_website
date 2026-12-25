<?php /** Contents of the side panel. @var array $cart @var string $notice */ ?>
<div class="flex min-h-0 flex-1 flex-col" data-count="<?= App\Services\Cart::count() ?>">
    <?php if ($cart['changed']): $notice = t('Some items sold out or have fewer left, so we updated your cart.'); endif; ?>
    <?php if ($notice !== ''): ?><p class="notice notice-info mx-6 mb-2"><?= e($notice) ?></p><?php endif; ?>
    <?php if (!$cart['lines']): ?>
        <div class="grid flex-1 place-content-center justify-items-center px-6 text-center">
            <p class="font-display text-3xl"><?= e(t('Nothing in here yet')) ?></p>
            <a class="btn mt-6" href="<?= e(url('shop')) ?>"><?= e(t('Shop pyjamas')) ?></a>
        </div>
    <?php else: ?>
        <ul class="min-h-0 flex-1 divide-y divide-line overflow-y-auto overscroll-contain px-6"><?php foreach ($cart['lines'] as $line) { echo App\Core\View::partial('cart/_line', ['line' => $line, 'inBag' => true]); } ?></ul>
        <div class="border-t border-line px-6 pt-5 pb-6">
            <p class="flex justify-between text-lg font-semibold"><span><?= e(t('Subtotal')) ?></span><span><?= e(money($cart['subtotal'])) ?></span></p>
            <p class="mt-1 text-soft"><?= e(t('Delivery is added once you choose your wilaya.')) ?></p>
            <a class="btn btn-jewel mt-4 w-full" href="<?= e(url('checkout')) ?>"><?= e(t('Check out')) ?></a>
            <a class="link mt-4 block text-center" href="<?= e(url('cart')) ?>"><?= e(t('View cart')) ?></a>
        </div>
    <?php endif; ?>
</div>
