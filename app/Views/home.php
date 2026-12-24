<?php
/** @var ?array $hero @var array $promos @var array $categories @var array $featured @var array $newest @var array $articles */
use App\Core\View;
use App\Models\Setting;
?>
<section class="hero <?= empty($hero['image']) ? 'hero-sign' : '' ?>" data-hero>
    <?php if (!empty($hero['image'])): ?>
        <img src="<?= e(image_url($hero['image'])) ?>" alt="" class="absolute inset-0 size-full object-cover object-top" fetchpriority="high">
    <?php else: ?>
        <picture data-rain><source media="(max-aspect-ratio: 1/1)" srcset="<?= e(asset('brand/sign-rain-phone.webp')) ?>" width="1200" height="2133"><img src="<?= e(asset('brand/sign-rain.webp')) ?>" alt="<?= e(t('The pink and blue Stepsy sign in the rain')) ?>" width="2400" height="1175" class="hero-photo" fetchpriority="high"></picture>
    <?php endif; ?>
    <canvas class="hero-drops" aria-hidden="true"></canvas>
    <h1 class="hero-title font-display"><?php foreach (headline($hero['title'] ?? t('Pyjamas for women')) as $i => $line): ?><?= $i ? ' ' : '' ?><span class="hero-line"><span style="animation-delay:<?= 250 + $i * 380 ?>ms"><?= e($line) ?></span></span><?php endforeach; ?></h1>
    <div class="hero-foot">
        <p class="max-w-[22rem] leading-snug sm:text-lg"><?= e($hero['subtitle'] ?? '') ?></p>
        <a class="btn shrink-0" href="<?= e(safe_link($hero['button_link'] ?? '/shop')) ?>"><?= e(($hero['button_label'] ?? '') ?: t('Shop pyjamas')) ?></a>
    </div>
</section>

<?php /* Slides over the photo, which stays still behind it. */ ?>
<div class="relative z-10 bg-sheet" data-after-hero>
<?php if ($categories): ?>
<section class="wrap max-w-7xl pt-20 sm:pt-28" aria-labelledby="collections">
    <h2 id="collections" class="title"><?= e(t('Shop by category')) ?></h2>
    <ul class="no-bar -mx-4 mt-6 flex snap-x scroll-px-4 gap-4 overflow-x-auto px-4 pb-2 sm:mx-0 sm:scroll-px-0 sm:px-0 md:grid md:auto-cols-fr md:grid-flow-col">
        <?php foreach ($categories as $category): ?>
            <li class="group relative w-40 shrink-0 snap-start md:w-auto">
                <img src="<?= e(image_url($category['image'], true)) ?>" alt="" width="600" height="750" loading="lazy" class="aspect-4/5 w-full  bg-tile object-cover">
                <h3 class="mt-3 text-lg font-semibold"><a class="group-hover:text-link after:absolute after:inset-0" href="<?= e(url('shop', ['category' => $category['slug']])) ?>"><?= e($category['name']) ?></a></h3>
                <p class="text-sm text-soft"><?= e($category['description']) ?></p>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php endif; ?>

<?php if ($featured): ?>
<section class="wrap max-w-7xl pt-20 sm:pt-28" aria-labelledby="featured">
    <h2 id="featured" class="title"><?= e(t('House favourites')) ?></h2>
    <div class="mt-6 grid grid-cols-2 gap-x-4 gap-y-8 lg:grid-cols-4 lg:gap-x-5">
        <?php foreach ($featured as $product) { echo View::partial('shop/_card', compact('product')); } ?>
    </div>
</section>
<?php endif; ?>

<section class="mt-20 border-y border-line bg-blush sm:mt-28" aria-labelledby="how">
    <div class="wrap grid max-w-7xl gap-10 py-14 lg:grid-cols-[1fr_2.4fr] lg:py-20">
        <h2 id="how" class="title"><?= e(t('How to order')) ?></h2>
        <ol class="grid gap-8 sm:grid-cols-3">
            <?php foreach ([[t('Choose'), t('Pick your pyjama, colour and size, then leave your name, phone and address.')], [t('Confirm'), t('We call you to confirm the order before we send it.')], [t('Pay on delivery'), t('Give cash to the courier when the parcel arrives. There is no online payment.')]] as $i => [$name, $text]): ?>
                <li><span class="font-display text-5xl text-link" aria-hidden="true"><?= $i + 1 ?></span><h3 class="mt-3 text-lg font-semibold"><?= e($name) ?></h3><p class="mt-1 leading-relaxed text-soft"><?= e($text) ?></p></li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<?php foreach ($promos as $promo): ?>
<section class="mt-20 bg-berry text-white sm:mt-28">
    <div class="<?= $promo['image'] ? 'grid lg:grid-cols-2' : '' ?>">
        <?php if ($promo['image']): ?><img src="<?= e(image_url($promo['image'])) ?>" alt="" loading="lazy" class="aspect-4/3 size-full object-cover"><?php endif; ?>
        <div class="wrap flex max-w-7xl flex-col items-start justify-between gap-8 py-14 sm:py-20 <?= $promo['image'] ? 'justify-center' : 'lg:flex-row lg:items-end' ?>">
            <div class="max-w-2xl"><h2 class="font-display text-4xl leading-[1.05] sm:text-6xl"><?= e($promo['title']) ?></h2>
            <?php if ($promo['subtitle']): ?><p class="mt-4 text-lg"><?= e($promo['subtitle']) ?></p><?php endif; ?></div>
            <?php if ($promo['button_label']): ?><a class="inline-flex min-h-13 shrink-0 items-center rounded-sm bg-black px-8 font-semibold text-white hover:bg-white hover:text-black" href="<?= e(safe_link($promo['button_link'])) ?>"><?= e($promo['button_label']) ?></a><?php endif; ?>
        </div>
    </div>
</section>
<?php endforeach; ?>

<section class="wrap max-w-7xl pt-20 sm:pt-28" aria-labelledby="new">
    <div class="flex items-baseline justify-between gap-4">
        <h2 id="new" class="title"><?= e(t('New arrivals')) ?></h2>
        <a class="link whitespace-nowrap" href="<?= e(url('shop')) ?>"><?= e(t('Shop all')) ?></a>
    </div>
    <?php if ($newest): ?>
    <div class="mt-6 grid grid-cols-2 gap-x-4 gap-y-8 lg:grid-cols-4 lg:gap-x-5">
        <?php foreach ($newest as $product) { echo View::partial('shop/_card', compact('product')); } ?>
    </div>
    <?php else: ?><p class="mt-6 text-soft"><?= e(t('No pyjamas for sale yet.')) ?></p><?php endif; ?>
</section>

<?php if ($story = Setting::translated('story_text')): ?>
<section class="mt-20 border-y border-line sm:mt-28" id="story">
    <div class="wrap grid max-w-7xl gap-6 py-14 md:grid-cols-[2fr_3fr] md:gap-16 md:py-20">
        <h2 class="font-display text-4xl leading-tight  sm:text-5xl"><?= e(Setting::translated('story_title')) ?></h2>
        <div class="max-w-prose space-y-4 text-lg leading-relaxed">
            <?php foreach (preg_split('/\R{2,}/', $story) as $paragraph): ?><p><?= nl2br(e($paragraph)) ?></p><?php endforeach; ?>
            <p><a class="link" href="<?= e(url('contact')) ?>"><?= e(t('Contact us')) ?></a></p>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($articles): ?>
<section class="wrap max-w-7xl pt-20 sm:pt-28" aria-labelledby="journal">
    <h2 id="journal" class="title"><?= e(t('From the journal')) ?></h2>
    <div class="mt-6 grid gap-8 md:grid-cols-2"><?php foreach ($articles as $post) { echo View::partial('journal/_card', compact('post')); } ?></div>
</section>
<?php endif; ?>
</div>
