<main class="gate-room">
    <?= App\Core\View::partial('partials/sign') ?>
    <div class="gate-form">
        <h1><?= e(t('Your code')) ?></h1>
        <p class="mt-2 mb-7 text-soft"><?= e(t('Open the app on your phone and type the six digits it shows for Stepsy.')) ?></p>
        <?= App\Core\View::partial('partials/flash') ?>
        <form method="post" action="<?= e(url('/admin/login/code')) ?>" class="space-y-5"><?= csrf_field() ?>
            <?= field('code', t('Code'), '', ['required' => true, 'maxlength' => 20, 'autocomplete' => 'one-time-code', 'autocapitalize' => 'none', 'spellcheck' => 'false', 'autofocus' => true], t('No phone with you? Type one of your recovery codes.')) ?>
            <button class="btn w-full"><?= e(t('Sign in')) ?></button>
        </form>
        <p class="mt-6"><a class="link" href="<?= e(url('/admin/login')) ?>"><?= e(t('Start again')) ?></a></p>
    </div>
</main>
