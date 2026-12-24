<?php /** @var string $next */ ?>
<div class="wrap max-w-md pt-8 sm:pt-12">
    <h1 class="font-display text-4xl leading-tight sm:text-5xl"><?= e(t('Create an account')) ?></h1>
    <p class="mt-4 mb-6 text-lg leading-relaxed"><?= e(t('Find all your orders here, and have your address filled in next time.')) ?></p>
    <?= App\Core\View::partial('partials/flash') ?>
    <form method="post" action="<?= e(url('account/register')) ?>" class="space-y-5" data-submit-once>
        <?= csrf_field() ?><input type="hidden" name="next" value="<?= e($next) ?>">
        <?= field('name', t('Full name'), '', ['required' => true, 'maxlength' => 120, 'autocomplete' => 'name']) ?>
        <?= field('phone', t('Phone'), '', ['type' => 'tel', 'dir' => 'ltr', 'required' => true, 'maxlength' => 30, 'autocomplete' => 'username', 'placeholder' => '0550 12 34 56'], t('You will sign in with this number.')) ?>
        <?= field('password', t('Password'), '', ['type' => 'password', 'dir' => 'ltr', 'required' => true, 'minlength' => 8, 'maxlength' => 72, 'autocomplete' => 'new-password'], t('At least 8 characters.')) ?>
        <?= field('password_confirmation', t('Password again'), '', ['type' => 'password', 'dir' => 'ltr', 'required' => true, 'maxlength' => 72, 'autocomplete' => 'new-password']) ?>
        <div class="absolute start-[-9999px]" aria-hidden="true"><label><?= e(t('Leave empty')) ?> <input name="website" tabindex="-1" autocomplete="off"></label></div>
        <button class="btn w-full"><?= e(t('Create my account')) ?></button>
    </form>
    <p class="mt-6"><?= e(t('Already have an account?')) ?> <a class="link" href="<?= e(url('account', array_filter(['next' => $next]))) ?>"><?= e(t('Sign in')) ?></a></p>
</div>
