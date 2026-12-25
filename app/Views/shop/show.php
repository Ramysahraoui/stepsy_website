<?php
/** @var array $product @var array $images @var array $variants @var array $related */
$colors = [];
foreach ($variants as $variant) {
    $colors[$variant['color']] = $variant['color_hex'];
}
$sizes = array_values(array_unique(array_column($variants, 'size')));
usort($sizes, static fn ($a, $b) => size_rank($a) <=> size_rank($b));
$inStock = array_sum(array_column($variants, 'stock')) > 0;
$first = null; // first colour that can still be bought
foreach ($variants as $variant) {
    if ($variant['stock'] > 0) { $first = $variant['color']; break; }
}
$first ??= array_key_first($colors);
$data = array_map(static fn ($v) => ['id' => (int) $v['id'], 'size' => $v['size'], 'color' => $v['color'], 'stock' => min(10, (int) $v['stock']), 'low' => $v['stock'] > 0 && $v['stock'] <= $product['low_stock_threshold']], $variants);
?>
<div class="wrap max-w-7xl pt-5 sm:pt-8" data-product data-variants="<?= e(json_encode($data)) ?>">
    <nav class="mb-4 text-soft" aria-label="<?= e(t('Breadcrumb')) ?>"><a class="hover:text-link hover:underline" href="<?= e(url('shop')) ?>"><?= e(t('All pyjamas')) ?></a> / <span aria-current="page"><?= e($product['name']) ?></span></nav>
    <?= App\Core\View::partial('partials/flash') ?>
    <div class="grid gap-8 lg:grid-cols-[7fr_5fr] lg:gap-14">
        <div class="min-w-0">
            <div class="gallery relative -mx-4 sm:mx-0"><div class="no-bar flex snap-x snap-mandatory overflow-x-auto bg-tile" data-gallery tabindex="0" role="group" aria-label="<?= e(t('Product images')) ?>">
                <?php foreach ($images ?: [['path' => null, 'color' => '']] as $i => $image): ?>
                    <img src="<?= e(image_url($image['path'])) ?>" data-color="<?= e($image['color']) ?>" alt="<?= e($product['name'] . ($image['color'] ? ', ' . color_name($image['color']) : '') . ', ' . t('view :n', ['n' => $i + 1])) ?>" width="900" height="1125" class="aspect-4/5 max-h-[46rem] w-full shrink-0 snap-center object-cover" <?= $i ? 'loading="lazy"' : 'fetchpriority="high"' ?>>
                <?php endforeach; ?>
            </div>
            <?php if ($images): ?><button type="button" class="absolute end-3 bottom-3 grid size-12 place-items-center rounded-full bg-black/70 text-white hover:bg-black" data-zoom data-js-only hidden aria-label="<?= e(t('View full screen')) ?>"><?= icon('expand', 'size-5') ?></button><?php endif; ?></div>
            <?php if (count($images) > 1): ?>
            <div class="no-bar mt-3 flex gap-2 overflow-x-auto p-1" data-thumbs>
                <?php foreach ($images as $i => $image): ?>
                    <button type="button" class="w-16 shrink-0 overflow-hidden rounded-sm border-2 border-transparent aria-[current=true]:border-link sm:w-20" aria-label="<?= e(t('Show image :n', ['n' => $i + 1])) ?>" <?= $i ? '' : 'aria-current="true"' ?>><img src="<?= e(image_url($image['path'], true)) ?>" alt="" class="aspect-4/5 w-full object-cover" loading="lazy"></button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="lg:sticky lg:top-28 lg:self-start">
            <h1 class="font-display text-4xl leading-tight "><?= e($product['name']) ?></h1>
            <p class="mt-3 text-2xl font-semibold"><?= e(money($product['price'])) ?>
                <?php if ($product['compare_at_price']): ?><s class="ms-2 text-lg font-normal text-soft"><span class="sr-only"><?= e(t('Before:')) ?> </span><?= e(money($product['compare_at_price'])) ?></s><?php endif; ?></p>
            <p class="mt-4 max-w-prose text-lg leading-relaxed"><?= nl2br(e($product['description'])) ?></p>

            <?php if ($inStock): ?>
            <form method="post" action="<?= e(url('cart/add')) ?>" class="mt-6 space-y-5" data-add-form>
                <?= csrf_field() ?>
                <noscript><label class="field"><span class="label"><?= e(t('Colour and size')) ?></span><select class="input" name="variant_id" required>
                    <?php foreach ($variants as $variant): if ($variant['stock'] > 0): ?><option value="<?= (int) $variant['id'] ?>"><?= e(color_name($variant['color']) . ', ' . $variant['size']) ?></option><?php endif; endforeach; ?>
                </select></label></noscript>
                <input type="hidden" name="variant_id" value="" disabled data-variant-id>
                <fieldset data-js-only hidden><legend class="mb-2"><span class="label"><?= e(t('Colour:')) ?></span> <span data-color-name><?= e(color_name((string) $first)) ?></span></legend>
                    <div class="flex flex-wrap gap-3">
                        <?php foreach ($colors as $color => $hex): ?>
                            <label title="<?= e(color_name((string) $color)) ?>"><input class="sr-only" type="radio" name="color" value="<?= e($color) ?>" data-label="<?= e(color_name((string) $color)) ?>" <?= (string) $color === (string) $first ? 'checked' : '' ?>><span class="swatch" style="background:<?= e($hex) ?>"></span><span class="sr-only"><?= e(color_name((string) $color)) ?></span></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <fieldset data-js-only hidden><legend class="label mb-2"><?= e(t('Size')) ?></legend>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($sizes as $size): ?>
                            <label><input class="sr-only" type="radio" name="size" value="<?= e($size) ?>"><span class="chip min-w-14"><?= e($size) ?></span></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <p data-stock class="min-h-6 font-medium text-soft" role="status"></p>
                <div class="flex gap-3">
                    <div class="w-24"><label class="sr-only" for="quantity"><?= e(t('Quantity')) ?></label>
                        <select class="input" id="quantity" name="quantity"><?php for ($n = 1; $n <= 10; $n++): ?><option><?= $n ?></option><?php endfor; ?></select></div>
                    <button class="btn flex-1"><?= e(t('Add to cart')) ?></button>
                </div>
            </form>
            <?php else: ?>
                <p class="notice notice-info mt-6"><?= e(t('Sold out for now.')) ?> <a class="link" href="<?= e(url('contact')) ?>"><?= e(t('Ask us when it is back')) ?></a></p>
            <?php endif; ?>

            <dl class="mt-8 space-y-3 border-t border-line pt-6">
                <?php foreach ([t('Fabric') => $product['fabric'], t('Care') => $product['care'], t('Payment') => t('Cash, when your parcel arrives')] as $label => $value): if ($value): ?>
                    <div class="grid grid-cols-[6rem_1fr] gap-3"><dt class="font-semibold"><?= e($label) ?></dt><dd><?= e($value) ?></dd></div>
                <?php endif; endforeach; ?>
            </dl>
        </div>
    </div>
    <?php if ($images): ?>
    <dialog id="zoom" class="zoom" aria-label="<?= e(t('Product images')) ?>">
        <div class="zoom-stage no-bar" data-zoom-stage><img alt="" data-zoom-image></div>
        <button type="button" class="zoom-button top-3 end-3" data-close aria-label="<?= e(t('Close')) ?>"><?= icon('close') ?></button>
        <?php if (count($images) > 1): ?>
            <button type="button" class="zoom-button top-1/2 start-3" data-zoom-step="-1" aria-label="<?= e(t('Previous image')) ?>"><?= icon('chevron', 'size-6 rotate-180 rtl:rotate-0') ?></button>
            <button type="button" class="zoom-button top-1/2 end-3" data-zoom-step="1" aria-label="<?= e(t('Next image')) ?>"><?= icon('chevron', 'size-6 rtl:rotate-180') ?></button>
            <p class="absolute inset-x-0 bottom-4 text-center" data-zoom-count aria-live="polite" dir="ltr"></p>
        <?php endif; ?>
    </dialog>
    <?php endif; ?>
    <?php if ($related): ?>
    <section class="pt-16 sm:pt-24"><h2 class="title" data-light><?= e(t('You may also like')) ?></h2>
        <div class="mt-6 grid grid-cols-2 gap-x-4 gap-y-8 lg:grid-cols-4 lg:gap-x-6"><?php foreach ($related as $product) { echo App\Core\View::partial('shop/_card', compact('product')); } ?></div>
    </section>
    <?php endif; ?>
</div>
