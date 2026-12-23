<?php /** @var array $cart */ ?>
<div class="wrap max-w-5xl pt-8 sm:pt-12">
    <h1 class="mb-6 font-display text-4xl font-medium">Your cart</h1>
    <?= App\Core\View::partial('partials/flash') ?>
    <?php if ($cart['changed']): ?><p class="notice notice-info mb-6">Some items sold out or have fewer left, so we updated your cart.</p><?php endif; ?>
    <?php if (!$cart['lines']): ?>
        <div class="rounded-3xl bg-blush px-6 py-16 text-center">
            <p class="font-display text-2xl font-medium">Nothing in here yet</p>
            <a class="btn mt-5" href="<?= e(url('shop')) ?>">Shop pyjamas</a>
        </div>
    <?php else: ?>
    <div class="grid gap-10 lg:grid-cols-[1fr_20rem]">
        <ul class="divide-y divide-line border-y border-line">
            <?php foreach ($cart['lines'] as $line): $lineId = (int) $line['variant_id']; ?>
            <li class="flex gap-4 py-5">
                <img src="<?= e(image_url($line['image'], true)) ?>" alt="" class="aspect-4/5 w-24 shrink-0 self-start rounded-t-3xl rounded-b-md bg-blush object-cover">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap justify-between gap-x-4">
                        <h2 class="font-semibold"><a class="hover:text-berry" href="<?= e(url('product/' . $line['slug'])) ?>"><?= e($line['name']) ?></a></h2>
                        <p class="font-semibold"><?= e(money($line['line_total'])) ?></p>
                    </div>
                    <p class="text-soft"><?= e($line['color']) ?>, size <?= e($line['size']) ?></p>
                    <div class="mt-3 flex items-center gap-2">
                        <form method="post" action="<?= e(url('cart/update')) ?>" class="flex items-center gap-2" data-autosubmit><?= csrf_field() ?><input type="hidden" name="variant_id" value="<?= $lineId ?>">
                            <label class="sr-only" for="qty-<?= $lineId ?>">Quantity of <?= e($line['name']) ?></label>
                            <select class="input w-20" id="qty-<?= $lineId ?>" name="quantity"><?php for ($n = 1, $max = min(10, (int) $line['stock']); $n <= $max; $n++): ?><option <?= $n === $line['quantity'] ? 'selected' : '' ?>><?= $n ?></option><?php endfor; ?></select>
                            <button class="btn-sm" data-no-js>Update</button>
                        </form>
                        <form method="post" action="<?= e(url('cart/update')) ?>"><?= csrf_field() ?><input type="hidden" name="variant_id" value="<?= $lineId ?>"><input type="hidden" name="quantity" value="0">
                            <button class="min-h-11 px-2 text-soft underline underline-offset-4 hover:text-berry" aria-label="Remove <?= e($line['name']) ?>">Remove</button></form>
                    </div>
                </div>
            </li>
            <?php endforeach; ?>
        </ul>
        <aside class="self-start rounded-3xl bg-butter p-6">
            <p class="flex justify-between text-lg font-semibold"><span>Subtotal</span><span><?= e(money($cart['subtotal'])) ?></span></p>
            <p class="mt-1">Delivery is added once you choose your wilaya.</p>
            <a class="btn mt-5 w-full" href="<?= e(url('checkout')) ?>">Check out</a>
            <a class="link mt-4 block text-center" href="<?= e(url('shop')) ?>">Keep shopping</a>
        </aside>
    </div>
    <?php endif; ?>
</div>
