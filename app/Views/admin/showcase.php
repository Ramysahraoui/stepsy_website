<?php
use App\Core\View; use App\Models\Setting; use App\Services\Extras; use App\Services\Showcase;
$s = static fn (string $k) => Setting::get($k);
$photo = static fn (string $name, string $label, string $hint) => View::partial('admin/_image', ['row' => [$name => Setting::get($name)], 'name' => $name, 'label' => $label, 'hint' => $hint]);
$texts = static fn (string ...$names) => View::partial('admin/_translations', ['columns' => array_intersect_key(Showcase::TEXTS, array_flip($names)), 'value' => static fn ($c, $l) => Setting::get("{$c}_$l")]);
?>
<h1 class="mb-2"><?= e(t('Homepage and gifts')) ?></h1>
<p class="hint mb-6"><?= e(t('Nothing here shows in the shop until its photo is added or its box is ticked.')) ?></p>
<form method="post" enctype="multipart/form-data" action="<?= e(url('/admin/showcase')) ?>" class="space-y-6" data-submit-once><?= csrf_field() ?>
<section class="panel space-y-5"><div><h2 class="panel-title"><?= e(t('Full-screen photo under the sign')) ?></h2><p class="hint mt-1"><?= e(t('The first thing seen when going down the homepage: folded pyjamas, a few words, one link.')) ?></p></div>
    <?= $photo('still_image', t('Photo'), t('Folded pyjamas, seen from close, at least 2000 pixels wide. Leave a dark or quiet area at the bottom for the words.')) ?>
    <div class="grid gap-5 sm:grid-cols-3"><?= field('still_title', t('Title on the photo'), $s('still_title'), ['maxlength' => 60]) ?><?= field('still_label', t('Words of the link'), $s('still_label'), ['maxlength' => 40, 'placeholder' => t('Shop pyjamas')]) ?><?= field('still_link', t('Where it leads'), $s('still_link'), ['maxlength' => 255, 'placeholder' => '/shop']) ?></div>
    <?= $texts('still_title', 'still_label') ?>
</section>
<section class="panel space-y-5"><h2 class="panel-title"><?= e(t('Gift page')) ?></h2>
    <div><label class="check"><input type="checkbox" name="gift_page" value="1" <?= (App\Core\Session::hasOld() ? old('gift_page') : $s('gift_page')) ? 'checked' : '' ?>> <?= e(t('Show the “Gifts” page')) ?></label><p class="hint"><?= e(t('It joins the menu and lists the pieces in stock, from the lowest price up.')) ?><?php if (Showcase::giftPage()): ?> <a class="link" target="_blank" href="<?= e(url('gifts')) ?>"><?= e(t('See it in the shop')) ?></a><?php endif; ?></p></div>
    <?= $photo('gift_image', t('Photo'), t('A wrapped parcel, a ribbon, a card. At least 2000 pixels wide.')) ?>
    <?= field('gift_budgets', t('Budgets, in DA'), $s('gift_budgets'), ['maxlength' => 80, 'inputmode' => 'text'], t('Amounts separated by commas. Two amounts make three choices: up to the first, between the two, over the second. Empty: no choice by budget.')) ?>
    <?= field('gift_text', t('Text of the gift page'), $s('gift_text'), ['type' => 'textarea', 'rows' => 4, 'maxlength' => 1200]) ?>
    <?= $texts('gift_text') ?>
</section>
<section class="panel space-y-5"><div><h2 class="panel-title"><?= e(t('How your parcels leave')) ?></h2><p class="hint mt-1"><?= e(t('These photos show on the homepage and on the gift page, each with the service it illustrates.')) ?></p></div>
    <div class="grid gap-5 sm:grid-cols-2">
        <div><?= $photo('wrap_image', t('Photo of the gift wrapping'), t('The paper, the ribbon and the card, as she will receive them.')) ?><?php if (Extras::giftPrice() === null): ?><p class="hint mt-2"><?= e(t('Shows once gift wrapping has a price, in Settings, Service.')) ?></p><?php endif; ?></div>
        <div><?= $photo('parcel_image', t('Photo of the discreet parcel'), t('Closed, as the delivery person carries it.')) ?><?php if (!Extras::discreet()): ?><p class="hint mt-2"><?= e(t('Shows once the discreet parcel is offered, in Settings, Service.')) ?></p><?php endif; ?></div>
    </div>
</section>
<div class="sticky bottom-0 -mx-4 border-t border-line bg-sheet px-4 py-3 sm:mx-0 sm:px-0"><button class="btn-main"><?= e(t('Save')) ?></button></div>
</form>
