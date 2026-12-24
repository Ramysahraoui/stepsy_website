<?php /** @var ?array $last */ ?>
<div class="wrap grid max-w-5xl gap-10 pt-8 sm:pt-12 lg:grid-cols-[2fr_3fr]">
    <div>
        <h1 class="font-display text-4xl leading-tight sm:text-5xl"><?= e(t('My orders')) ?></h1>
        <p class="mt-4 max-w-sm text-lg leading-relaxed"><?= e(t('Enter your order number and the phone number you ordered with to see where it is.')) ?></p>
        <?php if ($last): ?><p class="mt-4"><a class="link" href="<?= e(url('order/' . $last['public_token'])) ?>"><?= e(t('See your latest order, :number', ['number' => $last['order_number']])) ?></a></p><?php endif; ?>
    </div>
    <form method="post" action="<?= e(url('account')) ?>" class="space-y-5" data-submit-once>
        <?= csrf_field() ?>
        <?= field('order_number', t('Order number'), '', ['dir' => 'ltr', 'required' => true, 'maxlength' => 20, 'placeholder' => 'SP-00042', 'autocomplete' => 'off']) ?>
        <?= field('phone', t('Phone'), '', ['type' => 'tel', 'dir' => 'ltr', 'required' => true, 'maxlength' => 30, 'autocomplete' => 'tel', 'placeholder' => '0550 12 34 56']) ?>
        <button class="btn w-full sm:w-auto"><?= e(t('Find my order')) ?></button>
    </form>
</div>
