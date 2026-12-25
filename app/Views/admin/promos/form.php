<?php /** @var ?array $row */ use App\Core\View; use App\Models\PromoCode; $plain = static fn ($n) => $n === null ? '' : (string) (float) $n; $kind = old('kind', $row['kind'] ?? 'percent'); ?>
<h1 class="mb-6 text-2xl font-bold"><?= e($title) ?></h1>
<form method="post" action="<?= e(url('/admin/promos' . ($row ? '/' . $row['id'] : ''))) ?>" class="panel max-w-2xl space-y-5" data-submit-once><?= csrf_field() ?>
    <?= field('code', t('Code'), $row['code'] ?? '', ['required' => true, 'maxlength' => 20, 'autocomplete' => 'off', 'placeholder' => 'DOUCEUR10'], t('3 to 20 letters or digits. Capitals or not, it works the same.')) ?>
    <div class="grid gap-5 sm:grid-cols-2"><div class="field"><label for="kind"><?= e(t('What it gives')) ?></label><select class="input" id="kind" name="kind"<?= invalid('kind') ?>><?php foreach (PromoCode::KINDS as $name => $label): ?><option value="<?= $name ?>" <?= $kind === $name ? 'selected' : '' ?>><?= e(t($label)) ?></option><?php endforeach; ?></select><?= field_error('kind') ?></div>
    <?= field('value', t('How much'), $row && $row['kind'] !== 'delivery' ? $plain($row['value']) : '', ['inputmode' => 'decimal', 'maxlength' => 10], t('10 for 10 % or 10 DA. Leave empty for free delivery.')) ?></div>
    <div class="grid gap-5 sm:grid-cols-2"><?= field('min_subtotal', t('From this amount, in DA'), $row && $row['min_subtotal'] > 0 ? $plain($row['min_subtotal']) : '', ['inputmode' => 'decimal', 'maxlength' => 10]) ?>
    <?= field('ends_on', t('Last day'), $row['ends_on'] ?? '', ['type' => 'date']) ?></div>
    <?= field('max_uses', t('How many times in all'), $row['max_uses'] ?? '', ['inputmode' => 'numeric', 'maxlength' => 7], t('Empty: no limit. A cancelled order gives its use back.')) ?>
    <?= View::partial('admin/_toggle', ['row' => $row, 'name' => 'once_per_phone', 'label' => t('Only once per phone number')]) ?>
    <?= View::partial('admin/_toggle', ['row' => $row, 'name' => 'is_active', 'label' => t('Works now')]) ?>
    <div class="flex gap-3"><button class="btn-main"><?= e(t('Save the code')) ?></button><a class="btn-sm min-h-11" href="<?= e(url('/admin/promos')) ?>"><?= e(t('Back')) ?></a></div>
</form>
