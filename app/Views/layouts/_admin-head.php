    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= e($title) ?> | Stepsy admin</title>
    <meta name="csrf-token" content="<?= e(App\Core\CSRF::token()) ?>">
    <meta name="base-path" content="<?= e(base_path()) ?>">
    <meta name="texts" content="<?= e(json_encode(array_combine($texts = ['Notifications, :n unread', 'Mark as read', 'New orders, low stock and messages will show up here.', 'Preparing the photos…', 'Only 12 photos at a time. Save, then add the others.', 'Every colour'], array_map('t', $texts)), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) ?>">
    <link rel="icon" href="<?= e(asset('brand/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <script src="<?= e(asset('js/admin.js')) ?>" defer></script>
