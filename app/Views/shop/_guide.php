<?php /** @var array $guide */ use App\Services\Extras; $ask = whatsapp_link(); ?>
<dialog id="size-guide" class="sheet" aria-labelledby="guide-title">
    <div class="flex items-start justify-between gap-4"><h2 id="guide-title" class="font-display text-4xl"><?= e(t('Size guide')) ?></h2><button type="button" class="-me-2 grid size-11 shrink-0 place-items-center" data-close aria-label="<?= e(t('Close')) ?>"><?= icon('close') ?></button></div>
    <p class="mt-1 text-soft"><?= e(t('Your measurements, in centimetres')) ?></p>
    <table class="mt-5 w-full text-center"><thead><tr class="border-b border-line text-soft"><th scope="col" class="py-3 text-start font-normal"><?= e(t('Size')) ?></th><?php foreach (Extras::MEASURES as $label): ?><th scope="col" class="py-3 font-normal"><?= e(t($label)) ?></th><?php endforeach; ?></tr></thead><tbody>
        <?php foreach ($guide as $row): ?><tr class="border-b border-line"><th scope="row" class="py-3.5 text-start text-lg"><?= e($row['size']) ?></th><?php foreach (Extras::MEASURES as $key => $label): ?><td class="py-3.5"><bdi dir="ltr"><?= e($row[$key] ?: '·') ?></bdi></td><?php endforeach; ?></tr><?php endforeach; ?>
    </tbody></table>
    <dl class="mt-6 grid grid-cols-[auto_1fr] gap-x-4 gap-y-2">
        <dt class="text-soft"><?= e(t('Bust')) ?></dt><dd><?= e(t('around the fullest part, tape level')) ?></dd>
        <dt class="text-soft"><?= e(t('Waist')) ?></dt><dd><?= e(t('around the narrowest part')) ?></dd>
        <dt class="text-soft"><?= e(t('Hips')) ?></dt><dd><?= e(t('around the widest part')) ?></dd>
    </dl>
    <p class="mt-6"><?= e(t('Between two sizes?')) ?> <a class="link" href="<?= e($ask ?: url('contact')) ?>" <?= $ask ? 'target="_blank" rel="noopener"' : '' ?>><?= e(t('Send us your measurements')) ?></a></p>
</dialog>
