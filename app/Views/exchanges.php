<?php /** @var string $text */ $whatsapp = whatsapp_link(); ?>
<div class="wrap max-w-3xl pt-10 sm:pt-16">
    <h1 class="font-display text-5xl leading-tight sm:text-6xl"><?= e(t('Exchanges')) ?></h1>
    <div class="mt-8 space-y-5 text-lg leading-relaxed"><?php foreach (preg_split('/\R{2,}/', trim($text)) as $paragraph): ?><p><?= nl2br(e($paragraph)) ?></p><?php endforeach; ?></div>
    <p class="mt-10 flex flex-wrap gap-3"><?php if ($whatsapp): ?><a class="btn-quiet" href="<?= e($whatsapp) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'size-5') ?><?= e(t('Write on WhatsApp')) ?></a><?php endif; ?><a class="btn-quiet" href="<?= e(url('contact')) ?>"><?= e(t('Contact us')) ?></a></p>
</div>
