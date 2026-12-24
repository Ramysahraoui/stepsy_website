<?php /** @var array $customer */ $must = (bool) $customer['must_change_password']; ?>
<div class="wrap max-w-md pt-8 sm:pt-12">
    <h1 class="mb-6 font-display text-4xl leading-tight sm:text-5xl"><?= e(t('My details')) ?></h1>
    <?= App\Core\View::partial('partials/flash') ?>
    <form method="post" action="<?= e(url('account/profile')) ?>" class="space-y-5" data-submit-once>
        <?= csrf_field() ?>
        <?= field('name', t('Full name'), $customer['name'], ['required' => true, 'maxlength' => 120, 'autocomplete' => 'name']) ?>
        <?= field('phone', t('Phone'), $customer['phone'], ['type' => 'tel', 'dir' => 'ltr', 'required' => true, 'maxlength' => 30, 'autocomplete' => 'username'], t('You will sign in with this number.')) ?>
        <?= field('current_password', t($must ? 'Temporary password' : 'Current password'), '', ['type' => 'password', 'dir' => 'ltr', 'required' => true, 'maxlength' => 72, 'autocomplete' => 'current-password']) ?>
        <?= field('password', t('New password'), '', ['type' => 'password', 'dir' => 'ltr', 'required' => $must, 'minlength' => 8, 'maxlength' => 72, 'autocomplete' => 'new-password'], t($must ? 'At least 8 characters.' : 'At least 8 characters. Leave empty to keep the current one.')) ?>
        <?= field('password_confirmation', t('New password again'), '', ['type' => 'password', 'dir' => 'ltr', 'required' => $must, 'maxlength' => 72, 'autocomplete' => 'new-password']) ?>
        <button class="btn w-full"><?= e(t('Save')) ?></button>
    </form>
</div>
