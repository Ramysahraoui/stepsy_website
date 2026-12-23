<?php
/** @var ?array $hero @var array $promos @var array $categories @var array $featured @var array $newest @var array $articles */
use App\Core\View;
use App\Models\Setting;

$line = [ // garment, offset under the line, width
    ['meadow-nightdress', '10%', 'w-36 lg:w-52', ''],
    ['starry-kids', '14%', 'w-28 lg:w-40', ''],
    ['candy-stripe', '15%', 'w-36 lg:w-52', ''],
    ['gingham-short', '13%', 'w-32 lg:w-48', 'hidden sm:block'],
    ['moonlight', '9%', 'w-36 lg:w-52', 'hidden md:block'],
];
?>
<section class="relative overflow-hidden bg-butter">
<?php if ($hero && $hero['image']): ?>
    <div class="wrap grid items-center gap-8 py-10 md:grid-cols-2 md:py-16">
        <img src="<?= e(image_url($hero['image'])) ?>" alt="" class="aspect-4/3 w-full rounded-t-[4rem] rounded-b-xl object-cover md:order-2 md:aspect-4/5 md:max-h-[34rem]" fetchpriority="high">
        <div><?= View::partial('partials/hero-text', ['hero' => $hero]) ?></div>
    </div>
<?php else: ?>
    <div class="wrap relative z-10 pt-10 sm:pt-14 lg:pt-16"><?= View::partial('partials/hero-text', ['hero' => $hero]) ?></div>
    <div class="relative mt-10 h-64 sm:h-72 lg:mt-12 lg:h-88" aria-hidden="true">
        <svg class="absolute inset-x-0 top-0 h-16 w-full" viewBox="0 0 100 16" preserveAspectRatio="none" fill="none"><path d="M0 1 Q50 15 100 1" stroke="#3b1f3a" stroke-width="2.5" vector-effect="non-scaling-stroke"/></svg>
        <div class="absolute inset-0 mx-auto flex max-w-6xl justify-around px-2">
            <?php foreach ($line as $i => [$name, $drop, $width, $class]): ?>
                <div class="<?= $class ?>" style="padding-top:<?= [18, 26, 30, 26, 18][$i] ?>px">
                    <div class="peg relative <?= $width ?>" style="animation-delay:<?= $i * 90 ?>ms"><img src="<?= e(asset("brand/line-$name.svg")) ?>" alt="" class="w-full"></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
</section>

<?php if ($categories): ?>
<section class="wrap pt-14 sm:pt-20" aria-labelledby="collections">
    <h2 id="collections" class="title">Who is it for?</h2>
    <ul class="no-bar -mx-4 mt-6 flex snap-x scroll-px-4 gap-4 overflow-x-auto px-4 pb-2 sm:mx-0 sm:scroll-px-0 sm:px-0 md:grid md:auto-cols-fr md:grid-flow-col">
        <?php foreach ($categories as $category): ?>
            <li class="group relative w-40 shrink-0 snap-start md:w-auto">
                <img src="<?= e(image_url($category['image'], true)) ?>" alt="" width="600" height="750" loading="lazy" class="aspect-4/5 w-full rounded-t-full rounded-b-lg bg-blush object-cover">
                <h3 class="mt-3 text-lg font-semibold"><a class="group-hover:text-berry after:absolute after:inset-0" href="<?= e(url('shop', ['category' => $category['slug']])) ?>"><?= e($category['name']) ?></a></h3>
                <p class="text-sm text-soft"><?= e($category['description']) ?></p>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php endif; ?>

<?php if ($featured): ?>
<section class="wrap pt-16 sm:pt-24" aria-labelledby="featured">
    <h2 id="featured" class="title">House favourites</h2>
    <div class="mt-6 grid grid-cols-2 gap-x-4 gap-y-8 lg:grid-cols-4 lg:gap-x-6">
        <?php foreach ($featured as $product) { echo View::partial('shop/_card', compact('product')); } ?>
    </div>
</section>
<?php endif; ?>

<?php foreach ($promos as $promo): ?>
<section class="wrap pt-16 sm:pt-24">
    <div class="piped grid items-center overflow-hidden rounded-[2.5rem] <?= $promo['image'] ? 'bg-rose md:grid-cols-2' : 'gingham' ?>">
        <?php if ($promo['image']): ?><img src="<?= e(image_url($promo['image'])) ?>" alt="" loading="lazy" class="aspect-4/3 size-full object-cover"><?php endif; ?>
        <div class="p-10 sm:p-16">
            <div class="<?= $promo['image'] ? '' : 'mx-auto max-w-xl rounded-3xl bg-sheet px-6 py-10 text-center' ?>">
                <h2 class="title"><?= e($promo['title']) ?></h2>
                <?php if ($promo['subtitle']): ?><p class="mt-3 text-lg"><?= e($promo['subtitle']) ?></p><?php endif; ?>
                <?php if ($promo['button_label']): ?><a class="btn relative z-10 mt-6" href="<?= e(safe_link($promo['button_link'])) ?>"><?= e($promo['button_label']) ?></a><?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endforeach; ?>

<section class="wrap pt-16 sm:pt-24" aria-labelledby="new">
    <div class="flex items-baseline justify-between gap-4">
        <h2 id="new" class="title">New arrivals</h2>
        <a class="link whitespace-nowrap" href="<?= e(url('shop')) ?>">Shop all</a>
    </div>
    <?php if ($newest): ?>
    <div class="mt-6 grid grid-cols-2 gap-x-4 gap-y-8 lg:grid-cols-4 lg:gap-x-6">
        <?php foreach ($newest as $product) { echo View::partial('shop/_card', compact('product')); } ?>
    </div>
    <?php else: ?><p class="mt-6 text-soft">The first pyjamas are on their way. Come back soon.</p><?php endif; ?>
</section>

<?php if ($story = Setting::get('story_text')): ?>
<section class="mt-16 bg-sky sm:mt-24" id="story">
    <div class="wrap grid gap-6 py-14 md:grid-cols-[2fr_3fr] md:gap-16 md:py-20">
        <h2 class="font-display text-4xl leading-tight font-medium sm:text-5xl"><?= e(Setting::get('story_title')) ?></h2>
        <div class="max-w-prose space-y-4 text-lg leading-relaxed">
            <?php foreach (preg_split('/\R{2,}/', $story) as $paragraph): ?><p><?= nl2br(e($paragraph)) ?></p><?php endforeach; ?>
            <p><a class="link" href="<?= e(url('contact')) ?>">Ask us anything</a></p>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($articles): ?>
<section class="wrap pt-16" aria-labelledby="journal">
    <h2 id="journal" class="title">From the journal</h2>
    <div class="mt-6 grid gap-8 md:grid-cols-2"><?php foreach ($articles as $post) { echo View::partial('journal/_card', compact('post')); } ?></div>
</section>
<?php endif; ?>
