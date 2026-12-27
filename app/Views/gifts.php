<?php
/** @var string $image @var array $budgets @var ?int $chosen @var array $results */
use App\Core\View; use App\Models\Setting; use App\Services\Extras; use App\Services\Showcase;
$text = trim(Setting::translated('gift_text'));
$packaging = Showcase::packaging();
$gift = Extras::giftPrice();
?>
<?php if ($image !== ''): ?>
<section class="cover" data-hero><div class="cover-photo"><img src="<?= e(image_url($image)) ?>" alt="" fetchpriority="high"></div><div class="cover-text"><h1 class="font-display"><?= e(t('Gifts')) ?></h1></div></section>
<?php else: ?><h1 class="wrap max-w-[96rem] pt-10 font-display text-5xl leading-tight sm:pt-16 sm:text-7xl lg:px-10"><?= e(t('Gifts')) ?></h1><?php endif; ?>
<div class="relative z-10 bg-sheet" <?= $image !== '' ? 'data-after-hero' : '' ?>>
    <div class="wrap max-w-[96rem] pt-12 sm:pt-20 lg:px-10"><div class="max-w-[46rem] space-y-5 text-xl leading-relaxed">
        <?php if ($text !== ''): foreach (preg_split('/\R{2,}/', $text) as $paragraph): ?><p><?= nl2br(e($paragraph)) ?></p><?php endforeach; endif; ?>
        <?php if ($gift !== null): ?><p><?= e(t('When you order, tick “Wrap it as a gift” and write your message. We copy it by hand onto the card.')) ?> <?= e($gift > 0 ? t('Wrapping costs :price.', ['price' => money($gift)]) : t('Wrapping is free.')) ?></p><?php endif; ?>
        <p class="text-lg text-soft"><?= e(t('The parcel is paid in cash when it arrives. Have it delivered to you, so that she has nothing to pay.')) ?></p>
    </div></div>
    <section class="wrap max-w-[96rem] scroll-mt-28 pt-16 sm:pt-28 lg:px-10" id="pieces" aria-labelledby="gift-pieces">
        <h2 id="gift-pieces" class="title" data-light><?= e(t($budgets ? 'Choose by budget' : 'Pieces to give')) ?></h2>
        <?php if ($budgets): ?><nav class="mt-6 flex flex-wrap gap-x-7 gap-y-1" aria-label="<?= e(t('Budget')) ?>">
            <?php foreach ([['label' => t('All budgets')], ...$budgets] as $i => $budget): $on = $i === 0 ? $chosen === null : $chosen === $i - 1; ?><a class="tab <?= $on ? 'is-on' : '' ?>" <?= $on ? 'aria-current="true"' : '' ?> href="<?= e(url('gifts', $i ? ['budget' => $i - 1] : [])) ?>#pieces"><?= e($budget['label']) ?></a><?php endforeach; ?>
        </nav><?php endif; ?>
        <?php if ($results['items']): ?>
            <div class="mt-10 grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-3 lg:grid-cols-4 lg:gap-x-5 lg:gap-y-16"><?php foreach ($results['items'] as $product) { echo View::partial('shop/_card', compact('product')); } ?></div>
            <?= View::partial('partials/pagination', ['results' => $results, 'path' => 'gifts', 'query' => ['budget' => $chosen]]) ?>
        <?php else: ?><p class="mt-10 border-y border-line py-16 text-lg"><?= e(t('No piece in stock for this budget right now.')) ?></p><?php endif; ?>
    </section>
    <?php if ($packaging) { echo View::partial('partials/packaging', ['packaging' => $packaging, 'link' => false]); } ?>
</div>
