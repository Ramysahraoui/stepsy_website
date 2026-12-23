<?php /** @var array $results @var string $path @var array $query */
if ($results['pages'] > 1):
    $link = static fn (int $p) => url($path, array_filter($query, static fn ($v) => $v !== '' && $v !== null) + ($p > 1 ? ['page' => $p] : [])); ?>
<nav class="mt-10 flex items-center justify-center gap-4" aria-label="Pages">
    <?php if ($results['page'] > 1): ?><a class="chip" rel="prev" href="<?= e($link($results['page'] - 1)) ?>">Previous</a><?php endif; ?>
    <span class="text-soft">Page <?= $results['page'] ?> of <?= $results['pages'] ?></span>
    <?php if ($results['page'] < $results['pages']): ?><a class="chip" rel="next" href="<?= e($link($results['page'] + 1)) ?>">Next</a><?php endif; ?>
</nav>
<?php endif; ?>
