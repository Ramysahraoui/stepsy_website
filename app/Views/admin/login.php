<main class="w-full max-w-md rounded-3xl bg-white p-8 sm:p-10">
    <p class="font-display text-3xl font-semibold text-berry">Stepsy</p>
    <h1 class="mt-1 mb-6 text-xl font-bold">Sign in to the dashboard</h1>
    <?php if ($info = App\Core\Session::flashed('info')): ?><p class="notice notice-info mb-5" role="status"><?= e($info) ?></p><?php endif; ?>
    <form method="post" action="<?= e(url('/admin/login')) ?>" class="space-y-5"><?= csrf_field() ?>
        <?= field('email', 'Email', '', ['type' => 'email', 'required' => true, 'autocomplete' => 'username', 'autofocus' => true]) ?>
        <?= field('password', 'Password', '', ['type' => 'password', 'required' => true, 'autocomplete' => 'current-password']) ?>
        <button class="btn w-full">Sign in</button>
    </form>
</main>
