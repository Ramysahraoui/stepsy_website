<?php /** @var array $results @var array $filters */ ?>
<p class="mb-5 text-soft"><?php $count = t($results['total'] === 1 ? ':n pyjama' : ':n pyjamas', ['n' => $results['total']]); echo e($filters['q'] === '' ? $count : t(':count for “:q”', ['count' => $count, 'q' => $filters['q']])); ?></p>
<?php if ($results['items']): ?>
    <div class="grid grid-cols-2 gap-x-4 gap-y-8 md:grid-cols-3 lg:grid-cols-4 lg:gap-x-6">
        <?php foreach ($results['items'] as $product) { echo App\Core\View::partial('shop/_card', compact('product')); } ?>
    </div>
    <?= App\Core\View::partial('partials/pagination', ['results' => $results, 'path' => 'shop', 'query' => $filters]) ?>
<?php else: ?>
    <div class="rounded-sm bg-blush px-6 py-14 text-center">
        <h2 class="font-display text-2xl "><?= e(t('Nothing matches those choices')) ?></h2>
        <p class="mt-2"><?= e(t('Try another size or a wider price range.')) ?></p>
        <a class="btn-quiet mt-5" href="<?= e(url('shop')) ?>"><?= e(t('See all pyjamas')) ?></a>
    </div>
<?php endif; ?>
