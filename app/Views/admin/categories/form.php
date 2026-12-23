<?php use App\Core\View; ?>
<h1 class="mb-6 text-2xl font-bold"><?= e($title) ?></h1>
<form method="post" enctype="multipart/form-data" action="<?= e(url('/admin/categories' . ($row ? '/' . $row['id'] : ''))) ?>" class="panel max-w-4xl space-y-5" data-submit-once><?= csrf_field() ?>
    <?= field('name', t('Name'), $row['name'] ?? '', ['required' => true, 'maxlength' => 80]) ?>
    <?= field('description', t('Short description'), $row['description'] ?? '', ['maxlength' => 255]) ?>
    <?= field('sort_order', t('Position in the menu'), $row['sort_order'] ?? 0, ['type' => 'number', 'min' => 0, 'max' => 999, 'required' => true], t('Lower numbers come first.')) ?>
    <?= View::partial('admin/_translations', ['columns' => App\Models\Category::TRANSLATABLE, 'value' => static fn ($c, $l) => App\Models\Category::translations($row)[$l][$c] ?? '']) ?>
    <?= View::partial('admin/_image', compact('row')) ?>
    <?= View::partial('admin/_toggle', ['row' => $row, 'name' => 'is_active', 'label' => t('Shown in the shop')]) ?>
    <div class="flex gap-3"><button class="btn-main"><?= e(t('Save category')) ?></button><a class="btn-sm min-h-11" href="<?= e(url('/admin/categories')) ?>"><?= e(t('Back')) ?></a></div>
</form>
