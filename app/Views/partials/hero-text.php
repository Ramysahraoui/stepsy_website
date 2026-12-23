<h1 class="max-w-3xl font-display text-[2.6rem] leading-[1.08] font-medium sm:text-6xl lg:text-7xl"><?= e($hero['title'] ?? 'Pyjamas for women, men and kids') ?></h1>
<?php if (!empty($hero['subtitle'])): ?><p class="mt-4 max-w-md text-lg leading-relaxed sm:text-xl"><?= e($hero['subtitle']) ?></p><?php endif; ?>
<a class="btn mt-6" href="<?= e(safe_link($hero['button_link'] ?? '/shop')) ?>"><?= e(($hero['button_label'] ?? '') ?: 'Shop pyjamas') ?></a>
