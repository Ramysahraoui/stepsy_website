<?php /** @var array $message */ ?>
<div style="font-family:Arial,sans-serif;color:#3b1f3a;max-width:560px">
<h1 style="font-size:22px"><?= e(t($message['subject'])) ?></h1>
<p><strong><?= e($message['name']) ?></strong><br><?= e($message['phone']) ?><br><?= e($message['email']) ?></p>
<p><?= nl2br(e($message['message'])) ?></p>
<p><a href="<?= e(full_url('/admin/messages')) ?>"><?= e(t('Open messages')) ?></a></p>
</div>
