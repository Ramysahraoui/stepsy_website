<?php
/** Standalone on purpose: works even when the database is down. @var int $status @var string $detail */
[$heading, $text] = match ($status) {
    404, 405 => [t('This page is not here'), t('It may have moved, or the pyjama is no longer sold.')],
    403 => [t('This door is closed'), $detail],
    419 => [t('This page expired'), $detail],
    413, 422 => [t('That did not work'), $detail],
    default => [t('Something broke on our side'), t('Your cart is safe. Try again in a minute.')],
};
?>
<!doctype html>
<html lang="<?= App\Core\Lang::locale() ?>" dir="<?= App\Core\Lang::direction() ?>">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
    <title><?= e($heading) ?> | Stepsy Pyjama</title>
    <link rel="icon" href="<?= e(asset('brand/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="night grid min-h-dvh place-items-center p-6">
    <main class="max-w-lg">
        <a href="<?= e(url('/')) ?>"><img src="<?= e(asset('brand/logo.svg')) ?>" alt="Stepsy" width="134" height="101" class="h-24 w-auto"></a>
        <h1 class="mt-6 font-display text-4xl leading-tight  sm:text-5xl"><?= e($heading) ?></h1>
        <p class="mt-4 text-lg"><?= e($text) ?></p>
        <?php if ($status >= 500 && $detail): ?><pre class="mt-4 overflow-auto rounded-xl bg-panel p-4 text-sm"><?= e($detail) ?></pre><?php endif; ?>
        <?php if ($status === 403): ?><a class="btn mt-6" href="<?= e(url('/admin')) ?>"><?= e(t('Dashboard')) ?></a><?php else: ?><a class="btn mt-6" href="<?= e(url('shop')) ?>"><?= e(t('Shop pyjamas')) ?></a><?php endif; ?>
    </main>
</body>
</html>
