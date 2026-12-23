<!doctype html>
<html lang="<?= App\Core\Lang::locale() ?>"><head><?= App\Core\View::partial('layouts/_admin-head', compact('title')) ?></head>
<body class="grid min-h-dvh place-items-center night p-4"><?= $content ?></body></html>
