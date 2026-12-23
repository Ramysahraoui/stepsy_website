<?php use App\Core\View; ?>
<h1 class="mb-6 text-2xl font-bold"><?= e($title) ?></h1>
<form method="post" enctype="multipart/form-data" action="<?= e(url('/admin/banners' . ($row ? '/' . $row['id'] : ''))) ?>" class="panel max-w-4xl space-y-5" data-submit-once><?= csrf_field() ?>
    <?= field('title', t('Title'), $row['title'] ?? '', ['required' => true, 'maxlength' => 120]) ?>
    <?= field('subtitle', t('Text'), $row['subtitle'] ?? '', ['maxlength' => 255]) ?>
    <div class="grid gap-5 sm:grid-cols-2"><?= field('button_label', t('Button text'), $row['button_label'] ?? '', ['maxlength' => 40]) ?><?= field('button_link', t('Button link'), $row['button_link'] ?? '', ['maxlength' => 255, 'placeholder' => '/shop'], t('A page of this shop, or a full https:// link.')) ?></div>
    <?= field('sort_order', t('Position'), $row['sort_order'] ?? 10, ['type' => 'number', 'min' => 0, 'max' => 999, 'required' => true], t('The lowest one is the big banner at the top. Others appear further down.')) ?>
    <?= View::partial('admin/_translations', ['columns' => App\Models\Banner::TRANSLATABLE, 'value' => static fn ($c, $l) => App\Models\Banner::translations($row)[$l][$c] ?? '']) ?>
    <?= View::partial('admin/_image', ['row' => $row, 'hint' => t('JPG, PNG or WebP, up to 8 MB. Without an image, the top banner shows the clothesline.')]) ?>
    <?= View::partial('admin/_toggle', ['row' => $row, 'name' => 'is_active', 'label' => t('Shown on the homepage')]) ?>
    <div class="flex gap-3"><button class="btn-main"><?= e(t('Save banner')) ?></button><a class="btn-sm min-h-11" href="<?= e(url('/admin/banners')) ?>"><?= e(t('Back')) ?></a></div>
</form>
