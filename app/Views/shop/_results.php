<?php /** @var array $results @var array $filters */ ?>
<p class="mb-5 text-soft"><?= $results['total'] ?> <?= $results['total'] === 1 ? 'pyjama' : 'pyjamas' ?><?= $filters['q'] !== '' ? ' for “' . e($filters['q']) . '”' : '' ?></p>
<?php if ($results['items']): ?>
    <div class="grid grid-cols-2 gap-x-4 gap-y-8 md:grid-cols-3 lg:grid-cols-4 lg:gap-x-6">
        <?php foreach ($results['items'] as $product) { echo App\Core\View::partial('shop/_card', compact('product')); } ?>
    </div>
    <?= App\Core\View::partial('partials/pagination', ['results' => $results, 'path' => 'shop', 'query' => $filters]) ?>
<?php else: ?>
    <div class="rounded-3xl bg-blush px-6 py-14 text-center">
        <h2 class="font-display text-2xl font-medium">Nothing matches those choices</h2>
        <p class="mt-2">Try another size or a wider price range.</p>
        <a class="btn-quiet mt-5" href="<?= e(url('shop')) ?>">See all pyjamas</a>
    </div>
<?php endif; ?>
