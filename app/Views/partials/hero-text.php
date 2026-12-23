<h1 class="font-display text-[clamp(2.6rem,5.2vw,5rem)] leading-[1.04]"><?= e($hero['title'] ?? t('Pyjamas for women, men and kids')) ?></h1>
<?php if (!empty($hero['subtitle'])): ?><p class="mt-5 max-w-sm text-lg leading-relaxed text-soft"><?= e($hero['subtitle']) ?></p><?php endif; ?>
<a class="btn mt-7" href="<?= e(safe_link($hero['button_link'] ?? '/shop')) ?>"><?= e(($hero['button_label'] ?? '') ?: t('Shop pyjamas')) ?></a>
