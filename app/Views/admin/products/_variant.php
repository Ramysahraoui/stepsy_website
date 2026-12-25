<?php /** @var int|string $i @var array $row */ $value = static fn (string $k, $d = '') => e(is_scalar($row[$k] ?? null) ? $row[$k] : $d); ?>
<tr data-variant>
    <td><input type="hidden" name="variants[<?= $i ?>][id]" value="<?= $value('id') ?>"><input type="hidden" name="variants[<?= $i ?>][stock_was]" value="<?= $value('stock_was', $value('id') ? $value('stock', 0) : 0) ?>">
        <div class="flex items-center gap-2"><input type="color" class="h-11 w-12 shrink-0 rounded-sm border-2 border-line bg-panel p-1" name="variants[<?= $i ?>][color_hex]" value="<?= $value('color_hex', '#f7c9d4') ?>" aria-label="<?= e(t('Swatch')) ?>"><input class="input min-w-28" name="variants[<?= $i ?>][color]" value="<?= $value('color') ?>" maxlength="40" list="colors" aria-label="<?= e(t('Colour')) ?>" placeholder="Rose"></div></td>
    <td><input class="input min-w-20" name="variants[<?= $i ?>][size]" value="<?= $value('size') ?>" maxlength="20" aria-label="<?= e(t('Size')) ?>" placeholder="M"></td>
    <td><input class="input min-w-20" type="number" min="0" max="999999" name="variants[<?= $i ?>][stock]" value="<?= $value('stock', 0) ?>" aria-label="<?= e(t('Stock')) ?>"></td>
    <td><button type="button" class="grid size-11 place-items-center text-soft hover:text-alarm" data-remove-row aria-label="<?= e(t('Remove this option')) ?>"><?= icon('close', 'size-5') ?></button></td>
</tr>
