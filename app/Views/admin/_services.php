<?php
/** @var array $guide @var callable $s setting value */
use App\Core\Session; use App\Services\Extras;
$sent = old('services_form') === '1'; // this form came back with an error, not the other one
$ready = Extras::installed();
?>
<form method="post" action="<?= e(url('/admin/settings/services')) ?>" class="panel mt-6 space-y-5" id="services"><?= csrf_field() ?><input type="hidden" name="services_form" value="1"><h2 class="panel-title"><?= e(t('Service')) ?></h2>
    <p class="hint"><?= e(t('Each of these appears in the shop only once you fill it in.')) ?></p>
    <?php if (!$ready): ?><p class="notice notice-info"><?= e(t('Gift wrapping and discreet parcels need one database update first: import database/upgrade-service.sql in phpMyAdmin.')) ?></p><?php endif; ?>
    <div class="grid gap-5 sm:grid-cols-2"><?= field('whatsapp_number', t('WhatsApp number'), $s('whatsapp_number'), ['type' => 'tel', 'maxlength' => 30, 'placeholder' => '0550 12 34 56'], t('Adds a WhatsApp button on products, in the menu and on the contact page.')) ?>
    <?= field('gift_price', t('Gift wrapping price, in DA'), $s('gift_price'), ['inputmode' => 'decimal', 'maxlength' => 10], t('Empty: not offered. 0: free. You copy her message by hand onto the card.')) ?></div>
    <div><label class="check"><input type="checkbox" name="discreet_parcel" value="1" <?= ($sent ? old('discreet_parcel') : $s('discreet_parcel')) ? 'checked' : '' ?>> <?= e(t('Offer a discreet parcel')) ?></label><p class="hint"><?= e(t('She can ask for a parcel with no shop name and no mention of what is inside. Tick it only if your delivery company accepts that.')) ?></p></div>
    <?= field('exchange_policy', t('Exchange rules'), $s('exchange_policy'), ['type' => 'textarea', 'rows' => 6, 'maxlength' => 4000], t('How many days, which pieces, who pays the return. Your words are shown as they are, on their own page.')) ?>
    <?= App\Core\View::partial('admin/_translations', ['columns' => ['exchange_policy' => ['Exchange rules', 4000]], 'value' => static fn ($c, $l) => $s("{$c}_$l")]) ?>
    <fieldset class="border-t border-line pt-5"><legend class="float-left w-full text-lg font-bold"><?= e(t('Size guide, in centimetres')) ?></legend>
        <p class="hint clear-both"><?= e(t('Measurements of the woman, not of the garment. Write 84-88 or 86. A size left empty is not shown.')) ?></p>
        <?= field_error('guide') ?>
        <div class="mt-3 overflow-x-auto"><table class="w-full max-w-2xl"><thead><tr class="text-left text-sm text-soft"><th class="pb-1 font-semibold"><?= e(t('Size')) ?></th><?php foreach (Extras::MEASURES as $label): ?><th class="pb-1 font-semibold"><?= e(t($label)) ?></th><?php endforeach; ?></tr></thead><tbody>
            <?php foreach ($sent && is_array(old('guide')) ? old('guide') : $guide as $i => $row): $row = is_array($row) ? $row : []; ?><tr><?php foreach (['size' => 'Size'] + Extras::MEASURES as $key => $label): ?><td class="py-1 pr-2"><input class="input min-h-10 min-w-20 px-3 py-1.5" name="guide[<?= (int) $i ?>][<?= $key ?>]" value="<?= e(is_string($row[$key] ?? '') ? $row[$key] ?? '' : '') ?>" maxlength="20" aria-label="<?= e(t($label) . ($key !== 'size' && !empty($row['size']) && is_string($row['size']) ? ', ' . $row['size'] : '')) ?>"></td><?php endforeach; ?></tr><?php endforeach; ?>
        </tbody></table></div>
    </fieldset>
    <button class="btn-main"><?= e(t('Save service')) ?></button></form>
