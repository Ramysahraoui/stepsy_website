<main class="gate-room">
    <?= App\Core\View::partial('partials/sign') ?>
    <div class="gate-form">
        <h1><?= e(t('Behind the window')) ?></h1>
        <p class="mt-2 mb-7 text-soft"><?= e(t('Reserved for the people who work here.')) ?></p>
        <?= App\Core\View::partial('partials/flash') ?>
        <form method="post" action="<?= e(url('/admin/login')) ?>" class="space-y-5"><?= csrf_field() ?>
            <?= field('email', t('Email'), '', ['type' => 'email', 'required' => true, 'autocomplete' => 'username', 'autofocus' => true]) ?>
            <?= field('password', t('Password'), '', ['type' => 'password', 'required' => true, 'autocomplete' => 'current-password']) ?>
            <button class="btn w-full"><?= e(t('Sign in')) ?></button>
        </form>
    </div>
</main>
