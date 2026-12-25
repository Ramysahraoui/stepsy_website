<?php
/** @var string $content @var string $title */
use App\Models\ContactMessage;
use App\Models\Notification;

$path = substr((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), strlen(base_path()));
$unread = Notification::unreadCount();
$pending = App\Models\Order::countsByStatus()['Pending'];
$unreadMessages = ContactMessage::unreadCount();
$links = [
    '/admin' => ['Dashboard', 0], '/admin/orders' => ['Orders', $pending], '/admin/customers' => ['Customers', 0], '/admin/products' => ['Products', 0], '/admin/sales' => ['Sales', 0], '/admin/promos' => ['Promo codes', 0], '/admin/waiting' => ['Waiting list', App\Models\StockRequest::readyCount()],
    '/admin/categories' => ['Categories', 0], '/admin/collections' => ['Collections', 0], '/admin/banners' => ['Banners', 0], '/admin/posts' => ['Posts', 0],
    '/admin/messages' => ['Messages', $unreadMessages], '/admin/settings' => ['Settings', 0],
];
$nav = static function () use ($links, $path): void { foreach ($links as $href => [$label, $count]):
    $on = $path === $href || ($href !== '/admin' && str_starts_with($path, $href)); ?>
    <a href="<?= e(url($href)) ?>" class="flex min-h-11 items-center justify-between rounded-lg px-3 font-medium <?= $on ? 'bg-white text-ink' : 'text-white/85 hover:bg-white/10' ?>" <?= $on ? 'aria-current="page"' : '' ?>><?= e(t($label)) ?><?php if ($count): ?><span class="rounded-full bg-lamp px-2 text-sm font-bold text-ink"><?= $count ?></span><?php endif; ?></a>
<?php endforeach; };
?>
<!doctype html>
<html lang="<?= App\Core\Lang::locale() ?>">
<head><?= App\Core\View::partial('layouts/_admin-head', compact('title')) ?></head>
<body class="min-h-dvh lg:grid lg:grid-cols-[14rem_1fr]" data-unread="<?= $unread ?>">
<a href="#main" class="sr-only z-50 rounded-full bg-white px-4 py-2 focus:not-sr-only focus:absolute focus:top-2 focus:left-2"><?= e(t('Skip to content')) ?></a>
<aside class="hidden bg-black p-4 lg:block">
    <div class="sticky top-4">
        <a href="<?= e(url('/admin')) ?>" class="mb-5 block px-3" aria-label="<?= e(t('Dashboard')) ?>"><img src="<?= e(asset('brand/logo.svg')) ?>" alt="" width="134" height="101" class="h-20 w-auto"></a>
        <nav class="flex flex-col gap-1" aria-label="<?= e(t('Admin')) ?>"><?php $nav(); ?></nav>
    </div>
</aside>
<div class="min-w-0">
    <header class="sticky top-0 z-30 flex h-16 items-center gap-2 border-b border-line bg-sheet px-4 sm:px-6">
        <button type="button" class="-ml-2 grid size-11 place-items-center lg:hidden" data-open="admin-menu" aria-label="<?= e(t('Open menu')) ?>"><?= icon('menu') ?></button>
        <a class="lg:hidden" href="<?= e(url('/admin')) ?>" aria-label="<?= e(t('Dashboard')) ?>"><img src="<?= e(asset('brand/logo.svg')) ?>" alt="" width="134" height="101" class="h-11 w-auto"></a>
        <a class="ml-auto hidden px-3 font-medium hover:text-link sm:block" href="<?= e(url('/')) ?>" target="_blank"><?= e(t('View shop')) ?></a>
        <div class="relative ml-auto sm:ml-0" data-bell>
            <button type="button" class="relative grid size-11 place-items-center rounded-full hover:bg-blush" aria-expanded="false" aria-controls="bell-panel" aria-label="<?= e(t('Notifications, :n unread', ['n' => $unread])) ?>">
                <?= icon('bell') ?><span data-bell-count class="absolute top-0.5 right-0 grid h-5 min-w-5 place-items-center rounded-full bg-berry px-1 text-xs font-bold text-white" <?= $unread ? '' : 'hidden' ?>><?= $unread ?></span>
            </button>
            <div id="bell-panel" hidden class="fixed inset-x-2 top-16 z-40 overflow-hidden rounded-2xl border border-line bg-white shadow-xl sm:absolute sm:inset-x-auto sm:top-12 sm:right-0 sm:w-96">
                <div class="flex items-center justify-between border-b border-line px-4 py-2"><h2 class="font-bold"><?= e(t('Notifications')) ?></h2><button type="button" class="link min-h-11 text-sm" data-read-all><?= e(t('Mark all as read')) ?></button></div>
                <ul class="max-h-96 divide-y divide-line overflow-y-auto" data-bell-list><li class="p-4 text-soft"><?= e(t('Loading…')) ?></li></ul>
                <a class="block border-t border-line p-3 text-center font-semibold hover:bg-blush" href="<?= e(url('/admin/notifications')) ?>"><?= e(t('See all')) ?></a>
            </div>
        </div>
        <a class="px-2 font-medium hover:text-link" href="<?= e(url('/admin/account')) ?>"><?= e(t('Account')) ?></a>
        <form method="post" action="<?= e(url('/admin/logout')) ?>"><?= csrf_field() ?><button class="min-h-11 font-medium hover:text-link"><?= e(t('Sign out')) ?></button></form>
    </header>
    <main id="main" class="mx-auto max-w-6xl p-4 sm:p-6 lg:p-8"><?= App\Core\View::partial('partials/flash') ?><?= $content ?></main>
</div>
<dialog id="admin-menu" class="m-0 h-dvh max-h-none w-72 bg-black p-4" aria-label="<?= e(t('Menu')) ?>">
    <button type="button" class="mb-3 ml-auto grid size-11 place-items-center text-white" data-close aria-label="<?= e(t('Close menu')) ?>"><?= icon('close') ?></button>
    <nav class="flex flex-col gap-1" aria-label="<?= e(t('Admin menu')) ?>"><?php $nav(); ?></nav>
</dialog>
<dialog id="confirm" class="m-auto w-full max-w-sm rounded-2xl bg-white p-6 text-ink" aria-labelledby="confirm-text">
    <p id="confirm-text" class="text-lg font-semibold"></p>
    <form method="dialog" class="mt-6 flex justify-end gap-2"><button class="btn-sm" value="no" autofocus><?= e(t('Keep it')) ?></button><button class="btn-sm btn-danger" value="yes"><?= e(t('Delete')) ?></button></form>
</dialog>
<div data-toast class="fixed right-4 bottom-4 z-50 max-w-sm" role="status" aria-live="polite"></div>
</body>
</html>
