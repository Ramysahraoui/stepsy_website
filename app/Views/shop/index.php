<?php
/** @var array $filters @var array $categories @var ?array $current @var array $sizes @var array $results */
$active = count(array_filter([$filters['size'], $filters['min'], $filters['max']], static fn ($v) => $v !== '' && $v !== null));
?>
<div class="wrap max-w-7xl pt-10 sm:pt-16">
    <h1 class="font-display text-4xl  sm:text-5xl"><?= e($current['name'] ?? t('All pyjamas')) ?></h1>
    <?php if (!empty($current['description'])): ?><p class="mt-2 text-lg text-soft"><?= e($current['description']) ?></p><?php endif; ?>

    <form action="<?= e(url('shop')) ?>" method="get" class="mt-6" data-shop-form>
        <fieldset class="no-bar relative -mx-4 flex min-w-0 gap-2 overflow-x-auto px-4 py-1 sm:mx-0 sm:flex-wrap sm:px-1">
            <legend class="sr-only"><?= e(t('Category')) ?></legend>
            <?php foreach ([['slug' => '', 'name' => t('All')], ...$categories] as $category): ?>
                <label class="shrink-0"><input class="sr-only" type="radio" name="category" value="<?= e($category['slug']) ?>" <?= $filters['category'] === $category['slug'] ? 'checked' : '' ?>><span class="chip"><?= e($category['name']) ?></span></label>
            <?php endforeach; ?>
        </fieldset>
        <div class="mt-4 flex flex-wrap items-end gap-3">
            <div class="min-w-0 flex-1 basis-60"><label class="sr-only" for="q"><?= e(t('Search')) ?></label><input class="input" id="q" type="search" name="q" maxlength="80" value="<?= e($filters['q']) ?>" placeholder="<?= e(t('Search pyjamas')) ?>"></div>
            <div class="flex-1 basis-40 sm:flex-none sm:basis-auto"><label class="sr-only" for="sort"><?= e(t('Sort')) ?></label>
                <select class="input" id="sort" name="sort">
                    <?php foreach (['' => t('Newest first'), 'price_asc' => t('Price: low to high'), 'price_desc' => t('Price: high to low')] as $value => $label): ?>
                        <option value="<?= $value ?>" <?= $filters['sort'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <details class="group relative basis-full lg:basis-auto" <?= $active ? 'open' : '' ?>>
                <summary class="btn-quiet w-full list-none lg:w-auto [&::-webkit-details-marker]:hidden"><?= icon('filter', 'size-5') ?> <?= e(t('Size and price')) ?></summary>
                <div class="mt-3 rounded-sm border border-line bg-panel p-4 lg:absolute lg:end-0 lg:z-20 lg:w-96 lg:shadow-xl">
                    <fieldset><legend class="label mb-2"><?= e(t('Size in stock')) ?></legend>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach (['', ...$sizes] as $size): ?>
                                <label><input class="sr-only" type="radio" name="size" value="<?= e($size) ?>" <?= $filters['size'] === $size ? 'checked' : '' ?>><span class="chip"><?= e($size === '' ? t('Any') : size_label($size)) ?></span></label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>
                    <fieldset class="mt-4"><legend class="label mb-2"><?= e(t('Price in DA')) ?></legend>
                        <div class="flex items-center gap-2">
                            <input class="input" type="number" name="min" min="0" step="100" inputmode="numeric" value="<?= e($filters['min'] ?? '') ?>" placeholder="<?= e(t('From')) ?>" aria-label="<?= e(t('Lowest price')) ?>">
                            <span aria-hidden="true"><?= e(t('to')) ?></span>
                            <input class="input" type="number" name="max" min="0" step="100" inputmode="numeric" value="<?= e($filters['max'] ?? '') ?>" placeholder="<?= e(t('Up to')) ?>" aria-label="<?= e(t('Highest price')) ?>">
                        </div>
                    </fieldset>
                </div>
            </details>
            <button class="btn" data-no-js><?= e(t('Show results')) ?></button>
        </div>
    </form>
    <div data-shop-results class="mt-8" aria-live="polite"><?= App\Core\View::partial('shop/_results', compact('results', 'filters')) ?></div>
</div>
