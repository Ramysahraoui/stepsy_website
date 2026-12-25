<?php /** @var array $product */ $soldOut = (int) $product['stock'] === 0; $link = url('product/' . $product['slug']); ?>
<article class="card group relative" data-unveil>
    <div class="relative overflow-hidden bg-blush" data-veil>
        <?php /* Computers melt to the second photo on hover, phones swipe to it. The name below is the link people hear. */ ?>
        <a class="card-photos no-bar" href="<?= e($link) ?>" tabindex="-1" aria-hidden="true" draggable="false">
            <img src="<?= e(image_url($product['image'], true)) ?>" alt="" width="600" height="750" loading="lazy" decoding="async" draggable="false">
            <?php if (!empty($product['second_image'])): ?><img src="<?= e(image_url($product['second_image'], true)) ?>" alt="" width="600" height="750" loading="lazy" decoding="async" draggable="false"><?php endif; ?>
        </a>
        <?php if (!empty($product['second_image'])): ?><span class="card-dots" aria-hidden="true"><i></i><i></i></span><?php endif; ?>
        <?php if ($soldOut): ?>
            <span class="absolute bottom-3 start-3 bg-black px-3 py-1 text-sm font-semibold text-white"><?= e(t('Sold out')) ?></span>
        <?php elseif ($product['compare_at_price']): ?>
            <span class="absolute bottom-3 start-3 bg-berry px-3 py-1 text-sm font-semibold text-white" dir="ltr">−<?= (int) round(100 - 100 * $product['price'] / $product['compare_at_price']) ?>%</span>
        <?php endif; ?>
    </div>
    <h3 class="mt-4 text-lg leading-snug font-medium">
        <a class="group-hover:text-link after:absolute after:inset-0" href="<?= e($link) ?>"><?= e($product['name']) ?></a>
    </h3>
    <p class="mt-0.5">
        <?= e(money($product['price'])) ?>
        <?php if ($product['compare_at_price']): ?> <s class="text-sm text-soft"><span class="sr-only"><?= e(t('Before:')) ?> </span><?= e(money($product['compare_at_price'])) ?></s><?php endif; ?>
    </p>
    <?php if ($product['colors']): ?>
        <ul class="mt-2 flex gap-1.5" aria-label="<?= e(t('Colours')) ?>">
            <?php foreach (array_slice($product['colors'], 0, 6) as $color): ?>
                <li class="size-4 rounded-full border border-soft/60" style="background:<?= e($color['hex']) ?>"><span class="sr-only"><?= e(color_name($color['color'])) ?></span></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</article>
