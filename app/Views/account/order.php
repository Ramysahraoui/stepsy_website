<div class="wrap max-w-md pt-8 sm:pt-12">
    <h1 class="font-display text-4xl leading-tight sm:text-5xl"><?= e(t('Track an order')) ?></h1>
    <p class="mt-4 mb-6 text-lg leading-relaxed"><?= e(t('Enter your order number and the phone number you ordered with to see where it is.')) ?></p>
    <form method="post" action="<?= e(url('account/order')) ?>" class="space-y-5" data-submit-once>
        <?= csrf_field() ?>
        <?= field('order_number', t('Order number'), '', ['dir' => 'ltr', 'required' => true, 'maxlength' => 20, 'placeholder' => 'SP-00042', 'autocomplete' => 'off']) ?>
        <?= field('phone', t('Phone'), '', ['type' => 'tel', 'dir' => 'ltr', 'required' => true, 'maxlength' => 30, 'autocomplete' => 'tel', 'placeholder' => '0550 12 34 56']) ?>
        <button class="btn w-full"><?= e(t('Find my order')) ?></button>
    </form>
</div>
