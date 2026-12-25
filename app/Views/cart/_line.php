<?php /** @var array $line */ $lineId = (int) $line['variant_id']; ?>
<li class="flex gap-4 py-5" data-line="<?= $lineId ?>">
    <img src="<?= e(image_url($line['image'], true)) ?>" alt="" class="aspect-4/5 w-24 shrink-0 self-start bg-tile object-cover">
    <div class="min-w-0 flex-1">
        <div class="flex flex-wrap justify-between gap-x-4">
            <h2 class="font-semibold"><a class="hover:text-link" href="<?= e(url('product/' . $line['slug'])) ?>"><?= e($line['name']) ?></a></h2>
            <p class="font-semibold"><?= e(money($line['line_total'])) ?></p>
        </div>
        <p class="text-soft"><?= e(color_name($line['color']) . t(',') . ' ' . t('size :size', ['size' => $line['size']])) ?></p>
        <div class="mt-3 flex items-center gap-2">
            <form method="post" action="<?= e(url('cart/update')) ?>" class="flex items-center gap-2" data-autosubmit><?= csrf_field() ?><input type="hidden" name="variant_id" value="<?= $lineId ?>">
                <label class="sr-only" for="qty-<?= $lineId ?>"><?= e(t('Quantity of :name', ['name' => $line['name']])) ?></label>
                <select class="input w-20" id="qty-<?= $lineId ?>" name="quantity"><?php for ($n = 1, $max = min(10, (int) $line['stock']); $n <= $max; $n++): ?><option <?= $n === $line['quantity'] ? 'selected' : '' ?>><?= $n ?></option><?php endfor; ?></select>
                <?php if (empty($inBag)): ?><button class="btn-sm" data-no-js><?= e(t('Update')) ?></button><?php endif; ?>
            </form>
            <form method="post" action="<?= e(url('cart/update')) ?>"><?= csrf_field() ?><input type="hidden" name="variant_id" value="<?= $lineId ?>"><input type="hidden" name="quantity" value="0">
                <button class="min-h-11 px-2 text-soft underline underline-offset-4 hover:text-link" aria-label="<?= e(t('Remove :name', ['name' => $line['name']])) ?>"><?= e(t('Remove')) ?></button></form>
        </div>
    </div>
</li>
