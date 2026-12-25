<?php /** @var array $results */ use App\Core\View; use App\Models\StockRequest; ?>
<h1 class="text-2xl font-bold"><?= e(t('Waiting list')) ?></h1>
<p class="mt-1 mb-5 max-w-2xl text-soft"><?= e(t('Women who want a sold-out size. When you put it back in stock, the bell rings and they move to the top. Write to each one, then press “Told her”: her number is erased.')) ?></p>
<div class="panel"><?php if ($results['items']): ?><div class="relative overflow-x-auto"><table class="table"><thead><tr><th><?= e(t('Product')) ?></th><th><?= e(t('Phone')) ?></th><th><?= e(t('Stock')) ?></th><th><?= e(t('Asked on')) ?></th><th><span class="sr-only"><?= e(t('Actions')) ?></span></th></tr></thead><tbody>
<?php foreach ($results['items'] as $row): $ready = $row['stock'] > 0 && $row['is_published']; ?><tr>
    <td class="min-w-44"><a class="font-semibold hover:text-link" href="<?= e(url('/admin/products/' . $row['product_id'])) ?>"><?= e($row['name']) ?></a><span class="block text-sm text-soft"><?= e($row['color'] . ', ' . t('size :size', ['size' => $row['size']])) ?></span></td>
    <td class="whitespace-nowrap"><a class="link" href="tel:<?= e($row['phone']) ?>"><?= e($row['phone']) ?></a></td>
    <td><span class="tag <?= $ready ? 'bg-leaf-soft text-leaf' : 'bg-line text-soft' ?>"><?= e($ready ? t(':n back', ['n' => (int) $row['stock']]) : t('Sold out')) ?></span></td>
    <td class="whitespace-nowrap"><?= e(format_date($row['created_at'])) ?></td>
    <td><div class="flex justify-end gap-2"><?php if ($ready): ?><a class="btn-sm whitespace-nowrap" href="<?= e(whatsapp_link(StockRequest::message($row), $row['phone'])) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'size-4') ?>WhatsApp</a><?php endif; ?>
        <form method="post" action="<?= e(url("/admin/waiting/{$row['id']}/delete")) ?>"><?= csrf_field() ?><button class="btn-sm whitespace-nowrap"><?= e(t($ready ? 'Told her' : 'Remove')) ?></button></form></div></td></tr><?php endforeach; ?>
</tbody></table></div><?php else: ?><p class="text-soft"><?= e(t('Nobody is waiting for a size.')) ?></p><?php endif; ?></div>
<?= View::partial('partials/pagination', ['results' => $results, 'path' => '/admin/waiting', 'query' => []]) ?>
