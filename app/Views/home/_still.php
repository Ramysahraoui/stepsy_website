<?php /** One photo, a few words, one link. @var array{image:string,title:string,label:string,link:string} $still */ ?>
<section class="cover is-still" data-unveil>
    <div class="cover-photo" data-veil><img src="<?= e(image_url($still['image'])) ?>" alt="" loading="lazy"></div>
    <div class="cover-text">
        <?php if ($still['title'] !== ''): ?><h2 class="font-display"><?= e($still['title']) ?></h2><?php endif; ?>
        <a class="btn-quiet cover-button mt-7 after:absolute after:inset-0" href="<?= e(safe_link($still['link'])) ?>"><?= e($still['label']) ?></a>
    </div>
</section>
