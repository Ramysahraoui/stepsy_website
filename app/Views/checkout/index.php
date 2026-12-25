<?php /** @var ?array $account @var array $known details from the last order @var array $cart @var array $wilayas @var float $freeFrom @var ?float $giftPrice @var bool $discreet @var ?array $promo @var string $promoError @var bool $promoOpen */ use App\Models\PromoCode; $free = $freeFrom > 0 && $cart['subtotal'] >= $freeFrom; ?>
<div class="wrap max-w-5xl pt-8 sm:pt-12">
    <h1 class="mb-6 font-display text-4xl "><?= e(t('Where should we deliver?')) ?></h1>
    <?= App\Core\View::partial('partials/flash') ?>
    <?php if (!$account): ?><p class="mb-6 text-soft"><?= e(t('Already have an account?')) ?> <a class="link" href="<?= e(url('account', ['next' => 'checkout'])) ?>"><?= e(t('Sign in')) ?></a></p><?php endif; ?>
    <form method="post" action="<?= e(url('checkout')) ?>" class="grid gap-10 lg:grid-cols-[1fr_22rem]" data-checkout data-subtotal="<?= e($cart['subtotal']) ?>" data-promo="<?= e($promo['kind'] ?? '') ?>" data-discount="<?= e($promo ? PromoCode::discount($promo, $cart['subtotal'], 0) : 0) ?>" data-submit-once>
        <?= csrf_field() ?>
        <button class="sr-only" tabindex="-1" aria-hidden="true"></button><?php /* what the Enter key presses: the order, not the promo code */ ?>
        <input type="hidden" name="subtotal" value="<?= e($cart['subtotal']) ?>">
        <div class="space-y-5">
            <?= field('customer_name', t('Full name'), $known['customer_name'] ?? '', ['required' => true, 'maxlength' => 120, 'autocomplete' => 'name']) ?>
            <?= field('phone', t('Phone'), $known['phone'] ?? '', ['type' => 'tel', 'dir' => 'ltr', 'required' => true, 'maxlength' => 30, 'autocomplete' => 'tel', 'placeholder' => '0550 12 34 56'], t('We call this number to confirm your order.')) ?>
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="field"><label for="wilaya"><?= e(t('Wilaya')) ?></label>
                    <select class="input" id="wilaya" name="wilaya" required<?= invalid('wilaya') ?>>
                        <option value=""><?= e(t('Choose…')) ?></option>
                        <?php foreach ($wilayas as $wilaya): ?><option value="<?= (int) $wilaya['code'] ?>" data-fee="<?= $free ? 0 : e($wilaya['delivery_fee']) ?>" <?= (App\Core\Session::hasOld() ? (string) old('wilaya') === (string) $wilaya['code'] : ($known['wilaya'] ?? '') === $wilaya['name']) ? 'selected' : '' ?>><?= sprintf('%02d', $wilaya['code']) ?> <?= e(wilaya_name($wilaya['name'])) ?></option><?php endforeach; ?>
                    </select><?= field_error('wilaya') ?></div>
                <?= field('city', t('City or commune'), $known['city'] ?? '', ['required' => true, 'maxlength' => 80, 'autocomplete' => 'address-level2']) ?>
            </div>
            <?= field('address', t('Address'), $known['address'] ?? '', ['required' => true, 'maxlength' => 255, 'autocomplete' => 'street-address', 'placeholder' => t('Street, building, floor')]) ?>
            <?= field('notes', t('Delivery notes'), '', ['type' => 'textarea', 'maxlength' => 500, 'placeholder' => t('A landmark, or the best time to call')]) ?>
            <?php if ($giftPrice !== null || $discreet): ?><fieldset class="border-t border-line pt-6"><legend class="float-start w-full font-display text-2xl"><?= e(t('How we prepare it')) ?></legend>
                <?php if ($giftPrice !== null): ?><div class="extra clear-both pt-3"><input type="hidden" name="gift_price" value="<?= e($giftPrice) ?>">
                    <label class="check"><input type="checkbox" name="gift_wrap" value="1" data-gift="<?= e($giftPrice) ?>" <?= old('gift_wrap') === '1' ? 'checked' : '' ?>> <span><?= e(t('Wrap it as a gift')) ?> <span class="text-soft">(<?= e($giftPrice > 0 ? '+' . money($giftPrice) : t('Free')) ?>)</span></span></label>
                    <div class="extra-more"><?= field('gift_message', t('Message on the card'), '', ['type' => 'textarea', 'maxlength' => 300], t('We copy it by hand.')) ?></div></div><?php endif; ?>
                <?php if ($discreet): ?><label class="check clear-both py-2"><input type="checkbox" name="discreet" value="1" <?= old('discreet') === '1' ? 'checked' : '' ?>> <span><?= e(t('Discreet parcel')) ?> <span class="text-soft"><?= e(t('Nothing outside says what is inside.')) ?></span></span></label><?php endif; ?>
            </fieldset><?php endif; ?>
            <div class="absolute start-[-9999px]" aria-hidden="true"><label><?= e(t('Leave empty')) ?> <input name="website" tabindex="-1" autocomplete="off"></label></div>
        </div>
        <aside id="summary" class="self-start rounded-sm bg-blush p-6">
            <h2 class="text-lg font-bold"><?= e(t('Your order')) ?></h2>
            <ul class="mt-3 space-y-2">
                <?php foreach ($cart['lines'] as $line): ?><li class="flex justify-between gap-4"><span><?= $line['quantity'] ?> × <?= e($line['name']) ?><span class="block text-sm"><?= e(color_name($line['color']) . t(',') . ' ' . $line['size']) ?></span></span><span class="whitespace-nowrap"><?= e(money($line['line_total'])) ?></span></li><?php endforeach; ?>
            </ul>
            <dl class="mt-4 space-y-1.5 border-t border-line pt-4">
                <div class="flex justify-between"><dt><?= e(t('Subtotal')) ?></dt><dd><?= e(money($cart['subtotal'])) ?></dd></div>
                <div class="flex justify-between"><dt><?= e(t('Delivery')) ?></dt><dd data-delivery><?= e($free ? t('Free') : t('Choose a wilaya')) ?></dd></div>
                <?php if ($giftPrice !== null): ?><div class="flex justify-between" data-gift-line hidden><dt><?= e(t('Gift wrapping')) ?></dt><dd><?= e($giftPrice > 0 ? money($giftPrice) : t('Free')) ?></dd></div><?php endif; ?>
                <?php if ($promo): ?><div class="flex justify-between"><dt><?= e(t('Code :code', ['code' => $promo['code']])) ?></dt><dd data-discount-line><?= $promo['kind'] === 'delivery' ? e(t('Free delivery')) : e(money(-PromoCode::discount($promo, $cart['subtotal'], 0))) ?></dd></div><?php endif; ?>
                <div class="flex justify-between text-xl font-bold"><dt><?= e(t('Total')) ?></dt><dd data-total aria-live="polite"><?= e(money($cart['subtotal'] - ($promo ? PromoCode::discount($promo, $cart['subtotal'], 0) : 0))) ?></dd></div>
            </dl>
            <?php if ($promo): ?><input type="hidden" name="promo_terms" value="<?= e(PromoCode::terms($promo)) ?>"><button class="mt-1 min-h-11 text-soft underline underline-offset-4 hover:text-ink" formaction="<?= e(url('checkout/promo')) ?>" formnovalidate><?= e(t('Remove the code')) ?></button>
            <?php elseif ($promoOpen): $error = App\Core\Session::error('promo_code') ?? $promoError; ?><details class="waiting mt-3" <?= $error ? 'open' : '' ?>><summary class="link inline-block py-2"><?= e(t('I have a promo code')) ?></summary>
                <div class="mt-2 flex gap-2"><input class="input min-w-0 uppercase placeholder:normal-case" name="promo_code" value="<?= e(old('promo_code')) ?>" dir="ltr" maxlength="30" autocomplete="off" autocapitalize="characters" aria-label="<?= e(t('Promo code')) ?>" <?= $error ? 'aria-invalid="true" aria-describedby="promo-error"' : '' ?>><button class="btn-quiet shrink-0 px-4" formaction="<?= e(url('checkout/promo')) ?>" formnovalidate><?= e(t('Apply')) ?></button></div>
                <?php if ($error): ?><p class="field-error mt-2" id="promo-error" role="alert"><?= e($error) ?></p><?php endif; ?></details><?php endif; ?>
            <p class="mt-4"><?= e(t('You pay in cash when the parcel arrives.')) ?></p>
            <?php if (App\Models\Setting::translated('exchange_policy') !== ''): ?><p class="mt-2"><a class="link" href="<?= e(url('exchanges')) ?>" target="_blank"><?= e(t('Exchange rules')) ?></a></p><?php endif; ?>
            <button class="btn btn-jewel mt-5 w-full"><?= e(t('Place order')) ?></button>
        </aside>
    </form>
</div>
