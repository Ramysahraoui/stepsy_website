<?php foreach (['success', 'error', 'info'] as $type): if ($message = App\Core\Session::flashed($type)): ?>
    <p class="notice notice-<?= $type ?> mb-6" role="<?= $type === 'error' ? 'alert' : 'status' ?>"><?= e($message) ?></p>
<?php endif; endforeach; ?>
<?php if (App\Core\Session::errors()): ?>
    <p class="notice notice-error mb-6" role="alert"><?= e(t('Check the fields marked below, then try again.')) ?></p>
<?php endif; ?>
