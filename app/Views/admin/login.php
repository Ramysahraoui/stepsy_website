<main class="w-full max-w-md rounded-sm border border-line bg-panel p-8 sm:p-10">
    <img src="<?= e(asset('brand/logo.svg')) ?>" alt="Stepsy" width="134" height="101" class="mb-4 h-24 w-auto">
    <h1 class="mt-1 mb-6 text-xl font-bold"><?= e(t('Sign in to the dashboard')) ?></h1>
    <?php if ($info = App\Core\Session::flashed('info')): ?><p class="notice notice-info mb-5" role="status"><?= e($info) ?></p><?php endif; ?>
    <form method="post" action="<?= e(url('/admin/login')) ?>" class="space-y-5"><?= csrf_field() ?>
        <?= field('email', t('Email'), '', ['type' => 'email', 'required' => true, 'autocomplete' => 'username', 'autofocus' => true]) ?>
        <?= field('password', t('Password'), '', ['type' => 'password', 'required' => true, 'autocomplete' => 'current-password']) ?>
        <button class="btn w-full"><?= e(t('Sign in')) ?></button>
    </form>
</main>
