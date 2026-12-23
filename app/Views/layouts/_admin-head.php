    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= e($title) ?> | Stepsy admin</title>
    <meta name="csrf-token" content="<?= e(App\Core\CSRF::token()) ?>">
    <meta name="base-path" content="<?= e(base_path()) ?>">
    <link rel="icon" href="<?= e(asset('brand/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <script src="<?= e(asset('js/admin.js')) ?>" defer></script>
