<?php
/** @var array $product @var array $images @var array $variants @var array $related @var ?array $collection @var bool $covered @var array $guide @var array $outfit @var ?string $look */
use App\Services\Extras;

$gift = Extras::giftPrice();
$fabric = !empty($product['fabric_image']) || trim($product['fabric_note'] ?? '') !== ''; // the fabric has its own band below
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
$soldOut = App\Models\StockRequest::installed() ? array_values(array_filter($variants, static fn ($v) => (int) $v['stock'] === 0)) : [];
$first ??= array_key_first($colors);
usort($images, static fn ($a, $b) => ($b['color'] === $first) <=> ($a['color'] === $first)); // its photos come first
$data = array_map(static fn ($v) => ['id' => (int) $v['id'], 'size' => $v['size'], 'color' => $v['color'], 'stock' => min(10, (int) $v['stock']), 'low' => $v['stock'] > 0 && $v['stock'] <= $product['low_stock_threshold']], $variants);
?>
<div data-product data-variants="<?= e(json_encode($data)) ?>">
    <?= App\Core\View::partial('partials/flash') ?>
    <div class="piece">
        <div class="relative min-w-0" <?= $product['is_private'] ? 'data-private' : '' ?>>
            <div class="gallery no-bar" data-gallery tabindex="0" role="group" aria-label="<?= e(t('Product images')) ?>">
                <?php if ($covered): ?><img src="<?= e(image_url(App\Services\Veil::COVER)) ?>" alt="" width="900" height="1125" data-color=""><?php else: foreach ($images ?: [['path' => null, 'color' => '']] as $i => $image): ?>
                    <img src="<?= e(image_url($image['path'])) ?>" data-color="<?= e($image['color']) ?>" alt="<?= e($product['name'] . ($image['color'] ? ', ' . color_name($image['color']) : '') . ', ' . t('view :n', ['n' => $i + 1])) ?>" width="900" height="1125" <?= $i ? 'loading="lazy"' : 'fetchpriority="high"' ?>>
                <?php endforeach; endif; ?>
            </div>
            <?php if ($covered): ?><div class="piece-ask"><p class="font-display text-3xl sm:text-4xl"><?= e(t('These photos are private')) ?></p><?= App\Core\View::partial('shop/_veil', ['show' => true, 'class' => 'veil-button mt-5']) ?></div><?php endif; ?>
            <div class="gallery-lines" data-lines aria-hidden="true"></div>
            <?php if ($images): ?><button type="button" class="absolute end-3 top-3 grid size-12 place-items-center rounded-full bg-black/50 text-white hover:bg-black" data-zoom data-js-only hidden aria-label="<?= e(t('View full screen')) ?>"><?= icon('expand', 'size-5') ?></button><?php endif; ?>
        </div>

        <div class="piece-details">
            <?php if ($collection): ?><p class="mb-3"><a class="link" href="<?= e(url('collections/' . $collection['slug'])) ?>"><?= e(t('Collection :name', ['name' => $collection['name']])) ?></a></p>
            <?php else: ?><nav class="mb-3" aria-label="<?= e(t('Breadcrumb')) ?>"><a class="link" href="<?= e(url('shop')) ?>"><?= e(t('All pyjamas')) ?></a></nav><?php endif; ?>
            <h1 class="font-display text-5xl leading-[1.04] xl:text-6xl"><?= e($product['name']) ?></h1>
            <p class="mt-4 text-xl"><?= App\Core\View::partial('shop/_price', compact('product')) ?></p>
            <p class="mt-6 max-w-prose text-lg leading-relaxed text-soft"><?= nl2br(e($product['description'])) ?></p>

            <?php if ($inStock): ?>
            <form method="post" action="<?= e(url('cart/add')) ?>" class="mt-8 space-y-6" data-add-form>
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
                <fieldset data-js-only hidden><legend class="mb-2 flex w-full items-baseline justify-between gap-4"><span class="label"><?= e(t('Size')) ?></span><?php if ($guide): ?><button type="button" class="link" data-open="size-guide"><?= e(t('Size guide')) ?></button><?php endif; ?></legend>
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
                    <button class="btn btn-jewel flex-1" data-add><?= e(t('Add to cart')) ?></button>
                </div>
            </form>
            <?php else: ?>
                <p class="notice notice-info mt-6"><?= e(t('Sold out for now.')) ?> <?php if (!$soldOut): ?><a class="link" href="<?= e(url('contact')) ?>"><?= e(t('Ask us when it is back')) ?></a><?php endif; ?></p>
            <?php endif; ?>
            <?php if ($outfit): ?><p class="mt-6"><a class="link" href="#look"><?= e(t($look ? 'See the look' : 'Complete the outfit')) ?></a></p><?php endif; ?>
            <?php if ($soldOut) { echo App\Core\View::partial('shop/_waiting', ['soldOut' => $soldOut, 'open' => !$inStock]); } ?>
            <div class="mt-6 flex flex-wrap items-center gap-x-7 gap-y-1">
                <?= App\Core\View::partial('shop/_heart', ['product' => $product, 'label' => true]) ?>
                <?php if ($whatsapp = whatsapp_link(t('Hello, I have a question about :name: :link', ['name' => $product['name'], 'link' => full_url(App\Core\Lang::prefix() . '/product/' . $product['slug'])]))): ?><a class="heart gap-3" href="<?= e($whatsapp) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?><span><?= e(t('Ask on WhatsApp')) ?></span></a><?php endif; ?>
                <?php if ($product['is_private'] && !$covered) { echo App\Core\View::partial('shop/_veil', ['show' => false, 'class' => 'heart underline underline-offset-4']); } ?>
            </div>

            <dl class="mt-10 divide-y divide-line border-y border-line">
                <?php foreach ([t('Fabric') => $product['fabric'], t('Care') => $fabric ? '' : $product['care'], t('Payment') => t('Cash, when your parcel arrives'), t('Gift') => $gift === null ? '' : ($gift > 0 ? t('Wrapped, with a handwritten card, for :price', ['price' => money($gift)]) : t('Wrapped, with a handwritten card, free of charge')), t('Parcel') => Extras::discreet() ? t('Discreet if you ask: nothing outside says what is inside') : ''] as $label => $value): if ($value): ?>
                    <div class="grid grid-cols-[7rem_1fr] gap-3 py-4"><dt class="text-soft"><?= e($label) ?></dt><dd><?= e($value) ?></dd></div>
                <?php endif; endforeach; ?>
                <?php if (App\Models\Setting::translated('exchange_policy') !== ''): ?><div class="grid grid-cols-[7rem_1fr] gap-3 py-4"><dt class="text-soft"><?= e(t('Exchanges')) ?></dt><dd><a class="link" href="<?= e(url('exchanges')) ?>"><?= e(t('Read the rules')) ?></a></dd></div><?php endif; ?>
            </dl>
        </div>
    </div>
    <?php if ($outfit): $self = App\Models\Outfit::withSizes($product + ['image' => $images[0]['path'] ?? null]); /* with the photo, this product is one of the pieces */ ?>
        <?= App\Core\View::partial('shop/_outfit', ['pieces' => $look ? [$self, ...$outfit] : $outfit, 'look' => $look]) ?>
    <?php endif; ?>
    <?php if ($fabric) { echo App\Core\View::partial('shop/_fabric', compact('product')); } ?>
    <?php if ($guide) { echo App\Core\View::partial('shop/_guide', compact('guide')); } ?>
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
    <?php if ($inStock): ?>
    <div class="buy-bar" data-buy-bar data-js-only hidden inert>
        <div class="min-w-0"><p class="truncate font-medium"><?= e($product['name']) ?></p><p class="text-soft"><?= e(money($product['price'])) ?></p></div>
        <button type="button" class="btn btn-jewel shrink-0 px-6"><?= e(t('Add to cart')) ?></button>
    </div>
    <?php endif; ?>
    <?php if ($related): ?>
    <section class="wrap max-w-[96rem] pt-24 sm:pt-40 lg:px-10"><h2 class="title" data-light><?= e(t('You may also like')) ?></h2>
        <div class="mt-10 grid grid-cols-2 gap-x-4 gap-y-8 lg:grid-cols-4 lg:gap-x-5"><?php foreach ($related as $product) { echo App\Core\View::partial('shop/_card', compact('product')); } ?></div>
    </section>
    <?php endif; ?>
</div>
