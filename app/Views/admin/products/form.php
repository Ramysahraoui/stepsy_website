<?php
use App\Core\Session; use App\Core\View;
$checked = static fn (string $key, int $default) => (Session::hasOld() ? old($key) : ($product[$key] ?? $default)) ? 'checked' : '';
$number = static fn ($n) => $n === null ? '' : rtrim(rtrim((string) $n, '0'), '.');
$plain = static fn ($n) => $n === null ? '' : (fmod((float) $n, 1.0) == 0.0 ? (string) (int) $n : $number($n));
?>
<div class="mb-6 flex flex-wrap items-center justify-between gap-3"><h1><?= e($title) ?></h1><?php if ($product && $product['is_published']): ?><a class="link" target="_blank" href="<?= e(url('product/' . $product['slug'])) ?>"><?= e(t('See it in the shop')) ?></a><?php endif; ?></div>
<form method="post" enctype="multipart/form-data" action="<?= e(url('/admin/products' . ($product ? '/' . $product['id'] : ''))) ?>" class="space-y-6" data-submit-once><?= csrf_field() ?>
<div class="grid gap-6 lg:grid-cols-[3fr_2fr]">
    <section class="panel space-y-5"><h2 class="panel-title"><?= e(t('Details')) ?></h2>
        <?= field('name', t('Name'), $product['name'] ?? '', ['required' => true, 'maxlength' => 150]) ?>
        <?= field('description', t('Description'), $product['description'] ?? '', ['type' => 'textarea', 'required' => true, 'maxlength' => 5000, 'rows' => 5]) ?>
        <div class="grid gap-5 sm:grid-cols-2"><?= field('fabric', t('Fabric'), $product['fabric'] ?? '', ['maxlength' => 255]) ?><?= field('care', t('Care'), $product['care'] ?? '', ['maxlength' => 255]) ?></div>
        <div class="grid gap-5 sm:grid-cols-2"><?= field('price', t('Price in DA'), $plain($product['price'] ?? null), ['required' => true, 'inputmode' => 'decimal']) ?><?= field('compare_at_price', t('Old price in DA'), $plain($product['compare_at_price'] ?? null), ['inputmode' => 'decimal'], t('Shown crossed out.')) ?></div>
        <?= View::partial('admin/_translations', ['columns' => App\Models\Product::translatable(), 'value' => static fn ($c, $l) => App\Models\Product::translations($product)[$l][$c] ?? '']) ?>
    </section>
    <section class="panel space-y-4 self-start"><h2 class="panel-title"><?= e(t('Where it shows')) ?></h2>
        <div><label class="check"><input type="checkbox" name="is_published" value="1" <?= $checked('is_published', 1) ?>> <?= e(t('Published in the shop')) ?></label>
        <label class="check"><input type="checkbox" name="is_featured" value="1" <?= $checked('is_featured', 0) ?>> <?= e(t('House favourite on the homepage')) ?></label></div>
        <fieldset><legend class="label"><?= e(t('Categories')) ?></legend><?php foreach ($categories as $category): ?><label class="check"><input type="checkbox" name="categories[]" value="<?= (int) $category['id'] ?>" <?= in_array((int) $category['id'], $selected, true) ? 'checked' : '' ?>> <?= e($category['name']) ?></label><?php endforeach; ?></fieldset>
        <?= field('low_stock_threshold', t('Alert me when a size has this many left'), $product['low_stock_threshold'] ?? 3, ['type' => 'number', 'min' => 0, 'max' => 1000, 'required' => true]) ?>
    </section>
</div>
<datalist id="colors"><?php foreach (array_keys((require BASE_PATH . '/app/Lang/names.php')['colors']) as $name): ?><option value="<?= e($name) ?>"><?php endforeach; ?></datalist>
<section class="panel"><h2 class="panel-title"><?= e(t('Colours, sizes and stock')) ?></h2><p class="hint mt-1"><?= e(t('Colours picked from the suggestions are translated for you.')) ?></p><?= field_error('variants') ?>
    <div class="mt-3 relative overflow-x-auto"><table class="table"><thead><tr><th><?= e(t('Colour')) ?></th><th><?= e(t('Size')) ?></th><th><?= e(t('In stock')) ?></th><th><span class="sr-only"><?= e(t('Remove')) ?></span></th></tr></thead><tbody data-variants><?php foreach ($variants ?: [[]] as $i => $row) { echo View::partial('admin/products/_variant', compact('i', 'row')); } ?></tbody></table></div>
    <template data-variant-template><?= View::partial('admin/products/_variant', ['i' => '__i__', 'row' => []]) ?></template>
    <div class="mt-4 flex flex-wrap items-end gap-3 rounded-xl bg-blush p-4" data-variant-builder>
        <div class="field"><label for="b-color"><?= e(t('New colour')) ?></label><div class="flex gap-2"><input type="color" class="h-12 w-12 shrink-0 rounded-sm border-2 border-line bg-panel p-1" value="#f7c9d4" data-b="hex" aria-label="<?= e(t('Swatch')) ?>"><input class="input w-36" id="b-color" data-b="color" list="colors" maxlength="40" placeholder="Rose"></div></div>
        <div class="field"><label for="b-sizes"><?= e(t('Sizes')) ?></label><input class="input w-44" id="b-sizes" data-b="sizes" value="S, M, L, XL"></div>
        <div class="field"><label for="b-stock"><?= e(t('Stock of each')) ?></label><input class="input w-28" id="b-stock" type="number" min="0" data-b="stock" value="5"></div>
        <button type="button" class="btn-sm min-h-12" data-build><?= e(t('Add these sizes')) ?></button><button type="button" class="btn-sm min-h-12" data-add-row><?= e(t('Add one empty row')) ?></button>
    </div>
</section>
<section class="panel"><h2 class="panel-title"><?= e(t('Images')) ?></h2>
    <p class="hint mt-1"><?= e(t('The first photo is the cover, and the second appears when a customer passes over the product. Choose a colour to show that photo when it is picked.')) ?></p>
    <?php $colors = array_values(array_unique(array_column($variants, 'color'))); ?>
    <ul class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6" data-photos><?php foreach ($images as $image) { echo View::partial('admin/products/_photo', ['image' => ['src' => image_url($image['path'], true)] + $image, 'colors' => $colors, 'n' => "image[{$image['id']}]"]); } ?></ul>
    <template data-photo-template><?= View::partial('admin/products/_photo', ['image' => ['id' => 0, 'src' => '', 'color' => '', 'sort_order' => 0], 'colors' => $colors, 'n' => 'new[__n__]']) ?></template>
    <div class="photo-drop mt-5" data-photo-drop><div class="field"><label for="images"><?= e(t('Add photos')) ?></label><input class="input" id="images" type="file" name="images[]" multiple accept="image/*"<?= invalid('images') ?>><p class="hint"><?= e(t('Choose several at once, up to 12 at a time. Tall 4:5 photos look best. Large photos are made lighter before sending.')) ?></p><?= field_error('images') ?><p class="hint" role="status" data-photo-status></p></div>
    <div class="mt-4" data-no-js><?= field('images_color', t('Colour of the new images'), '', ['maxlength' => 40]) ?></div></div>
</section>
<?php if (App\Models\Outfit::installed()): ?>
<section class="panel space-y-5"><div><h2 class="panel-title"><?= e(t('The fabric, close up')) ?></h2><p class="hint mt-1"><?= e(t('A band of its own on the product page. It appears once there is a photo or a text.')) ?></p></div>
    <div class="grid gap-5 lg:grid-cols-2"><?= field('fabric_note', t('About the fabric'), $product['fabric_note'] ?? '', ['type' => 'textarea', 'maxlength' => 1200, 'rows' => 5], t('How it feels, how warm it is, how it ages. Only what you know to be true.')) ?>
    <?= View::partial('admin/_image', ['row' => $product, 'name' => 'fabric_image', 'label' => t('Photo of the fabric'), 'hint' => t('A hand’s width from the cloth, beside a window.')]) ?></div>
</section>
<section class="panel space-y-5"><div><h2 class="panel-title"><?= e(t('The outfit')) ?></h2><p class="hint mt-1"><?= e(t('Choose what goes with this product, up to :n pieces. Customers add each one from the same page.', ['n' => App\Models\Outfit::MAX])) ?></p></div>
    <details <?= $matches ? 'open' : '' ?>><summary class="btn-sm w-fit cursor-pointer"><?= e(t('Choose the pieces')) ?></summary>
        <div class="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-5 lg:grid-cols-8"><?php foreach (App\Models\Product::choices() as $piece): if ((int) $piece['id'] === (int) ($product['id'] ?? 0)) { continue; } ?>
            <label class="pick"><input type="checkbox" name="matches[]" value="<?= (int) $piece['id'] ?>" <?= in_array((int) $piece['id'], $matches, true) ? 'checked' : '' ?>><img src="<?= e(image_url($piece['image'], true)) ?>" alt="" loading="lazy" class="aspect-4/5 w-full rounded-sm bg-tile object-cover"><span class="mt-1.5 block text-sm leading-snug font-medium"><?= e($piece['name']) ?><?php if (!$piece['is_published']): ?> <span class="text-soft">(<?= e(t('Hidden')) ?>)</span><?php endif; ?></span></label>
        <?php endforeach; ?></div></details>
    <?= View::partial('admin/_image', ['row' => $product, 'name' => 'look_image', 'label' => t('Photo of the whole outfit'), 'hint' => t('Everything in one photo, folded or hung together. The page then says “See the look”.')]) ?>
</section>
<?php else: ?><p class="notice notice-info"><?= e(t('The fabric photo and the outfit need one database update first: import database/upgrade-outfits.sql in phpMyAdmin.')) ?></p><?php endif; ?>
<div class="sticky bottom-0 -mx-4 flex gap-3 border-t border-line bg-sheet px-4 py-3 sm:mx-0 sm:px-0"><button class="btn-main"><?= e(t('Save product')) ?></button><a class="btn-sm min-h-11" href="<?= e(url('/admin/products')) ?>"><?= e(t('Back to products')) ?></a></div>
</form>
