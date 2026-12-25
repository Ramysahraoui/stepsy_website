<?php
/** "Tell me when it is back". @var array $soldOut sold-out variants @var bool $open */
use App\Core\Session;
$account = App\Core\CustomerAuth::user();
$chosen = (int) old('variant_id', 0);
?>
<details id="waiting" class="waiting mt-6" <?= $open || Session::error('phone') ? 'open' : '' ?>>
    <summary class="link inline-block py-2"><?= e(t('Your size is sold out? We tell you when it is back')) ?></summary>
    <form method="post" action="<?= e(url('waiting')) ?>" class="mt-4 space-y-4 border border-line p-5" data-submit-once>
        <?= csrf_field() ?>
        <div class="field"><label for="waiting-variant"><?= e(t('Colour and size')) ?></label><select class="input" id="waiting-variant" name="variant_id"><?php foreach ($soldOut as $variant): ?><option value="<?= (int) $variant['id'] ?>" <?= $chosen === (int) $variant['id'] ? 'selected' : '' ?>><?= e(color_name($variant['color']) . t(',') . ' ' . $variant['size']) ?></option><?php endforeach; ?></select></div>
        <?= field('phone', t('Phone'), $account['phone'] ?? '', ['type' => 'tel', 'dir' => 'ltr', 'required' => true, 'maxlength' => 30, 'autocomplete' => 'tel', 'placeholder' => '0550 12 34 56'], t('Used once, for this size, then erased.')) ?>
        <div class="absolute start-[-9999px]" aria-hidden="true"><label><?= e(t('Leave empty')) ?> <input name="website" tabindex="-1" autocomplete="off"></label></div>
        <button class="btn-quiet w-full"><?= e(t('Tell me when it is back')) ?></button>
    </form>
</details>
