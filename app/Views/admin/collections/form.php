<?php
use App\Core\Session; use App\Core\View; use App\Models\Collection;
$start = $row ?? $idea ?? [];
$chosen = Session::hasOld() ? array_map('intval', array_filter((array) old('products', []), 'is_string')) : ($row ? Collection::productIds((int) $row['id']) : []);
?>
<div class="mb-6 flex flex-wrap items-center justify-between gap-3"><h1><?= e($title) ?></h1><?php if ($row && $row['is_active'] && $chosen): ?><a class="link" target="_blank" href="<?= e(url('collections/' . $row['slug'])) ?>"><?= e(t('See it in the shop')) ?></a><?php endif; ?></div>
<form method="post" enctype="multipart/form-data" action="<?= e(url('/admin/collections' . ($row ? '/' . $row['id'] : ''))) ?>" class="panel max-w-4xl space-y-5" data-submit-once><?= csrf_field() ?>
    <?= field('name', t('Name'), $start['name'] ?? '', ['required' => true, 'maxlength' => 80]) ?>
    <?= field('tagline', t('Line on the photo'), $start['tagline'] ?? '', ['maxlength' => 160]) ?>
    <?= field('story', t('Story'), $row['story'] ?? '', ['type' => 'textarea', 'maxlength' => 3000, 'rows' => 6], t('Two or three sentences: the fabric, the season, who it is for.')) ?>
    <?= View::partial('admin/_image', ['row' => $row, 'hint' => t('This photo fills the whole screen. Take it wide, at least 2000 pixels, with a quiet area at the bottom for the title.')]) ?>
    <fieldset><legend class="label"><?= e(t('Pieces in this collection')) ?></legend>
        <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4"><?php foreach (App\Models\Product::choices() as $product): ?>
            <label class="pick"><input type="checkbox" name="products[]" value="<?= (int) $product['id'] ?>" <?= in_array((int) $product['id'], $chosen, true) ? 'checked' : '' ?>><img src="<?= e(image_url($product['image'], true)) ?>" alt="" loading="lazy" class="aspect-4/5 w-full rounded-sm bg-tile object-cover"><span class="mt-1.5 block text-sm leading-snug font-medium"><?= e($product['name']) ?><?php if (!$product['is_published']): ?> <span class="text-soft">(<?= e(t('Hidden')) ?>)</span><?php endif; ?></span></label>
        <?php endforeach; ?></div>
    </fieldset>
    <?= field('sort_order', t('Position'), $row['sort_order'] ?? 0, ['type' => 'number', 'min' => 0, 'max' => 999, 'required' => true], t('Lower numbers come first. The first collection fills the homepage; the next five are listed under it.')) ?>
    <?= View::partial('admin/_translations', ['columns' => Collection::TRANSLATABLE, 'value' => static fn ($c, $l) => Collection::translations($start)[$l][$c] ?? '']) ?>
    <?= View::partial('admin/_toggle', ['row' => $row, 'name' => 'is_active', 'label' => t('Shown in the shop')]) ?>
    <?php if (App\Core\Database::has('collections', 'is_private')): ?><div><?= View::partial('admin/_toggle', ['row' => $row, 'name' => 'is_private', 'default' => 0, 'label' => t('Private collection')]) ?><p class="hint"><?= e(t('The photos of these pieces are covered with satin everywhere in the shop until the visitor asks to see them.')) ?></p></div><?php endif; ?>
    <div class="flex gap-3"><button class="btn-main"><?= e(t('Save collection')) ?></button><a class="btn-sm min-h-11" href="<?= e(url('/admin/collections')) ?>"><?= e(t('Back')) ?></a></div>
</form>
