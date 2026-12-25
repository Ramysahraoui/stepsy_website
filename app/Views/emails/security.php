<?php /** @var string $title @var string $address */ ?>
<div style="font-family:Arial,sans-serif;color:#1c0a12;max-width:560px">
<h1 style="font-size:22px"><?= e($title) ?></h1>
<p><?= e(t('Address: :address', ['address' => $address])) ?><br><?= e(date('d/m/Y H:i')) ?></p>
<p><?= e(t('If you do not recognise this, change the password from the dashboard.')) ?></p>
<p><a href="<?= e(full_url('/admin/log')) ?>"><?= e(t('Open the activity log')) ?></a></p>
</div>
