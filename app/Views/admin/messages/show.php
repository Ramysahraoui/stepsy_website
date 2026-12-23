<h1 class="mb-6 text-2xl font-bold"><?= e(t($message['subject'])) ?></h1>
<div class="panel max-w-2xl"><p class="font-semibold"><?= e($message['name']) ?></p><p class="text-soft"><?= e(format_date($message['created_at'], 'd/m/Y H:i')) ?></p>
    <p class="mt-5 leading-relaxed break-words"><?= nl2br(e($message['message'])) ?></p>
    <div class="mt-6 flex flex-wrap gap-2"><a class="btn-main" href="tel:<?= e($message['phone']) ?>"><?= e(t('Call :phone', ['phone' => $message['phone']])) ?></a><?php if ($message['email']): ?><a class="btn-sm min-h-11" href="mailto:<?= e($message['email']) ?>?subject=<?= e(rawurlencode('Re: ' . t($message['subject']))) ?>"><?= e(t('Reply by email')) ?></a><?php endif; ?>
    <?= App\Core\View::partial('admin/_delete', ['action' => "/admin/messages/{$message['id']}/delete", 'confirm' => t('Delete this message?')]) ?></div></div>
<p class="mt-5"><a class="link" href="<?= e(url('/admin/messages')) ?>"><?= e(t('All messages')) ?></a></p>
