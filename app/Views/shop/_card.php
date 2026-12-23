<?php /** @var array $product */ $soldOut = (int) $product['stock'] === 0; ?>
<article class="group relative">
    <div class="relative overflow-hidden rounded-t-[2.5rem] rounded-b-lg bg-blush">
        <img src="<?= e(image_url($product['image'], true)) ?>" alt="" width="600" height="750" loading="lazy" decoding="async" class="aspect-4/5 w-full object-cover">
        <?php if ($soldOut): ?>
            <span class="absolute bottom-3 left-3 rounded-full bg-ink px-3 py-1 text-sm font-semibold text-white">Sold out</span>
        <?php elseif ($product['compare_at_price']): ?>
            <span class="absolute bottom-3 left-3 rounded-full bg-lamp px-3 py-1 text-sm font-semibold">−<?= (int) round(100 - 100 * $product['price'] / $product['compare_at_price']) ?>%</span>
        <?php endif; ?>
    </div>
    <h3 class="mt-3 leading-snug font-semibold">
        <a class="group-hover:text-berry after:absolute after:inset-0 after:rounded-t-[2.5rem]" href="<?= e(url('product/' . $product['slug'])) ?>"><?= e($product['name']) ?></a>
    </h3>
    <p class="mt-0.5">
        <?= e(money($product['price'])) ?>
        <?php if ($product['compare_at_price']): ?> <s class="text-sm text-soft"><span class="sr-only">Before: </span><?= e(money($product['compare_at_price'])) ?></s><?php endif; ?>
    </p>
    <?php if ($product['colors']): ?>
        <ul class="mt-2 flex gap-1.5" aria-label="Colours">
            <?php foreach (array_slice($product['colors'], 0, 6) as $color): ?>
                <li class="size-4 rounded-full border border-ink/20" style="background:<?= e($color['hex']) ?>"><span class="sr-only"><?= e($color['color']) ?></span></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</article>
