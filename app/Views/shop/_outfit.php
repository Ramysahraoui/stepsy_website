<?php
/** The pieces that go together, each added to the cart on its own. @var array $pieces @var ?string $look photo of the whole outfit */
?>
<section class="outfit wrap mt-24 max-w-[96rem] scroll-mt-24 sm:mt-40 lg:px-10 <?= $look ? 'has-look' : '' ?>" id="look" aria-labelledby="outfit">
    <?php if ($look): ?><div class="outfit-photo" data-unveil><div data-veil><img src="<?= e(image_url($look)) ?>" alt="<?= e(t('The whole outfit: :pieces', ['pieces' => implode(', ', array_column($pieces, 'name'))])) ?>" loading="lazy"></div></div><?php endif; ?>
    <div class="outfit-pieces">
        <h2 id="outfit" class="title" data-light><?= e(t($look ? 'The look' : 'Complete the outfit')) ?></h2>
        <ul class="mt-6 divide-y divide-line border-y border-line sm:mt-8"><?php foreach ($pieces as $piece): $link = url('product/' . $piece['slug']); $only = count($piece['variants']) === 1; ?>
            <li class="outfit-piece">
                <a href="<?= e($link) ?>" tabindex="-1" aria-hidden="true"><img src="<?= e(image_url($piece['image'], true)) ?>" alt="" width="600" height="750" loading="lazy"></a>
                <div class="min-w-0"><h3 class="text-lg leading-snug font-medium"><a class="hover:text-link" href="<?= e($link) ?>"><?= e($piece['name']) ?></a></h3>
                    <p class="mt-0.5 text-soft"><?= App\Core\View::partial('shop/_price', ['product' => $piece]) ?></p>
                    <?php if ($piece['variants']): ?><form method="post" action="<?= e(url('cart/add')) ?>" class="mt-4 flex flex-wrap gap-2" data-piece-form><?= csrf_field() ?><input type="hidden" name="quantity" value="1">
                        <select class="input min-w-0 basis-full sm:flex-1 sm:basis-0" name="variant_id" required aria-label="<?= e(t('Colour and size of :name', ['name' => $piece['name']])) ?>">
                            <?php if (!$only): ?><option value=""><?= e(t('Colour and size')) ?></option><?php endif; ?>
                            <?php foreach ($piece['variants'] as $variant): ?><option value="<?= (int) $variant['id'] ?>"><?= e(color_name($variant['color']) . ', ' . $variant['size']) ?></option><?php endforeach; ?>
                        </select><button class="btn-quiet flex-1 sm:flex-none" aria-label="<?= e(t('Add :name to the cart', ['name' => $piece['name']])) ?>"><?= e(t('Add')) ?></button></form>
                    <?php else: ?><p class="mt-3"><?= e(t('Sold out for now.')) ?></p><?php endif; ?></div>
            </li>
        <?php endforeach; ?></ul>
    </div>
</section>
