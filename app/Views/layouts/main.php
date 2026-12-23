<?php
/** @var string $content @var ?string $title */
use App\Models\Category;
use App\Models\Post;
use App\Models\Setting;
use App\Services\Cart;

$shop = App\Core\Env::get('APP_NAME', 'Stepsy Pyjama');
$pageTitle = $title ? "$title | $shop" : "$shop: pyjamas for women, men and kids";
$metaDescription = ($description ?? '') ?: 'Pyjamas, nightdresses, robes and lounge sets. Cash on delivery across Algeria.';
$announcement = Post::announcement();
$cartCount = Cart::count();
$nav = Category::active();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($metaDescription) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($metaDescription) ?>">
    <meta property="og:type" content="website">
    <?php if (!empty($ogImage)): ?><meta property="og:image" content="<?= e(full_url($ogImage)) ?>"><?php endif; ?>
    <meta name="theme-color" content="#ffe9a8">
    <meta name="csrf-token" content="<?= e(App\Core\CSRF::token()) ?>">
    <meta name="base-path" content="<?= e(base_path()) ?>">
    <link rel="icon" href="<?= e(asset('brand/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="preload" href="<?= e(url('assets/fonts/figtree-latin-wght-normal.woff2')) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <script src="<?= e(asset('js/app.js')) ?>" defer></script>
</head>
<body class="flex min-h-dvh flex-col">
<a href="#main" class="sr-only z-50 rounded-full bg-white px-4 py-2 focus:not-sr-only focus:absolute focus:top-2 focus:left-2">Skip to content</a>
<?php if ($announcement): ?>
    <p class="bg-ink px-4 py-2 text-center text-sm font-medium text-white"><?= e($announcement['title']) ?></p>
<?php endif; ?>
<header class="sticky top-0 z-30 border-b border-line bg-sheet">
    <div class="wrap flex h-16 items-center gap-1 lg:h-20">
        <button type="button" class="-ml-2 grid size-11 place-items-center lg:hidden" data-open="menu" aria-label="Open menu"><?= icon('menu') ?></button>
        <a href="<?= e(url('/')) ?>" class="font-display text-2xl font-semibold text-berry lg:text-3xl" aria-label="<?= e($shop) ?>, home">Stepsy</a>
        <nav class="ml-10 hidden items-center gap-7 font-medium lg:flex" aria-label="Main">
            <a class="hover:text-berry" href="<?= e(url('shop')) ?>">Shop all</a>
            <?php foreach ($nav as $item): ?>
                <a class="hover:text-berry" href="<?= e(url('shop', ['category' => $item['slug']])) ?>"><?= e($item['name']) ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="ml-auto flex items-center gap-1">
            <a class="grid size-11 place-items-center" href="<?= e(url('shop')) ?>#q" data-open="search" aria-label="Search"><?= icon('search') ?></a>
            <a class="relative -mr-2 grid size-11 place-items-center" href="<?= e(url('cart')) ?>" data-cart-link aria-label="Cart, <?= $cartCount ?> items">
                <?= icon('bag') ?>
                <span data-cart-count class="absolute top-0.5 right-0 grid h-5 min-w-5 place-items-center rounded-full bg-berry px-1 text-xs font-bold text-white" <?= $cartCount ? '' : 'hidden' ?>><?= $cartCount ?></span>
            </a>
        </div>
    </div>
</header>

<dialog id="menu" class="m-0 h-dvh max-h-none w-80 max-w-[85vw] bg-sheet p-5" aria-label="Menu">
    <div class="mb-4 flex items-center justify-between">
        <span class="font-display text-2xl font-semibold text-berry">Stepsy</span>
        <button type="button" class="grid size-11 place-items-center" data-close aria-label="Close menu"><?= icon('close') ?></button>
    </div>
    <nav class="flex flex-col text-lg font-medium" aria-label="Menu">
        <a class="border-b border-line py-3.5" href="<?= e(url('shop')) ?>">Shop all</a>
        <?php foreach ($nav as $item): ?>
            <a class="border-b border-line py-3.5" href="<?= e(url('shop', ['category' => $item['slug']])) ?>"><?= e($item['name']) ?></a>
        <?php endforeach; ?>
        <a class="border-b border-line py-3.5" href="<?= e(url('journal')) ?>">Journal</a>
        <a class="py-3.5" href="<?= e(url('contact')) ?>">Contact</a>
    </nav>
</dialog>

<dialog id="search" class="mx-auto mt-0 w-full max-w-2xl rounded-b-3xl bg-sheet p-4 sm:mt-6 sm:rounded-3xl sm:p-6" aria-label="Search">
    <form action="<?= e(url('shop')) ?>" method="get" class="flex gap-2" role="search">
        <input class="input" type="search" name="q" maxlength="80" placeholder="Robe, stripes, kids…" aria-label="Search pyjamas" autocomplete="off" data-live-search autofocus>
        <button type="button" class="grid size-12 shrink-0 place-items-center" data-close aria-label="Close search"><?= icon('close') ?></button>
    </form>
    <div data-search-results class="mt-3" aria-live="polite"></div>
</dialog>

<main id="main" class="flex-1"><?= $content ?></main>

<?php $phone = Setting::get('shop_phone'); $email = Setting::get('shop_email'); $address = Setting::get('shop_address'); ?>
<footer class="mt-20 bg-ink text-white">
    <div class="wrap grid gap-10 py-12 sm:grid-cols-3">
        <div>
            <p class="font-display text-3xl font-semibold text-butter">Stepsy</p>
            <p class="mt-2 max-w-xs text-white/80">Pyjamas for women, men and kids. Pay in cash when your parcel arrives.</p>
        </div>
        <nav class="flex flex-col items-start gap-1" aria-label="Footer">
            <a class="py-1.5 hover:underline" href="<?= e(url('shop')) ?>">Shop all</a>
            <a class="py-1.5 hover:underline" href="<?= e(url('journal')) ?>">Journal</a>
            <a class="py-1.5 hover:underline" href="<?= e(url('contact')) ?>">Contact</a>
        </nav>
        <div class="flex flex-col items-start gap-1">
            <?php if ($phone): ?><a class="py-1.5 hover:underline" href="tel:<?= e(preg_replace('/[^\d+]/', '', $phone)) ?>"><?= e($phone) ?></a><?php endif; ?>
            <?php if ($email): ?><a class="py-1.5 hover:underline" href="mailto:<?= e($email) ?>"><?= e($email) ?></a><?php endif; ?>
            <?php if ($address): ?><p class="py-1.5"><?= e($address) ?></p><?php endif; ?>
            <?php foreach (['instagram_url' => 'Instagram', 'facebook_url' => 'Facebook'] as $key => $label): if ($link = Setting::get($key)): ?>
                <a class="py-1.5 hover:underline" href="<?= e(safe_link($link)) ?>" rel="noopener" target="_blank"><?= $label ?></a>
            <?php endif; endforeach; ?>
        </div>
    </div>
</footer>
<div data-toast class="pointer-events-none fixed inset-x-4 bottom-4 z-50 mx-auto max-w-md" role="status" aria-live="polite"></div>
</body>
</html>
