<?php
/** @var ?array $hero @var array $promos @var array $categories @var ?array $collection @var array $featured @var array $newest @var array $articles */
use App\Core\View;
use App\Models\Setting;
?>
<section class="hero <?= empty($hero['image']) ? 'hero-sign' : '' ?>" data-hero>
    <?php if (!empty($hero['image'])): ?>
        <img src="<?= e(image_url($hero['image'])) ?>" alt="" class="absolute inset-0 size-full object-cover object-top" fetchpriority="high">
    <?php else: ?>
        <?php /* The letters strike on one by one: each <i> shows one letter of the same picture. */ ?>
        <div class="sign" style="--lit:url('<?= e(asset('brand/sign-lit.webp')) ?>')">
            <img src="<?= e(asset('brand/sign-glow.webp')) ?>" alt="" width="900" height="533" class="sign-glow" fetchpriority="high">
            <img src="<?= e(asset('brand/sign-lit.webp')) ?>" alt="<?= e(t('The pink and blue Stepsy sign, lit up in the dark')) ?>" width="2400" height="618" class="sign-letters" fetchpriority="high" data-sign>
            <?php foreach ([[-5, 26.5, 150], [26.5, 38.9, 700], [38.9, 51.4, 420], [51.4, 64.8, 950], [64.8, 76.6, 1150], [76.6, 105, 800]] as [$from, $to, $delay]): ?><i style="--from:<?= $from ?>%;--to:<?= $to ?>%;animation-delay:<?= $delay ?>ms"></i><?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if (empty($hero['image'])): ?><canvas class="hero-drops" aria-hidden="true"></canvas><?php endif; ?>
    <h1 class="hero-title font-display"><?php foreach (headline($hero['title'] ?? t('Pyjamas for women')) as $i => $line): ?><?= $i ? ' ' : '' ?><span class="hero-line"><span style="animation-delay:<?= 1300 + $i * 260 ?>ms"><?= e($line) ?></span></span><?php endforeach; ?></h1>
    <div class="hero-foot">
        <p class="max-w-[22rem] leading-snug sm:text-lg"><?= e($hero['subtitle'] ?? '') ?></p>
        <a class="btn shrink-0" href="<?= e(safe_link($hero['button_link'] ?? '/shop')) ?>"><?= e(($hero['button_label'] ?? '') ?: t('Shop pyjamas')) ?></a>
    </div>
</section>

<?php /* Slides over the photo, which stays still behind it. */ ?>
<div class="relative z-10 bg-sheet" data-after-hero>
<?php if ($collection): ?><?= View::partial('collections/_cover', ['collection' => $collection, 'tag' => 'h2', 'link' => true]) ?><?php endif; ?>

<?php if ($categories): ?>
<section class="wrap max-w-[96rem] lg:px-10 pt-24 sm:pt-40" aria-labelledby="collections">
    <h2 id="collections" class="title" data-light><?= e(t('Shop by category')) ?></h2>
    <ul class="no-bar -mx-4 mt-10 flex snap-x scroll-px-4 gap-4 overflow-x-auto px-4 pb-2 sm:mx-0 sm:scroll-px-0 sm:px-0 md:grid md:auto-cols-fr md:grid-flow-col">
        <?php foreach ($categories as $category): ?>
            <li class="group relative w-60 shrink-0 snap-start md:w-auto" data-unveil>
                <div class="overflow-hidden" data-veil><img src="<?= e(image_url($category['image'], true)) ?>" alt="" width="600" height="750" loading="lazy" class="aspect-4/5 w-full bg-tile object-cover transition-transform duration-[1.4s] ease-out group-hover:scale-[1.04]"></div>
                <h3 class="mt-4 font-display text-2xl leading-tight lg:text-3xl"><a class="group-hover:text-link after:absolute after:inset-0" href="<?= e(url('shop', ['category' => $category['slug']])) ?>"><?= e($category['name']) ?></a></h3>
                <p class="text-sm text-soft"><?= e($category['description']) ?></p>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php endif; ?>

<?php if ($featured): ?>
<section class="wrap max-w-[96rem] lg:px-10 pt-24 sm:pt-40" aria-labelledby="featured">
    <h2 id="featured" class="title" data-light><?= e(t('House favourites')) ?></h2>
    <div class="mt-10 grid grid-cols-2 gap-x-4 gap-y-8 lg:grid-cols-4 lg:gap-x-5">
        <?php foreach ($featured as $product) { echo View::partial('shop/_card', compact('product')); } ?>
    </div>
</section>
<?php endif; ?>

<?php foreach ($promos as $promo): ?>
<section class="mt-24 border-y border-line sm:mt-40">
    <div class="<?= $promo['image'] ? 'grid lg:grid-cols-2' : '' ?>">
        <?php if ($promo['image']): ?><img src="<?= e(image_url($promo['image'])) ?>" alt="" loading="lazy" class="aspect-4/3 size-full object-cover"><?php endif; ?>
        <div class="wrap flex max-w-[96rem] lg:px-10 flex-col items-start justify-between gap-8 py-16 sm:py-28 <?= $promo['image'] ? 'justify-center' : 'lg:flex-row lg:items-end' ?>">
            <div class="max-w-2xl"><h2 class="font-display text-5xl leading-[1.02] sm:text-7xl lg:text-8xl" data-light><?= e($promo['title']) ?></h2>
            <?php if ($promo['subtitle']): ?><p class="mt-4 text-lg"><?= e($promo['subtitle']) ?></p><?php endif; ?></div>
            <?php if ($promo['button_label']): ?><a class="btn shrink-0" href="<?= e(safe_link($promo['button_link'])) ?>"><?= e($promo['button_label']) ?></a><?php endif; ?>
        </div>
    </div>
</section>
<?php endforeach; ?>

<section class="wrap max-w-[96rem] lg:px-10 pt-24 sm:pt-40" aria-labelledby="new">
    <div class="flex items-baseline justify-between gap-4">
        <h2 id="new" class="title" data-light><?= e(t('New arrivals')) ?></h2>
        <a class="link whitespace-nowrap" href="<?= e(url('shop')) ?>"><?= e(t('Shop all')) ?></a>
    </div>
    <?php if ($newest): ?>
    <div class="mt-10 grid grid-cols-2 gap-x-4 gap-y-8 lg:grid-cols-4 lg:gap-x-5">
        <?php foreach ($newest as $product) { echo View::partial('shop/_card', compact('product')); } ?>
    </div>
    <?php else: ?><p class="mt-6 text-soft"><?= e(t('No pyjamas for sale yet.')) ?></p><?php endif; ?>
</section>

<?php if ($story = Setting::translated('story_text')): ?>
<section class="mt-24 border-y border-line sm:mt-40" id="story">
    <div class="wrap grid max-w-[96rem] lg:px-10 gap-6 py-14 md:grid-cols-[2fr_3fr] md:gap-16 md:py-20">
        <h2 class="font-display text-5xl leading-[1.05] sm:text-7xl" data-light><?= e(Setting::translated('story_title')) ?></h2>
        <div class="max-w-prose space-y-4 text-lg leading-relaxed">
            <?php foreach (preg_split('/\R{2,}/', $story) as $paragraph): ?><p><?= nl2br(e($paragraph)) ?></p><?php endforeach; ?>
            <p><a class="link" href="<?= e(url('contact')) ?>"><?= e(t('Contact us')) ?></a></p>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($articles): ?>
<section class="wrap max-w-[96rem] lg:px-10 pt-24 sm:pt-40" aria-labelledby="journal">
    <h2 id="journal" class="title" data-light><?= e(t('From the journal')) ?></h2>
    <div class="mt-10 grid gap-8 md:grid-cols-2"><?php foreach ($articles as $post) { echo View::partial('journal/_card', compact('post')); } ?></div>
</section>
<?php endif; ?>
</div>
