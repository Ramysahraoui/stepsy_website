<?php use App\Core\View; /** @var array $product @var ?bool $large full-size photos, for the collection pages */ $soldOut = (int) $product['stock'] === 0; $covered = !empty($product['is_covered']); $link = url('product/' . $product['slug']); $thumb = empty($large); ?>
<article class="card group relative <?= $soldOut ? 'is-sold-out' : '' ?> <?= $covered ? 'is-covered' : '' ?>" data-unveil>
    <div class="relative overflow-hidden bg-blush" data-veil <?= !empty($product['is_private']) ? 'data-private' : '' ?>>
        <?php /* Computers melt to the second photo on hover, phones swipe to it. The name below is the link people hear. */ ?>
        <a class="card-photos no-bar" href="<?= e($link) ?>" tabindex="-1" aria-hidden="true" draggable="false">
            <img src="<?= e(image_url($product['image'], $thumb)) ?>" alt="" width="600" height="750" loading="lazy" decoding="async" draggable="false">
            <?php if (!empty($product['second_image'])): ?><img src="<?= e(image_url($product['second_image'], $thumb)) ?>" alt="" width="600" height="750" loading="lazy" decoding="async" draggable="false"><?php endif; ?>
        </a>
        <?php if ($covered): ?><div class="card-ask"><?= View::partial('shop/_veil', ['show' => true, 'class' => 'veil-button']) ?></div><?php endif; ?>
        <?php if (!empty($product['second_image'])): ?><span class="card-dots" aria-hidden="true"><i></i><i></i></span><?php endif; ?>
    </div>
    <div class="mt-4 flex items-start justify-between gap-2">
    <h3 class="text-lg leading-snug font-medium">
        <a class="group-hover:text-link after:absolute after:inset-0" href="<?= e($link) ?>"><?= e($product['name']) ?></a>
    </h3>
    <?= View::partial('shop/_heart', compact('product')) ?>
    </div>
    <p class="mt-0.5 text-soft">
        <?php if ($soldOut): ?><?= e(t('Sold out')) ?><?php else: ?><?= View::partial('shop/_price', compact('product')) ?><?php endif; ?>
    </p>
    <?php if ($product['colors']): ?>
        <ul class="mt-2.5 flex gap-2" aria-label="<?= e(t('Colours')) ?>">
            <?php foreach (array_slice($product['colors'], 0, 6) as $color): ?>
                <li class="size-3 rounded-full border border-soft/50" style="background:<?= e($color['hex']) ?>"><span class="sr-only"><?= e(color_name($color['color'])) ?></span></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</article>
