<?php /** @var array $cart @var array $wilayas @var float $freeFrom */ $free = $freeFrom > 0 && $cart['subtotal'] >= $freeFrom; ?>
<div class="wrap max-w-5xl pt-8 sm:pt-12">
    <h1 class="mb-6 font-display text-4xl font-medium">Where should we deliver?</h1>
    <?= App\Core\View::partial('partials/flash') ?>
    <form method="post" action="<?= e(url('checkout')) ?>" class="grid gap-10 lg:grid-cols-[1fr_22rem]" data-checkout data-subtotal="<?= e($cart['subtotal']) ?>" data-submit-once>
        <?= csrf_field() ?>
        <input type="hidden" name="subtotal" value="<?= e($cart['subtotal']) ?>">
        <div class="space-y-5">
            <?= field('customer_name', 'Full name', '', ['required' => true, 'maxlength' => 120, 'autocomplete' => 'name']) ?>
            <?= field('phone', 'Phone', '', ['type' => 'tel', 'required' => true, 'maxlength' => 30, 'autocomplete' => 'tel', 'placeholder' => '0550 12 34 56'], 'We call this number to confirm your order.') ?>
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="field"><label for="wilaya">Wilaya</label>
                    <select class="input" id="wilaya" name="wilaya" required<?= invalid('wilaya') ?>>
                        <option value="">Choose…</option>
                        <?php foreach ($wilayas as $wilaya): ?><option value="<?= (int) $wilaya['code'] ?>" data-fee="<?= $free ? 0 : e($wilaya['delivery_fee']) ?>" <?= (string) old('wilaya') === (string) $wilaya['code'] ? 'selected' : '' ?>><?= sprintf('%02d', $wilaya['code']) ?> <?= e($wilaya['name']) ?></option><?php endforeach; ?>
                    </select><?= field_error('wilaya') ?></div>
                <?= field('city', 'City or commune', '', ['required' => true, 'maxlength' => 80, 'autocomplete' => 'address-level2']) ?>
            </div>
            <?= field('address', 'Address', '', ['required' => true, 'maxlength' => 255, 'autocomplete' => 'street-address', 'placeholder' => 'Street, building, floor']) ?>
            <?= field('notes', 'Delivery notes', '', ['type' => 'textarea', 'maxlength' => 500, 'placeholder' => 'A landmark, or the best time to call']) ?>
            <div class="absolute -left-[9999px]" aria-hidden="true"><label>Leave empty <input name="website" tabindex="-1" autocomplete="off"></label></div>
        </div>
        <aside class="self-start rounded-3xl bg-butter p-6">
            <h2 class="text-lg font-bold">Your order</h2>
            <ul class="mt-3 space-y-2">
                <?php foreach ($cart['lines'] as $line): ?><li class="flex justify-between gap-4"><span><?= $line['quantity'] ?> × <?= e($line['name']) ?><span class="block text-sm"><?= e($line['color']) ?>, <?= e($line['size']) ?></span></span><span class="whitespace-nowrap"><?= e(money($line['line_total'])) ?></span></li><?php endforeach; ?>
            </ul>
            <dl class="mt-4 space-y-1.5 border-t border-ink/20 pt-4">
                <div class="flex justify-between"><dt>Subtotal</dt><dd><?= e(money($cart['subtotal'])) ?></dd></div>
                <div class="flex justify-between"><dt>Delivery</dt><dd data-delivery><?= $free ? 'Free' : 'Choose a wilaya' ?></dd></div>
                <div class="flex justify-between text-xl font-bold"><dt>Total</dt><dd data-total aria-live="polite"><?= e(money($cart['subtotal'])) ?></dd></div>
            </dl>
            <p class="mt-4">You pay in cash when the parcel arrives.</p>
            <button class="btn mt-5 w-full">Place order</button>
        </aside>
    </form>
</div>
