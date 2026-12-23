<div class="wrap pt-8 sm:pt-12">
    <h1 class="mb-8 font-display text-4xl  sm:text-5xl"><?= e(t('Journal')) ?></h1>
    <?php if ($articles): ?><div class="grid gap-10 md:grid-cols-2"><?php foreach ($articles as $post) { echo App\Core\View::partial('journal/_card', compact('post')); } ?></div>
    <?php else: ?><p class="text-soft"><?= e(t('No articles yet.')) ?></p><?php endif; ?>
</div>
