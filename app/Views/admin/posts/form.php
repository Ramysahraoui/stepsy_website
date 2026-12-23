<?php use App\Core\View; ?>
<h1 class="mb-6 text-2xl font-bold"><?= e($title) ?></h1>
<form method="post" enctype="multipart/form-data" action="<?= e(url('/admin/posts' . ($row ? '/' . $row['id'] : ''))) ?>" class="panel max-w-4xl space-y-5" data-submit-once><?= csrf_field() ?>
    <fieldset><legend class="label"><?= e(t('Type')) ?></legend><?php $type = old('type', $row['type'] ?? 'article'); foreach (['article' => t('Article, on its own page in the journal'), 'announcement' => t('Announcement, one line above the menu (title only, the newest one shows)')] as $value => $label): ?><label class="check"><input type="radio" name="type" value="<?= $value ?>" <?= $type === $value ? 'checked' : '' ?>> <?= e($label) ?></label><?php endforeach; ?></fieldset>
    <?= field('title', t('Title'), $row['title'] ?? '', ['required' => true, 'maxlength' => 150]) ?>
    <?= field('excerpt', t('Summary'), $row['excerpt'] ?? '', ['maxlength' => 255]) ?>
    <?= field('body', t('Text'), $row['body'] ?? '', ['type' => 'textarea', 'rows' => 12, 'maxlength' => 20000, 'data-required' => 1], t('Needed for articles. Leave an empty line between paragraphs.')) ?>
    <?= View::partial('admin/_translations', ['columns' => App\Models\Post::TRANSLATABLE, 'value' => static fn ($c, $l) => App\Models\Post::translations($row)[$l][$c] ?? '']) ?>
    <?= View::partial('admin/_image', compact('row')) ?>
    <?= View::partial('admin/_toggle', ['row' => $row, 'name' => 'is_published', 'label' => t('Published')]) ?>
    <div class="flex gap-3"><button class="btn-main"><?= e(t('Save post')) ?></button><a class="btn-sm min-h-11" href="<?= e(url('/admin/posts')) ?>"><?= e(t('Back')) ?></a></div>
</form>
