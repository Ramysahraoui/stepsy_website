<h1 class="mb-5 text-2xl font-bold">Messages</h1>
<div class="panel"><?php if ($results['items']): ?><ul class="divide-y divide-line"><?php foreach ($results['items'] as $message): ?>
    <li class="relative -mx-2 rounded-lg px-2 py-3 hover:bg-blush"><div class="flex justify-between gap-3"><a class="after:absolute after:inset-0 <?= $message['is_read'] ? '' : 'font-bold' ?>" href="<?= e(url('/admin/messages/' . $message['id'])) ?>"><?= e($message['name']) ?>: <?= e($message['subject']) ?><?= $message['is_read'] ? '' : ' <span class="tag bg-lamp/60">New</span>' ?></a><span class="text-sm whitespace-nowrap text-soft"><?= e(time_ago($message['created_at'])) ?></span></div>
    <p class="truncate text-soft"><?= e($message['message']) ?></p></li><?php endforeach; ?></ul><?php else: ?><p class="text-soft">No messages yet.</p><?php endif; ?></div>
<?= App\Core\View::partial('partials/pagination', ['results' => $results, 'path' => '/admin/messages', 'query' => []]) ?>
