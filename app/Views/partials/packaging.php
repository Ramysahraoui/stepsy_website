<?php /** Photos of the wrapping and of the discreet parcel. @var array $packaging @var bool $link to the gift page */ ?>
<section class="wrap max-w-[96rem] pt-24 sm:pt-40 lg:px-10" aria-labelledby="packaging">
    <div class="flex flex-wrap items-baseline justify-between gap-x-8 gap-y-3"><h2 id="packaging" class="title" data-light><?= e(t('How it reaches you')) ?></h2>
        <?php if ($link): ?><a class="link" href="<?= e(url('gifts')) ?>"><?= e(t('Find a gift')) ?></a><?php endif; ?></div>
    <div class="parcels mt-10 <?= count($packaging) === 1 ? 'is-single' : '' ?>"><?php foreach ($packaging as $item): ?>
        <figure data-unveil><div class="overflow-hidden" data-veil><img src="<?= e(image_url($item['image'])) ?>" alt="" loading="lazy" class="size-full bg-tile object-cover"></div>
            <figcaption class="mt-4"><h3 class="font-display text-2xl lg:text-3xl"><?= e($item['title']) ?></h3><p class="mt-1 max-w-prose text-soft"><?= e($item['text']) ?></p></figcaption></figure>
    <?php endforeach; ?></div>
</section>
