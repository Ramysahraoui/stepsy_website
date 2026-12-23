<?php
use App\Core\Session; use App\Core\View;
$checked = static fn (string $key, int $default) => (Session::hasOld() ? old($key) : ($product[$key] ?? $default)) ? 'checked' : '';
$number = static fn ($n) => $n === null ? '' : rtrim(rtrim((string) $n, '0'), '.');
$plain = static fn ($n) => $n === null ? '' : (fmod((float) $n, 1.0) == 0.0 ? (string) (int) $n : $number($n));
?>
<div class="mb-6 flex flex-wrap items-center justify-between gap-3"><h1 class="text-2xl font-bold"><?= e($title) ?></h1><?php if ($product && $product['is_published']): ?><a class="link" target="_blank" href="<?= e(url('product/' . $product['slug'])) ?>"><?= e(t('See it in the shop')) ?></a><?php endif; ?></div>
<form method="post" enctype="multipart/form-data" action="<?= e(url('/admin/products' . ($product ? '/' . $product['id'] : ''))) ?>" class="space-y-6" data-submit-once><?= csrf_field() ?>
<div class="grid gap-6 lg:grid-cols-[3fr_2fr]">
    <section class="panel space-y-5"><h2 class="panel-title"><?= e(t('Details')) ?></h2>
        <?= field('name', t('Name'), $product['name'] ?? '', ['required' => true, 'maxlength' => 150]) ?>
        <?= field('description', t('Description'), $product['description'] ?? '', ['type' => 'textarea', 'required' => true, 'maxlength' => 5000, 'rows' => 5]) ?>
        <div class="grid gap-5 sm:grid-cols-2"><?= field('fabric', t('Fabric'), $product['fabric'] ?? '', ['maxlength' => 255]) ?><?= field('care', t('Care'), $product['care'] ?? '', ['maxlength' => 255]) ?></div>
        <div class="grid gap-5 sm:grid-cols-2"><?= field('price', t('Price in DA'), $plain($product['price'] ?? null), ['required' => true, 'inputmode' => 'decimal']) ?><?= field('compare_at_price', t('Old price in DA'), $plain($product['compare_at_price'] ?? null), ['inputmode' => 'decimal'], t('Shown crossed out.')) ?></div>
        <?= View::partial('admin/_translations', ['columns' => App\Models\Product::TRANSLATABLE, 'value' => static fn ($c, $l) => App\Models\Product::translations($product)[$l][$c] ?? '']) ?>
    </section>
    <section class="panel space-y-4 self-start"><h2 class="panel-title"><?= e(t('Where it shows')) ?></h2>
        <div><label class="check"><input type="checkbox" name="is_published" value="1" <?= $checked('is_published', 1) ?>> <?= e(t('Published in the shop')) ?></label>
        <label class="check"><input type="checkbox" name="is_featured" value="1" <?= $checked('is_featured', 0) ?>> <?= e(t('House favourite on the homepage')) ?></label></div>
        <fieldset><legend class="label"><?= e(t('Categories')) ?></legend><?php foreach ($categories as $category): ?><label class="check"><input type="checkbox" name="categories[]" value="<?= (int) $category['id'] ?>" <?= in_array((int) $category['id'], $selected, true) ? 'checked' : '' ?>> <?= e($category['name']) ?></label><?php endforeach; ?></fieldset>
        <?= field('low_stock_threshold', t('Alert me when a size has this many left'), $product['low_stock_threshold'] ?? 3, ['type' => 'number', 'min' => 0, 'max' => 1000, 'required' => true]) ?>
    </section>
</div>
<datalist id="colors"><?php foreach (array_keys((require BASE_PATH . '/app/Lang/names.php')['colors']) as $name): ?><option value="<?= e($name) ?>"><?php endforeach; ?></datalist>
<section class="panel"><h2 class="panel-title"><?= e(t('Colours, sizes and stock')) ?></h2><p class="hint mt-1"><?= e(t('Colours picked from the suggestions are translated for you. For children, write sizes as 4Y (years) or 6M (months).')) ?></p><?= field_error('variants') ?>
    <div class="mt-3 relative overflow-x-auto"><table class="table"><thead><tr><th><?= e(t('Colour')) ?></th><th><?= e(t('Size')) ?></th><th><?= e(t('In stock')) ?></th><th><span class="sr-only"><?= e(t('Remove')) ?></span></th></tr></thead><tbody data-variants><?php foreach ($variants ?: [[]] as $i => $row) { echo View::partial('admin/products/_variant', compact('i', 'row')); } ?></tbody></table></div>
    <template data-variant-template><?= View::partial('admin/products/_variant', ['i' => '__i__', 'row' => []]) ?></template>
    <div class="mt-4 flex flex-wrap items-end gap-3 rounded-xl bg-blush p-4" data-variant-builder>
        <div class="field"><label for="b-color"><?= e(t('New colour')) ?></label><div class="flex gap-2"><input type="color" class="h-12 w-12 shrink-0 rounded-lg border-2 border-line bg-white p-1" value="#f7c9d4" data-b="hex" aria-label="<?= e(t('Swatch')) ?>"><input class="input w-36" id="b-color" data-b="color" list="colors" maxlength="40" placeholder="Rose"></div></div>
        <div class="field"><label for="b-sizes"><?= e(t('Sizes')) ?></label><input class="input w-44" id="b-sizes" data-b="sizes" value="S, M, L, XL"></div>
        <div class="field"><label for="b-stock"><?= e(t('Stock of each')) ?></label><input class="input w-28" id="b-stock" type="number" min="0" data-b="stock" value="5"></div>
        <button type="button" class="btn-sm min-h-12" data-build><?= e(t('Add these sizes')) ?></button><button type="button" class="btn-sm min-h-12" data-add-row><?= e(t('Add one empty row')) ?></button>
    </div>
</section>
<section class="panel"><h2 class="panel-title"><?= e(t('Images')) ?></h2>
    <?php if ($images): ?><p class="hint mt-1"><?= e(t('The lowest position comes first and is the cover. Name a colour to show that image when it is picked.')) ?></p>
    <ul class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6"><?php foreach ($images as $image): $n = "image[{$image['id']}]"; ?><li class="space-y-2">
        <img src="<?= e(image_url($image['path'], true)) ?>" alt="" class="aspect-4/5 w-full rounded-lg bg-blush object-cover">
        <label class="flex items-center gap-2 text-sm"><?= e(t('Position')) ?> <input class="input min-h-10 px-2 py-1" type="number" min="0" name="<?= $n ?>[sort_order]" value="<?= (int) $image['sort_order'] ?>"></label>
        <input class="input min-h-10 px-2 py-1" name="<?= $n ?>[color]" value="<?= e($image['color']) ?>" maxlength="40" placeholder="<?= e(t('Colour')) ?>" aria-label="<?= e(t('Colour of this image')) ?>">
        <label class="check"><input type="checkbox" name="<?= $n ?>[delete]" value="1"> <?= e(t('Delete')) ?></label></li><?php endforeach; ?></ul><?php endif; ?>
    <div class="mt-5 grid gap-5 sm:grid-cols-2"><div class="field"><label for="images"><?= e(t('Add images')) ?></label><input class="input" id="images" type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" data-preview<?= invalid('images') ?>><p class="hint"><?= e(t('JPG, PNG or WebP, up to 8 MB each and 12 at a time. Tall 4:5 photos look best.')) ?></p><?= field_error('images') ?></div>
    <?= field('images_color', t('Colour of the new images'), '', ['maxlength' => 40]) ?></div><div class="mt-3 flex flex-wrap gap-2" data-preview-list></div>
</section>
<div class="sticky bottom-0 -mx-4 flex gap-3 border-t border-line bg-sheet px-4 py-3 sm:mx-0 sm:px-0"><button class="btn-main"><?= e(t('Save product')) ?></button><a class="btn-sm min-h-11" href="<?= e(url('/admin/products')) ?>"><?= e(t('Back to products')) ?></a></div>
</form>
