<?php /** Full-screen photo of a collection. @var array $collection @var string $tag h1 or h2 @var bool $link */ ?>
<section class="cover" <?= $link ? 'data-unveil' : 'data-hero' ?>>
    <div class="cover-photo" <?= $link ? 'data-veil' : '' ?>><img src="<?= e($collection['image'] ? image_url($collection['image']) : asset('collections/satin-midnight.webp')) ?>" alt="" <?= $link ? 'loading="lazy"' : 'fetchpriority="high"' ?>></div>
    <div class="cover-text">
        <<?= $tag ?> class="font-display"><?php if ($link): ?><a class="after:absolute after:inset-0" href="<?= e(url('collections/' . $collection['slug'])) ?>"><?= e($collection['name']) ?></a><?php else: ?><?= e($collection['name']) ?><?php endif; ?></<?= $tag ?>>
        <?php if ($collection['tagline'] !== ''): ?><p class="mt-4 max-w-[34rem] text-lg leading-snug sm:text-xl"><?= e($collection['tagline']) ?></p><?php endif; ?>
        <?php if ($link): ?><span class="btn-quiet cover-button mt-7" aria-hidden="true"><?= e(t('See the collection')) ?></span><?php endif; ?>
    </div>
</section>
