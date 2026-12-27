<?php
/** @var string $content @var string $title */
use App\Core\Auth;
use App\Models\ContactMessage;
use App\Models\Notification;

$path = substr((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), strlen(base_path()));
$user = Auth::user();
$unread = Notification::unreadCount();
$orders = Auth::can('orders');
// Each door is only drawn for those who can open it. The router checks again.
$groups = [
    'The shop' => [
        '/admin' => ['Dashboard', 'any', 0],
        '/admin/orders' => ['Orders', 'orders', $orders ? App\Models\Order::countsByStatus()['Pending'] : 0],
        '/admin/customers' => ['Customers', 'orders', 0],
        '/admin/waiting' => ['Waiting list', 'orders', $orders ? App\Models\StockRequest::readyCount() : 0],
        '/admin/messages' => ['Messages', 'orders', $orders ? ContactMessage::unreadCount() : 0],
    ],
    'The wardrobe' => ['/admin/products' => ['Products', 'products', 0], '/admin/categories' => ['Categories', 'products', 0]],
    'The window' => ['/admin/showcase' => ['Homepage and gifts', 'content', 0], '/admin/collections' => ['Collections', 'content', 0], '/admin/banners' => ['Banners', 'content', 0], '/admin/posts' => ['Posts', 'content', 0]],
    'The house' => ['/admin/sales' => ['Sales', 'sales', 0], '/admin/promos' => ['Promo codes', 'sales', 0], '/admin/staff' => ['Staff', 'owner', 0], '/admin/log' => ['Activity log', 'owner', 0], '/admin/settings' => ['Settings', 'owner', 0]],
];
$nav = static function () use ($groups, $path): void { foreach ($groups as $group => $links):
    $links = array_filter($links, static fn ($link) => Auth::can($link[1]));
    if (!$links) { continue; } ?>
    <div class="office-group"><p><?= e(t($group)) ?></p>
    <?php foreach ($links as $href => [$label, $area, $count]): $on = $path === $href || ($href !== '/admin' && str_starts_with($path, $href)); ?>
        <a href="<?= e(url($href)) ?>" <?= $on ? 'aria-current="page"' : '' ?>><?= e(t($label)) ?><?php if ($count): ?><span class="office-count"><?= (int) $count ?></span><?php endif; ?></a>
    <?php endforeach; ?></div>
<?php endforeach; };
?>
<!doctype html>
<html lang="<?= App\Core\Lang::locale() ?>">
<head><?= App\Core\View::partial('layouts/_admin-head', compact('title')) ?></head>
<body class="night office min-h-dvh lg:grid lg:grid-cols-[15rem_1fr]" data-unread="<?= $unread ?>">
<a href="#main" class="sr-only z-50 bg-ink px-4 py-2 text-black focus:not-sr-only focus:absolute focus:top-2 focus:left-2"><?= e(t('Skip to content')) ?></a>
<aside class="hidden border-r border-line lg:block">
    <div class="no-bar sticky top-0 max-h-dvh overflow-y-auto px-6 py-5">
        <a href="<?= e(url('/admin')) ?>" class="mb-6 block" aria-label="<?= e(t('Dashboard')) ?>"><img src="<?= e(asset('brand/logo.svg')) ?>" alt="" width="134" height="101" class="h-20 w-auto"></a>
        <nav class="office-nav" aria-label="<?= e(t('Admin')) ?>"><?php $nav(); ?></nav>
    </div>
</aside>
<div class="min-w-0">
    <header class="sticky top-0 z-30 flex h-16 items-center gap-2 border-b border-line bg-black px-4 sm:px-8">
        <button type="button" class="-ml-2 grid size-11 place-items-center lg:hidden" data-open="admin-menu" aria-label="<?= e(t('Open menu')) ?>"><?= icon('menu') ?></button>
        <a class="lg:hidden" href="<?= e(url('/admin')) ?>" aria-label="<?= e(t('Dashboard')) ?>"><img src="<?= e(asset('brand/logo.svg')) ?>" alt="" width="134" height="101" class="h-11 w-auto"></a>
        <a class="ml-auto hidden px-3 hover:text-link sm:block" href="<?= e(url('/')) ?>" target="_blank"><?= e(t('View shop')) ?></a>
        <div class="relative ml-auto sm:ml-0" data-bell>
            <button type="button" class="relative grid size-11 place-items-center hover:text-link" aria-expanded="false" aria-controls="bell-panel" aria-label="<?= e(t('Notifications, :n unread', ['n' => $unread])) ?>">
                <?= icon('bell') ?><span data-bell-count class="absolute top-0.5 right-0 grid h-5 min-w-5 place-items-center rounded-full bg-berry px-1 text-xs font-bold text-white" <?= $unread ? '' : 'hidden' ?>><?= $unread ?></span>
            </button>
            <div id="bell-panel" hidden class="fixed inset-x-2 top-16 z-40 overflow-hidden border border-line bg-panel shadow-xl sm:absolute sm:inset-x-auto sm:top-14 sm:right-0 sm:w-96">
                <div class="flex items-center justify-between border-b border-line px-4 py-2"><h2 class="font-display text-xl"><?= e(t('Notifications')) ?></h2><button type="button" class="link min-h-11 text-sm" data-read-all><?= e(t('Mark all as read')) ?></button></div>
                <ul class="max-h-96 divide-y divide-line overflow-y-auto" data-bell-list><li class="p-4 text-soft"><?= e(t('Loading…')) ?></li></ul>
                <a class="block border-t border-line p-3 text-center hover:bg-blush" href="<?= e(url('/admin/notifications')) ?>"><?= e(t('See all')) ?></a>
            </div>
        </div>
        <a class="max-w-32 truncate px-2 hover:text-link" href="<?= e(url('/admin/account')) ?>" title="<?= e(t('Account')) ?>"><?= e($user['name']) ?></a>
        <form method="post" action="<?= e(url('/admin/logout')) ?>"><?= csrf_field() ?><button class="min-h-11 text-soft hover:text-link"><?= e(t('Sign out')) ?></button></form>
    </header>
    <main id="main" class="mx-auto max-w-6xl p-4 pt-8 sm:p-8 lg:p-10"><?= App\Core\View::partial('partials/flash') ?><?= $content ?></main>
</div>
<dialog id="admin-menu" class="office-menu m-0 h-dvh max-h-none w-80 max-w-[88vw] overflow-y-auto border-r border-line bg-black px-6 py-4 text-ink" aria-label="<?= e(t('Menu')) ?>">
    <button type="button" class="ml-auto grid size-11 place-items-center" data-close aria-label="<?= e(t('Close menu')) ?>"><?= icon('close') ?></button>
    <nav class="office-nav" aria-label="<?= e(t('Admin menu')) ?>"><?php $nav(); ?></nav>
</dialog>
<dialog id="confirm" class="m-auto w-full max-w-md border border-line bg-panel p-8 text-ink" aria-labelledby="confirm-text">
    <p id="confirm-text" class="font-display text-2xl leading-snug"></p>
    <form method="dialog" class="mt-8 flex justify-end gap-2"><button class="btn-sm" value="no" autofocus><?= e(t('Keep it')) ?></button><button class="btn-sm btn-danger" value="yes" data-default="<?= e(t('Delete')) ?>"><?= e(t('Delete')) ?></button></form>
</dialog>
<div data-toast class="fixed right-4 bottom-4 z-50 max-w-sm" role="status" aria-live="polite"></div>
</body>
</html>
