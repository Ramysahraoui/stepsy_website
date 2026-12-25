<?php /** Paper: no menu, black on white. @var string $content @var string $title */ ?>
<!doctype html>
<html lang="<?= App\Core\Lang::locale() ?>">
<head><?= App\Core\View::partial('layouts/_admin-head', compact('title')) ?></head>
<body class="paper"><?= $content ?></body>
</html>
