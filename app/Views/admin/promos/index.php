<?php /** @var array $rows */ ?>
<div class="mb-5 flex items-center justify-between gap-3"><h1 class="text-2xl font-bold"><?= e(t('Promo codes')) ?></h1><a class="btn-main" href="<?= e(url('/admin/promos/new')) ?>"><?= e(t('New promo code')) ?></a></div>
<div class="panel"><?php if ($rows): ?><div class="relative overflow-x-auto"><table class="table"><thead><tr><th><?= e(t('Code')) ?></th><th><?= e(t('Gives')) ?></th><th><?= e(t('Used')) ?></th><th><?= e(t('Discounts given')) ?></th><th><?= e(t('Status')) ?></th><th><span class="sr-only"><?= e(t('Actions')) ?></span></th></tr></thead><tbody>
<?php foreach ($rows as $row):
    $state = match (true) {
        !$row['is_active'] => ['Off', false],
        $row['ends_on'] !== null && $row['ends_on'] < date('Y-m-d') => ['Ended', false],
        $row['max_uses'] !== null && $row['uses'] >= $row['max_uses'] => ['Used up', false],
        default => ['Working', true],
    }; ?>
<tr><td><a class="font-semibold hover:text-link" href="<?= e(url("/admin/promos/{$row['id']}")) ?>"><?= e($row['code']) ?></a></td>
    <td class="whitespace-nowrap"><?= e(match ($row['kind']) { 'percent' => '−' . (float) $row['value'] . ' %', 'amount' => money(-$row['value']), 'delivery' => t('Free delivery') }) ?><?php if ($row['min_subtotal'] > 0): ?><span class="block text-sm text-soft"><?= e(t('from :amount', ['amount' => money($row['min_subtotal'])])) ?></span><?php endif; ?></td>
    <td><?= (int) $row['uses'] ?><?= $row['max_uses'] !== null ? ' / ' . (int) $row['max_uses'] : '' ?></td><td class="whitespace-nowrap"><?= e(money($row['given'])) ?></td>
    <td><span class="tag <?= $state[1] ? 'bg-leaf-soft text-leaf' : 'bg-line text-soft' ?>"><?= e(t($state[0])) ?></span><?php if ($row['ends_on'] && $state[1]): ?><span class="block text-sm text-soft"><?= e(t('until :date', ['date' => format_date($row['ends_on'])])) ?></span><?php endif; ?></td>
    <td><div class="flex justify-end"><?= App\Core\View::partial('admin/_delete', ['action' => "/admin/promos/{$row['id']}/delete", 'confirm' => t('Delete the code :code? Orders that used it keep their discount.', ['code' => $row['code']])]) ?></div></td></tr><?php endforeach; ?>
</tbody></table></div><?php else: ?><p class="text-soft"><?= e(t('No promo codes. The field at checkout appears once you create one.')) ?></p><?php endif; ?></div>
