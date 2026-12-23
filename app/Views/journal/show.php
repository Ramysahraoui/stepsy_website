<article class="wrap max-w-3xl pt-8 sm:pt-12">
    <h1 class="font-display text-4xl leading-tight font-medium sm:text-5xl"><?= e($post['title']) ?></h1>
    <p class="mt-3 text-soft"><time datetime="<?= e(substr($post['published_at'], 0, 10)) ?>"><?= e(format_date($post['published_at'], 'j F Y')) ?></time></p>
    <?php if ($post['image']): ?><img src="<?= e(image_url($post['image'])) ?>" alt="" class="mt-8 max-h-[28rem] w-full rounded-t-[4rem] rounded-b-xl bg-blush object-cover"><?php endif; ?>
    <div class="mt-8 max-w-prose space-y-5 text-lg leading-relaxed"><?php foreach (preg_split('/\R{2,}/', $post['body']) as $paragraph): ?><p><?= nl2br(e($paragraph)) ?></p><?php endforeach; ?></div>
    <p class="mt-10"><a class="link" href="<?= e(url('journal')) ?>">All articles</a></p>
</article>
