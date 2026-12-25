<h1 class="mb-6"><?= e(t('Account')) ?></h1>
<?php if (App\Models\User::codeInstalled() && !$user['must_change_password']): $on = App\Models\User::hasCode($user); ?><section class="panel mb-6 flex max-w-xl flex-wrap items-center justify-between gap-4"><div class="min-w-0 flex-1 basis-60"><h2 class="panel-title"><?= e(t('Sign-in code')) ?></h2><p class="mt-1 text-soft"><?= e(t($on ? 'On. Your phone is asked for at each sign-in.' : 'Off. With it, a stolen password is not enough to get in.')) ?></p></div><a class="<?= $on ? 'btn-sm' : 'btn-main' ?>" href="<?= e(url('/admin/account/code')) ?>"><?= e(t($on ? 'Manage' : 'Turn on')) ?></a></section><?php endif; ?>
<form method="post" action="<?= e(url('/admin/account')) ?>" class="panel max-w-xl space-y-5"><?= csrf_field() ?>
    <?= field('name', t('Name'), $user['name'], ['required' => true, 'maxlength' => 100]) ?>
    <?= field('email', t('Email for signing in'), $user['email'], ['type' => 'email', 'required' => true, 'autocomplete' => 'username']) ?>
    <?= field('current_password', t('Current password'), '', ['type' => 'password', 'required' => true, 'autocomplete' => 'current-password']) ?>
    <?= field('password', t('New password'), '', ['type' => 'password', 'required' => (bool) $user['must_change_password'], 'minlength' => 10, 'maxlength' => 72, 'autocomplete' => 'new-password'], $user['must_change_password'] ? t('At least 10 characters.') : t('At least 10 characters. Leave empty to keep the current one.')) ?>
    <?= field('password_confirmation', t('New password again'), '', ['type' => 'password', 'required' => (bool) $user['must_change_password'], 'autocomplete' => 'new-password']) ?>
    <button class="btn-main"><?= e(t('Save account')) ?></button>
</form>
