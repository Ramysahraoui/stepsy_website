<?php /** @var string $next */ $query = array_filter(['next' => $next]); ?>
<div class="wrap max-w-md pt-8 sm:pt-12">
    <h1 class="mb-6 font-display text-4xl leading-tight sm:text-5xl"><?= e(t('My account')) ?></h1>
    <?= App\Core\View::partial('partials/flash') ?>
    <form method="post" action="<?= e(url('account/login')) ?>" class="space-y-5" data-submit-once>
        <?= csrf_field() ?><input type="hidden" name="next" value="<?= e($next) ?>">
        <?= field('phone', t('Phone'), '', ['type' => 'tel', 'dir' => 'ltr', 'required' => true, 'maxlength' => 30, 'autocomplete' => 'username', 'placeholder' => '0550 12 34 56']) ?>
        <?= field('password', t('Password'), '', ['type' => 'password', 'dir' => 'ltr', 'required' => true, 'maxlength' => 72, 'autocomplete' => 'current-password']) ?>
        <button class="btn w-full"><?= e(t('Sign in')) ?></button>
    </form>
    <a class="btn-quiet mt-3 w-full" href="<?= e(url('account/register', $query)) ?>"><?= e(t('Create an account')) ?></a>
    <p class="mt-8"><a class="link" href="<?= e(url('account/order')) ?>"><?= e(t('Track an order placed without an account')) ?></a></p>
    <p class="mt-3 text-soft"><?= e(t('Forgot your password?')) ?> <a class="link" href="<?= e(url('contact')) ?>"><?= e(t('Contact us')) ?></a></p>
</div>
