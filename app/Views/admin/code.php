<?php
/** @var array $user @var string $secret @var string $link @var int $left @var list<string> $fresh */
use App\Models\User;
$confirm = static fn (string $id): string => '<div class="field"><label for="' . $id . '-password">' . e(t('Current password')) . '</label><input class="input" id="' . $id . '-password" type="password" name="current_password" required autocomplete="current-password"></div>'
    . '<div class="field"><label for="' . $id . '-code">' . e(t('Code from your phone')) . '</label><input class="input" id="' . $id . '-code" name="code" required maxlength="20" autocomplete="one-time-code"></div>';
?>
<p class="mb-2"><a class="link" href="<?= e(url('/admin/account')) ?>"><?= e(t('Account')) ?></a></p>
<h1><?= e(t('Sign-in code')) ?></h1>
<p class="mt-2 mb-8 max-w-2xl text-soft"><?= e(t('After your password, the shop asks for six digits that only your phone knows. A stolen password is no longer enough to get in.')) ?></p>
<?php if ($fresh): ?><section class="panel mb-8 max-w-2xl border-ink" role="status"><h2 class="panel-title"><?= e(t('Your recovery codes')) ?></h2>
    <p class="mt-1 text-soft"><?= e(t('Write them down on paper now: they are shown only once. Each one replaces your phone one time.')) ?></p>
    <ul class="mt-5 grid gap-x-8 gap-y-2 text-lg font-semibold tracking-wide sm:grid-cols-2" data-recovery><?php foreach ($fresh as $code): ?><li><?= e($code) ?></li><?php endforeach; ?></ul></section><?php endif; ?>
<?php if (!User::hasCode($user)): ?>
<form method="post" action="<?= e(url('/admin/account/code')) ?>" class="panel max-w-2xl space-y-6"><?= csrf_field() ?>
    <div><h2 class="panel-title"><?= e(t('1. Install an app')) ?></h2><p class="mt-1 text-soft"><?= e(t('Google Authenticator or Microsoft Authenticator, both free. Set your phone to automatic time.')) ?></p></div>
    <div class="border-t border-line pt-6"><h2 class="panel-title"><?= e(t('2. Scan this square with the app')) ?></h2>
        <div class="mt-4 size-56 bg-white" data-qr="<?= e($link) ?>" role="img" aria-label="<?= e(t('QR code for the app')) ?>" hidden></div>
        <p class="mt-4"><a class="link" href="<?= e($link) ?>"><?= e(t('On this phone? Open the app directly')) ?></a></p>
        <p class="mt-3 text-soft"><?= e(t('Or type this key in the app:')) ?> <span class="mt-1 block font-semibold tracking-wide break-words text-ink" data-key><?= e(trim(chunk_split($secret, 4, ' '))) ?></span></p></div>
    <div class="space-y-5 border-t border-line pt-6"><h2 class="panel-title"><?= e(t('3. Confirm')) ?></h2>
        <?= field('code', t('The six digits shown now'), '', ['required' => true, 'inputmode' => 'numeric', 'maxlength' => 7, 'autocomplete' => 'one-time-code']) ?>
        <?= field('current_password', t('Current password'), '', ['type' => 'password', 'required' => true, 'autocomplete' => 'current-password']) ?>
        <button class="btn-main"><?= e(t('Turn on the code')) ?></button></div>
</form>
<script src="<?= e(asset('js/vendor/qrcode.js')) ?>" defer></script>
<script src="<?= e(asset('js/qr.js')) ?>" defer></script>
<?php else: ?>
<p class="notice notice-success max-w-2xl"><?= e(t('The code is on. Recovery codes left: :n.', ['n' => $left])) ?></p>
<?php if (App\Core\Session::errors()): ?><div class="mt-4 max-w-2xl"><?= field_error('current_password') ?><?= field_error('code') ?></div><?php endif; ?>
<div class="mt-6 grid max-w-2xl gap-6 sm:grid-cols-2">
    <form method="post" action="<?= e(url('/admin/account/code/renew')) ?>" class="panel space-y-4"><?= csrf_field() ?><h2 class="panel-title"><?= e(t('New recovery codes')) ?></h2><p class="text-soft"><?= e(t('If you lost the paper or used most of them.')) ?></p><?= $confirm('renew') ?><button class="btn-sm"><?= e(t('Make new codes')) ?></button></form>
    <form method="post" action="<?= e(url('/admin/account/code/off')) ?>" class="panel space-y-4"><?= csrf_field() ?><h2 class="panel-title"><?= e(t('Change phone, or stop')) ?></h2><p class="text-soft"><?= e(t('Turn the code off, then on again with the new phone. A recovery code works here too.')) ?></p><?= $confirm('off') ?><button class="btn-sm btn-danger"><?= e(t('Turn off the code')) ?></button></form>
</div>
<?php endif; ?>
