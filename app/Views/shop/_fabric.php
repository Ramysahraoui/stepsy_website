<?php /** The cloth from close up, what it is and how to look after it. @var array $product */ $photo = $product['fabric_image'] ?? null; ?>
<section class="fabric mt-24 sm:mt-40 <?= $photo ? '' : 'is-text' ?>" aria-labelledby="fabric" data-unveil>
    <?php if ($photo): ?><div class="fabric-photo" data-veil><img src="<?= e(image_url($photo)) ?>" alt="<?= e(t('The fabric of :name, close up', ['name' => $product['name']])) ?>" loading="lazy"></div><?php endif; ?>
    <div class="fabric-text">
        <h2 id="fabric" class="title" data-light><?= e(t('The fabric')) ?></h2>
        <?php if ($product['fabric'] !== ''): ?><p class="mt-6 font-display text-2xl sm:text-3xl"><?= e($product['fabric']) ?></p><?php endif; ?>
        <?php if (trim($product['fabric_note']) !== ''): ?><div class="mt-5 max-w-prose space-y-4 text-lg leading-relaxed text-soft"><?php foreach (preg_split('/\R{2,}/', trim($product['fabric_note'])) as $paragraph): ?><p><?= nl2br(e($paragraph)) ?></p><?php endforeach; ?></div><?php endif; ?>
        <?php if ($product['care'] !== ''): ?><div class="mt-8 max-w-prose border-t border-line pt-5"><h3 class="font-medium"><?= e(t('Care')) ?></h3><p class="mt-1 text-soft"><?= e($product['care']) ?></p></div><?php endif; ?>
    </div>
</section>
