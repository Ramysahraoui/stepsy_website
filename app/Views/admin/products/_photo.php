<?php /** One photo in the product form. @var array $image @var list<string> $colors @var string $n field name */ ?>
<li class="photo relative space-y-2" data-photo>
    <div class="relative">
        <img src="<?= e($image['src']) ?>" alt="" class="aspect-4/5 w-full rounded-lg bg-blush object-cover" draggable="false">
        <span class="absolute top-2 start-2 rounded-md bg-ink px-2 py-0.5 text-sm font-semibold text-white" data-cover hidden><?= e(t('Cover')) ?></span>
        <button type="button" class="photo-grip" data-grip data-js-only hidden aria-label="<?= e(t('Move this photo: drag it, or use the arrow keys')) ?>"><?= icon('move', 'size-5') ?></button>
    </div>
    <label class="flex items-center gap-2 text-sm" data-no-js><?= e(t('Position')) ?> <input class="input min-h-10 px-2 py-1" type="number" min="0" name="<?= $n ?>[sort_order]" value="<?= (int) $image['sort_order'] ?>"></label>
    <select class="input min-h-10 px-2 py-1" name="<?= $n ?>[color]" aria-label="<?= e(t('Colour of this image')) ?>">
        <option value=""><?= e(t('Every colour')) ?></option>
        <?php foreach (array_unique(array_filter([...$colors, $image['color']], static fn ($c) => $c !== '')) as $color): ?><option value="<?= e($color) ?>" <?= $color === $image['color'] ? 'selected' : '' ?>><?= e($color) ?></option><?php endforeach; ?>
    </select>
    <div class="flex flex-wrap items-center justify-between gap-x-3">
        <button type="button" class="link min-h-11 text-sm" data-make-cover data-js-only hidden><?= e(t('Make cover')) ?></button>
        <?php if ($image['id']): ?><label class="check gap-2 text-sm"><input type="checkbox" name="<?= $n ?>[delete]" value="1"> <?= e(t('Delete')) ?></label>
        <?php else: ?><button type="button" class="link min-h-11 text-sm" data-drop-photo><?= e(t('Remove')) ?></button><?php endif; ?>
    </div>
</li>
