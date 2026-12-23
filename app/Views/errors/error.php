<?php
/** Standalone on purpose: works even when the database is down. @var int $status @var string $detail */
[$heading, $text] = match ($status) {
    404, 405 => ['This page is not here', 'It may have moved, or the pyjama is no longer sold.'],
    419 => ['This page expired', $detail],
    413, 422 => ['That did not work', $detail],
    default => ['Something broke on our side', 'Your cart is safe. Try again in a minute.'],
};
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
    <title><?= e($heading) ?> | Stepsy Pyjama</title>
    <link rel="icon" href="<?= e(asset('brand/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="grid min-h-dvh place-items-center bg-butter p-6">
    <main class="max-w-lg">
        <a class="font-display text-2xl font-semibold text-berry" href="<?= e(url('/')) ?>">Stepsy</a>
        <h1 class="mt-6 font-display text-4xl leading-tight font-medium sm:text-5xl"><?= e($heading) ?></h1>
        <p class="mt-4 text-lg"><?= e($text) ?></p>
        <?php if ($status >= 500 && $detail): ?><pre class="mt-4 overflow-auto rounded-xl bg-white p-4 text-sm"><?= e($detail) ?></pre><?php endif; ?>
        <a class="btn mt-6" href="<?= e(url('shop')) ?>">Shop pyjamas</a>
    </main>
</body>
</html>
