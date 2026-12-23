<?php
/** @var string $content @var ?string $title */
use App\Core\Lang;
use App\Models\Category;
use App\Models\Post;
use App\Models\Setting;
use App\Services\Cart;

$shop = App\Core\Env::get('APP_NAME', 'Stepsy Pyjama');
$pageTitle = $title ? "$title | $shop" : t(':shop: pyjamas for women, men and kids', ['shop' => $shop]);
$metaDescription = ($description ?? '') ?: t('Pyjamas, nightdresses, robes and lounge sets. Cash on delivery across Algeria.');
$announcement = Post::announcement();
$cartCount = Cart::count();
$nav = Category::active();
$scriptTexts = [];
foreach (['Nothing for “:q”. Try a colour, a print or “kids”.', 'See all :n results', 'Search is not answering. Press Enter to try the full page.', 'Choose a size.', 'Only :n left.', 'In stock.', 'Choose a size first.', 'View cart', 'Not added: check your connection and try again.', 'Free', 'Cart, :n items', 'DA'] as $text) {
    $scriptTexts[$text] = t($text);
}
?>
<!doctype html>
<html lang="<?= Lang::locale() ?>" dir="<?= Lang::direction() ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($metaDescription) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($metaDescription) ?>">
    <meta property="og:type" content="website">
    <?php foreach (Lang::LOCALES as $locale => $name): ?><link rel="alternate" hreflang="<?= $locale ?>" href="<?= e(full_url(Lang::pathIn($locale))) ?>">
    <?php endforeach; ?>
    <?php if (!empty($ogImage)): ?><meta property="og:image" content="<?= e(full_url($ogImage)) ?>"><?php endif; ?>
    <meta name="theme-color" content="#000000">
    <meta name="csrf-token" content="<?= e(App\Core\CSRF::token()) ?>">
    <meta name="base-path" content="<?= e(rtrim(url('/'), '/')) ?>">
    <meta name="texts" content="<?= e(json_encode($scriptTexts, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) ?>">
    <link rel="icon" href="<?= e(asset('brand/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="preload" href="<?= e(url('assets/fonts/figtree-latin-wght-normal.woff2')) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <script src="<?= e(asset('js/app.js')) ?>" defer></script>
</head>
<body class="night flex min-h-dvh flex-col">
<a href="#main" class="sr-only z-50 rounded-full bg-panel px-4 py-2 focus:not-sr-only focus:absolute focus:top-2 focus:start-2"><?= e(t('Skip to content')) ?></a>
<?php if ($announcement): ?>
    <p class="bg-berry px-4 py-2 text-center text-sm font-semibold text-white"><?= e($announcement['title']) ?></p>
<?php endif; ?>
<header class="sticky top-0 z-30 border-b border-line bg-black">
    <div class="wrap grid h-20 max-w-7xl grid-cols-[1fr_auto_1fr] items-center gap-4 lg:h-24">
        <div class="flex items-center gap-1">
            <button type="button" class="-ms-2.5 grid size-11 place-items-center lg:hidden" data-open="menu" aria-label="<?= e(t('Open menu')) ?>"><?= icon('menu') ?></button>
            <?php $other = Lang::locale() === 'ar' ? 'fr' : 'ar'; ?><a class="px-2 py-2.5 font-medium lg:hidden" href="<?= e(base_path() . Lang::pathIn($other)) ?>" hreflang="<?= $other ?>" lang="<?= $other ?>"><?= $other === 'ar' ? 'عربي' : 'FR' ?></a>
            <nav class="hidden items-center gap-3.5 lg:flex xl:gap-7" aria-label="<?= e(t('Main')) ?>">
                <?php foreach ([['slug' => '', 'name' => t('Shop all')], ...array_slice($nav, 0, 5)] as $item):
                    $on = isset($filters) && $filters['category'] === $item['slug']; ?>
                    <a class="border-b-2 py-2 font-medium whitespace-nowrap <?= $on ? 'border-berry' : 'border-transparent hover:border-berry' ?>" <?= $on ? 'aria-current="page"' : '' ?> href="<?= e(url('shop', array_filter(['category' => $item['slug']]))) ?>"><?= e($item['name']) ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
        <a href="<?= e(url('/')) ?>" aria-label="<?= e(t(':shop, home', ['shop' => $shop])) ?>"><img src="<?= e(asset('brand/logo.svg')) ?>" alt="" width="134" height="101" class="h-14 w-auto lg:h-[4.5rem]"></a>
        <div class="flex items-center justify-end gap-1">
            <nav class="me-3 hidden items-center gap-3 border-e border-line pe-5 text-sm lg:flex" aria-label="<?= e(t('Language')) ?>">
                <?php foreach (['fr' => 'FR', 'ar' => 'عربي', 'en' => 'EN'] as $locale => $short): ?><a class="py-2 font-medium <?= $locale === Lang::locale() ? 'text-link' : 'text-soft hover:text-ink' ?>" href="<?= e(base_path() . Lang::pathIn($locale)) ?>" hreflang="<?= $locale ?>" lang="<?= $locale ?>" aria-label="<?= e(Lang::LOCALES[$locale]) ?>" <?= $locale === Lang::locale() ? 'aria-current="true"' : '' ?>><?= $short ?></a><?php endforeach; ?>
            </nav>
            <a class="me-3 hidden border-b-2 border-transparent py-2 font-medium hover:border-berry lg:block" href="<?= e(url('contact')) ?>"><?= e(t('Contact')) ?></a>
            <a class="grid size-11 place-items-center hover:text-link" href="<?= e(url('shop')) ?>#q" data-open="search" aria-label="<?= e(t('Search')) ?>"><?= icon('search') ?></a>
            <a class="relative -me-2.5 grid size-11 place-items-center hover:text-link" href="<?= e(url('cart')) ?>" data-cart-link aria-label="<?= e(t('Cart, :n items', ['n' => $cartCount])) ?>">
                <?= icon('bag') ?>
                <span data-cart-count class="absolute top-0.5 end-0 grid h-5 min-w-5 place-items-center rounded-full bg-berry px-1 text-xs font-bold text-white" <?= $cartCount ? '' : 'hidden' ?>><?= $cartCount ?></span>
            </a>
        </div>
    </div>
</header>

<?php
$socials = array_filter([
    'instagram' => ['Instagram', Setting::get('instagram_url')],
    'facebook' => ['Facebook', Setting::get('facebook_url')],
    'tiktok' => ['TikTok', Setting::get('tiktok_url')],
], static fn ($social) => $social[1] !== '');
?>
<dialog id="menu" class="m-0 h-dvh max-h-none w-80 max-w-[85vw] bg-sheet p-5 text-ink" aria-label="<?= e(t('Menu')) ?>">
    <div class="mb-5 flex items-center justify-between">
        <img src="<?= e(asset('brand/logo.svg')) ?>" alt="Stepsy" width="134" height="101" class="h-14 w-auto">
        <button type="button" class="-me-2 grid size-11 place-items-center" data-close aria-label="<?= e(t('Close menu')) ?>"><?= icon('close') ?></button>
    </div>
    <nav class="flex flex-col font-display text-2xl" aria-label="<?= e(t('Menu')) ?>">
        <a class="border-b border-line py-3.5" href="<?= e(url('shop')) ?>"><?= e(t('Shop all')) ?></a>
        <?php foreach ($nav as $item): ?>
            <a class="border-b border-line py-3.5" href="<?= e(url('shop', ['category' => $item['slug']])) ?>"><?= e($item['name']) ?></a>
        <?php endforeach; ?>
        <a class="border-b border-line py-3.5" href="<?= e(url('journal')) ?>"><?= e(t('Journal')) ?></a>
        <a class="py-3.5" href="<?= e(url('contact')) ?>"><?= e(t('Contact')) ?></a>
    </nav>
    <?php $languages = static function (string $class): void { ?><nav class="<?= $class ?>" aria-label="<?= e(t('Language')) ?>"><?php foreach (Lang::LOCALES as $locale => $name): ?><a class="py-2 <?= $locale === Lang::locale() ? 'text-link' : 'text-soft hover:text-ink' ?>" href="<?= e(base_path() . Lang::pathIn($locale)) ?>" hreflang="<?= $locale ?>" lang="<?= $locale ?>" <?= $locale === Lang::locale() ? 'aria-current="true"' : '' ?>><?= $name ?></a><?php endforeach; ?></nav><?php }; $languages('mt-6 flex gap-5 font-medium'); ?>
    <?php if ($socials): ?><div class="mt-6 flex gap-3"><?php foreach ($socials as $name => [$label, $link]): ?>
        <a class="grid size-12 place-items-center rounded-full border border-line hover:border-link hover:text-link" href="<?= e(safe_link($link)) ?>" target="_blank" rel="noopener" aria-label="<?= $label ?>"><?= icon($name) ?></a>
    <?php endforeach; ?></div><?php endif; ?>
</dialog>

<dialog id="search" class="mx-auto mt-0 w-full max-w-2xl bg-panel p-4 text-ink sm:mt-6 sm:rounded-sm sm:p-6" aria-label="<?= e(t('Search')) ?>">
    <form action="<?= e(url('shop')) ?>" method="get" class="flex gap-2" role="search">
        <input class="input" type="search" name="q" maxlength="80" placeholder="<?= e(t('Robe, stripes, kids…')) ?>" aria-label="<?= e(t('Search pyjamas')) ?>" autocomplete="off" data-live-search autofocus>
        <button type="button" class="grid size-12 shrink-0 place-items-center" data-close aria-label="<?= e(t('Close search')) ?>"><?= icon('close') ?></button>
    </form>
    <div data-search-results class="mt-3" aria-live="polite"></div>
</dialog>

<main id="main" class="flex-1"><?= $content ?></main>

<?php $phone = Setting::get('shop_phone'); $email = Setting::get('shop_email'); $address = Setting::get('shop_address'); ?>
<footer class="mt-20 border-t border-line bg-black sm:mt-28">
    <div class="wrap grid max-w-7xl gap-x-8 gap-y-12 py-14 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1.4fr] lg:py-20">
        <div class="sm:col-span-2 lg:col-span-1">
            <img src="<?= e(asset('brand/logo.svg')) ?>" alt="Stepsy" width="134" height="101" loading="lazy" class="h-32 w-auto lg:h-40">
            <p class="mt-5 max-w-xs leading-relaxed text-soft"><?= e(t('Pyjamas for women, men and kids. Order online and pay in cash when your parcel arrives.')) ?></p>
        </div>
        <nav aria-labelledby="footer-shop"><h2 id="footer-shop" class="mb-3 font-display text-xl"><?= e(t('Shop')) ?></h2>
            <ul><?php foreach ([['slug' => '', 'name' => t('Shop all')], ...$nav] as $item): ?><li><a class="inline-block py-1.5 text-soft hover:text-ink" href="<?= e(url('shop', array_filter(['category' => $item['slug']]))) ?>"><?= e($item['name']) ?></a></li><?php endforeach; ?></ul>
        </nav>
        <nav aria-labelledby="footer-help"><h2 id="footer-help" class="mb-3 font-display text-xl"><?= e(t('Help')) ?></h2>
            <ul><?php foreach (['contact' => t('Contact'), 'journal' => t('Journal'), 'cart' => t('Your cart')] as $path => $label): ?><li><a class="inline-block py-1.5 text-soft hover:text-ink" href="<?= e(url($path)) ?>"><?= e($label) ?></a></li><?php endforeach; ?></ul>
        </nav>
        <div class="sm:col-span-2 lg:col-span-1">
            <?php if ($socials): ?>
                <h2 class="mb-4 font-display text-xl"><?= e(t('Follow us')) ?></h2>
                <ul class="flex flex-wrap gap-3"><?php foreach ($socials as $name => [$label, $link]): ?>
                    <li><a class="grid size-13 place-items-center rounded-full border border-soft/50 transition-colors hover:border-berry hover:bg-berry hover:text-white" href="<?= e(safe_link($link)) ?>" target="_blank" rel="noopener" aria-label="<?= e(t('Stepsy on :network', ['network' => $label])) ?>"><?= icon($name) ?></a></li>
                <?php endforeach; ?></ul>
            <?php endif; ?>
            <address class="mt-6 flex flex-col items-start text-soft not-italic">
                <?php if ($phone): ?><a class="py-1.5 hover:text-ink" dir="ltr" href="tel:<?= e(preg_replace('/[^\d+]/', '', $phone)) ?>"><?= e($phone) ?></a><?php endif; ?>
                <?php if ($email): ?><a class="py-1.5 hover:text-ink" href="mailto:<?= e($email) ?>"><?= e($email) ?></a><?php endif; ?>
                <?php if ($address): ?><p class="py-1.5"><?= e($address) ?></p><?php endif; ?>
            </address>
        </div>
    </div>
    <div class="border-t border-line"><div class="wrap flex max-w-7xl flex-wrap items-center justify-between gap-x-8 gap-y-2 py-4 text-sm text-soft"><p dir="ltr">© <?= date('Y') ?> <?= e($shop) ?></p><?php $languages('flex gap-5'); ?></div></div>
</footer>
<div data-toast class="pointer-events-none fixed inset-x-4 bottom-4 z-50 mx-auto max-w-md" role="status" aria-live="polite"></div>
</body>
</html>
