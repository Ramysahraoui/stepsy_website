<h1 class="mb-6 text-2xl font-bold">Account</h1>
<form method="post" action="<?= e(url('/admin/account')) ?>" class="panel max-w-xl space-y-5"><?= csrf_field() ?>
    <?= field('name', 'Name', $user['name'], ['required' => true, 'maxlength' => 100]) ?>
    <?= field('email', 'Email for signing in', $user['email'], ['type' => 'email', 'required' => true, 'autocomplete' => 'username']) ?>
    <?= field('current_password', 'Current password', '', ['type' => 'password', 'required' => true, 'autocomplete' => 'current-password']) ?>
    <?= field('password', 'New password', '', ['type' => 'password', 'required' => (bool) $user['must_change_password'], 'minlength' => 10, 'maxlength' => 72, 'autocomplete' => 'new-password'], $user['must_change_password'] ? 'At least 10 characters.' : 'At least 10 characters. Leave empty to keep the current one.') ?>
    <?= field('password_confirmation', 'New password again', '', ['type' => 'password', 'required' => (bool) $user['must_change_password'], 'autocomplete' => 'new-password']) ?>
    <button class="btn-main">Save account</button>
</form>
