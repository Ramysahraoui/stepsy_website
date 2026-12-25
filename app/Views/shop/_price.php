<?php /** A lower price is stated, not shouted: the new one, then the old one crossed out. @var array $product */ ?>
<span class="text-ink"><?= e(money($product['price'])) ?></span><?php if ($product['compare_at_price']): ?> <s class="ms-2 text-[.9em] text-soft decoration-1"><span class="sr-only"><?= e(t('Before:')) ?> </span><?= e(money($product['compare_at_price'])) ?></s><?php endif; ?>
