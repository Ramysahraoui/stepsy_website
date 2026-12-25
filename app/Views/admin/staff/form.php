<?php
/** @var ?array $row */
use App\Core\Session;
use App\Core\View;
use App\Models\User;
$chosen = Session::hasOld() ? (array) old('areas', []) : ($row ? User::areas($row) : ['orders']);
$ask = static fn (string $id): string => '<div class="field"><label for="' . $id . '">' . e(t('Your own password')) . '</label><input class="input" id="' . $id . '" type="password" name="current_password" required autocomplete="current-password"></div>';
?>
<p class="mb-2"><a class="link" href="<?= e(url('/admin/staff')) ?>"><?= e(t('Staff')) ?></a></p>
<h1 class="mb-8"><?= e($title) ?></h1>
<form method="post" action="<?= e(url('/admin/staff' . ($row ? '/' . $row['id'] : ''))) ?>" class="panel max-w-2xl space-y-6" data-submit-once><?= csrf_field() ?>
    <div class="grid gap-5 sm:grid-cols-2"><?= field('name', t('Name'), $row['name'] ?? '', ['required' => true, 'maxlength' => 100, 'autocomplete' => 'off']) ?>
    <?= field('email', t('Email for signing in'), $row['email'] ?? '', ['type' => 'email', 'required' => true, 'maxlength' => 190, 'autocomplete' => 'off']) ?></div>
    <fieldset><legend class="label mb-2"><?= e(t('What they can open')) ?></legend>
        <?php foreach (User::AREAS as $area => [$label, $hint]): ?><label class="check items-start border-t border-line py-3"><input type="checkbox" name="areas[]" value="<?= $area ?>" <?= in_array($area, $chosen, true) ? 'checked' : '' ?>><span><?= e(t($label)) ?><span class="block text-sm text-soft"><?= e(t($hint)) ?></span></span></label><?php endforeach; ?><?= field_error('areas') ?></fieldset>
    <?php if ($row): ?><?= View::partial('admin/_toggle', ['row' => $row, 'name' => 'is_active', 'label' => t('Can sign in. Untick to pause this account; it stops at once.')]) ?><?php endif; ?>
    <?= field('current_password', t('Your own password'), '', ['type' => 'password', 'required' => true, 'autocomplete' => 'current-password'], t('To be sure it is you.')) ?>
    <div class="flex gap-3"><button class="btn-main"><?= e(t($row ? 'Save' : 'Create the account')) ?></button><a class="btn-sm min-h-11" href="<?= e(url('/admin/staff')) ?>"><?= e(t('Back')) ?></a></div>
</form>
<?php if ($row): ?>
<div class="mt-6 grid max-w-2xl gap-6 sm:grid-cols-2">
    <form method="post" action="<?= e(url("/admin/staff/{$row['id']}/password")) ?>" class="panel space-y-4"><?= csrf_field() ?><h2 class="panel-title"><?= e(t('Forgotten password')) ?></h2><p class="text-soft"><?= e(t('Creates a temporary one and signs this person out everywhere.')) ?></p><?= $ask('password-reset') ?><button class="btn-sm"><?= e(t('Temporary password')) ?></button></form>
    <?php if (User::hasCode($row)): ?><form method="post" action="<?= e(url("/admin/staff/{$row['id']}/code")) ?>" class="panel space-y-4"><?= csrf_field() ?><h2 class="panel-title"><?= e(t('Lost phone')) ?></h2><p class="text-soft"><?= e(t('Turns off the sign-in code of this person, who can then set it up on a new phone. Make sure it is really them asking.')) ?></p><?= $ask('password-code') ?><button class="btn-sm"><?= e(t('Turn off the code')) ?></button></form><?php endif; ?>
    <form method="post" action="<?= e(url("/admin/staff/{$row['id']}/delete")) ?>" class="panel space-y-4" data-confirm="<?= e(t('Remove :name? Their past actions stay in the log.', ['name' => $row['name']])) ?>"><?= csrf_field() ?><h2 class="panel-title"><?= e(t('Remove from the team')) ?></h2><p class="text-soft"><?= e(t('They can no longer sign in. The orders they handled stay as they are.')) ?></p><?= $ask('password-delete') ?><button class="btn-sm btn-danger"><?= e(t('Delete')) ?></button></form>
</div>
<?php endif; ?>
