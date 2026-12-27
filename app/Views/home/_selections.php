<?php /** The other collections: large names. Computers show the photo of the one pointed at, phones a small one beside each name. @var array $selections */ ?>
<section class="picks wrap max-w-[96rem] pt-24 sm:pt-40 lg:px-10" aria-labelledby="picks">
    <h2 id="picks" class="title" data-light><?= e(t('Selections')) ?></h2>
    <ul class="mt-8 sm:mt-12">
        <?php foreach ($selections as $item): ?><li>
            <div class="picks-name"><h3 class="font-display"><a href="<?= e(url('collections/' . $item['slug'])) ?>"><?= e($item['name']) ?></a></h3>
            <?php if ($item['tagline'] !== ''): ?><p class="mt-2 text-soft sm:text-lg"><?= e($item['tagline']) ?></p><?php endif; ?></div>
            <img src="<?= e($item['image'] ? image_url($item['image'], true) : asset('collections/satin-midnight.webp')) ?>" alt="" loading="lazy">
        </li><?php endforeach; ?>
    </ul>
</section>
