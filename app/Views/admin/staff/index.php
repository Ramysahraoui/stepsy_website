<?php
/** @var array $team */
use App\Core\Session;
use App\Models\User;
$new = Session::flashed('staff_password');
?>
<div class="mb-2 flex flex-wrap items-center justify-between gap-3"><h1><?= e(t('Staff')) ?></h1><a class="btn-main" href="<?= e(url('/admin/staff/new')) ?>"><?= e(t('Add someone')) ?></a></div>
<p class="mb-8 max-w-2xl text-soft"><?= e(t('Each person has their own sign-in and only opens what you choose. Settings, staff and the activity log stay yours alone.')) ?></p>
<?php if ($new): ?><section class="panel mb-8 border-ink" role="status"><h2 class="panel-title"><?= e(t('Give this to :name', ['name' => $new['name']])) ?></h2>
    <p class="mt-1 text-soft"><?= e(t('The password is shown only now. It has to be changed at the first sign-in.')) ?></p>
    <dl class="mt-4 grid gap-x-8 gap-y-3 sm:grid-cols-[auto_1fr]"><dt class="text-soft"><?= e(t('Address')) ?></dt><dd class="break-all"><?= e(full_url('/admin')) ?></dd><dt class="text-soft"><?= e(t('Email')) ?></dt><dd class="break-all"><?= e($new['email']) ?></dd><dt class="text-soft"><?= e(t('Temporary password')) ?></dt><dd class="text-2xl font-semibold tracking-wide" data-temporary><?= e($new['password']) ?></dd></dl></section><?php endif; ?>
<ul class="grid gap-4 md:grid-cols-2"><?php foreach ($team as $person): $owner = $person['role'] === 'admin'; ?>
    <li class="panel relative <?= $owner || $person['is_active'] ? '' : 'opacity-60' ?> <?= $owner ? '' : 'hover:border-soft' ?>">
        <div class="flex items-baseline justify-between gap-3"><h2 class="panel-title"><?php if ($owner): ?><?= e($person['name']) ?><?php else: ?><a class="after:absolute after:inset-0" href="<?= e(url("/admin/staff/{$person['id']}")) ?>"><?= e($person['name']) ?></a><?php endif; ?></h2>
            <?php if ($owner): ?><span class="tag bg-ink text-black"><?= e(t('Owner')) ?></span><?php elseif (!$person['is_active']): ?><span class="tag bg-line text-soft"><?= e(t('Paused')) ?></span><?php elseif ($person['must_change_password']): ?><span class="tag bg-glow"><?= e(t('Has not chosen a password yet')) ?></span><?php endif; ?></div>
        <p class="mt-1 break-all text-soft"><?= e($person['email']) ?></p>
        <p class="mt-4"><?= e($owner ? t('Opens everything') : implode(', ', array_map(static fn ($area) => t(User::AREAS[$area][0]), User::areas($person)))) ?></p>
        <p class="mt-1 text-sm text-soft"><?= e($person['last_login_at'] ? t('Last sign-in: :when', ['when' => time_ago($person['last_login_at'])]) : t('Never signed in')) ?></p></li>
<?php endforeach; ?></ul>
<?php if (count($team) === 1): ?><p class="mt-8 text-soft"><?= e(t('You are alone in here for now.')) ?></p><?php endif; ?>
