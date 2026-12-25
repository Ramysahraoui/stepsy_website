<?php /** @var array $collection @var array $products @var ?array $next */ use App\Core\View; ?>
<?= View::partial('collections/_cover', ['collection' => $collection, 'tag' => 'h1', 'link' => false]) ?>
<div class="relative z-10 bg-sheet" data-after-hero>
    <?php if (trim($collection['story']) !== ''): ?>
    <div class="wrap max-w-[96rem] pt-20 sm:pt-32 lg:px-10">
        <div class="max-w-[46rem] space-y-6 text-xl leading-relaxed sm:text-2xl sm:leading-relaxed" data-light>
            <?php foreach (preg_split('/\R{2,}/', trim($collection['story'])) as $paragraph): ?><p><?= nl2br(e($paragraph)) ?></p><?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    <div class="wrap max-w-[96rem] pt-16 sm:pt-28 lg:px-10">
        <h2 class="sr-only"><?= e(t('The pieces')) ?></h2>
        <div class="lookbook"><?php foreach ($products as $product) { echo View::partial('shop/_card', ['product' => $product, 'large' => true]); } ?></div>
    </div>
    <?php if ($next): ?><div class="cover-next pt-24 sm:pt-40"><?= View::partial('collections/_cover', ['collection' => $next, 'tag' => 'h2', 'link' => true]) ?></div><?php endif; ?>
</div>
