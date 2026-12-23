<article class="group relative flex gap-5">
    <img src="<?= e(image_url($post['image'], true)) ?>" alt="" loading="lazy" class="aspect-square w-28 shrink-0 self-start rounded-sm bg-tile object-cover sm:w-36">
    <div><h3 class="font-display text-xl leading-snug "><a class="group-hover:text-link after:absolute after:inset-0" href="<?= e(url('journal/' . $post['slug'])) ?>"><?= e($post['title']) ?></a></h3>
        <p class="mt-1.5 text-soft"><?= e($post['excerpt']) ?></p></div>
</article>
