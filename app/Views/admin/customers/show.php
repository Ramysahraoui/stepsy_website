<?php
/** @var string $title @var string $phone @var ?array $account @var array $orders @var array $sizes @var string $note */
use App\Core\View;
$count = static fn (string $status): int => count(array_filter($orders, static fn ($o) => $o['status'] === $status));
$paid = array_sum(array_map(static fn ($o) => $o['status'] === 'Delivered' ? (float) $o['total'] : 0, $orders));
$refused = $count('Refused');
$last = $orders[0] ?? null;
?>
<p class="mb-2"><a class="link" href="<?= e(url('/admin/customers')) ?>"><?= e(t('Customers')) ?></a></p>
<div class="mb-6 flex flex-wrap items-center gap-x-4 gap-y-2"><h1 dir="auto"><?= e($title) ?></h1><a class="link" href="tel:<?= e($phone) ?>"><?= e($phone) ?></a>
    <a class="btn-sm" href="<?= e(whatsapp_link('', $phone)) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'size-4') ?>WhatsApp</a></div>
<?php if ($refused): ?><p class="notice notice-error mb-6"><?= e(t($refused === 1 ? 'This number refused 1 parcel. Call to confirm before you send another.' : 'This number refused :n parcels. Call to confirm before you send another.', ['n' => $refused])) ?></p><?php endif; ?>
<dl class="grid grid-cols-2 gap-px overflow-hidden  border border-line bg-line lg:grid-cols-4">
    <?php foreach ([[t('Orders'), count($orders)], [t('Delivered parcels'), $count('Delivered')], [t('Refused parcels'), $refused], [t('Paid in total'), money($paid)]] as [$label, $value]): ?><div class="bg-panel p-4 sm:p-5"><dt class="text-soft"><?= e($label) ?></dt><dd class="mt-1 font-display text-3xl"><?= e($value) ?></dd></div><?php endforeach; ?>
</dl>
<div class="mt-6 grid gap-6 lg:grid-cols-[3fr_2fr]">
    <section class="panel min-w-0 self-start"><h2 class="panel-title mb-2"><?= e(t('All her orders')) ?></h2>
        <?php if ($orders): ?><?= View::partial('admin/orders/_table', compact('orders')) ?><?php else: ?><p class="text-soft"><?= e(t('No orders yet.')) ?></p><?php endif; ?></section>
    <div class="space-y-6">
        <section class="panel"><?= View::partial('admin/customers/_note', compact('phone', 'note')) ?></section>
        <?php if ($last): ?><section class="panel"><h2 class="panel-title mb-3"><?= e(t('Good to know')) ?></h2>
            <?php if ($sizes): ?><p><?= e(t('Sizes she buys:')) ?> <strong><?= e(implode(', ', array_map(static fn ($size, $n) => "$size ($n)", array_keys($sizes), $sizes))) ?></strong></p><?php endif; ?>
            <p class="mt-2 text-soft"><?= e(t('Last address')) ?></p><address class="not-italic" dir="auto"><?= e($last['address']) ?><br><?= e($last['city']) ?>, <?= e($last['wilaya']) ?></address></section><?php endif; ?>
        <section class="panel"><h2 class="panel-title mb-3"><?= e(t('Account')) ?></h2>
            <?php if ($account): ?><p class="mb-4"><?= e(t('Created on :date.', ['date' => format_date($account['created_at'])])) ?> <?= e(t('If she forgets her password, call her back on this number before giving her a temporary one.')) ?></p>
<?php if (App\Core\Auth::isOwner()): ?><div class="flex flex-wrap gap-2"><form method="post" action="<?= e(url("/admin/customers/{$account['id']}/password")) ?>"><?= csrf_field() ?><button class="btn-sm"><?= e(t('Temporary password')) ?></button></form><?= View::partial('admin/_delete', ['action' => "/admin/customers/{$account['id']}/delete", 'confirm' => t('Delete the account of :name? Her orders are kept.', ['name' => $account['name']])]) ?></div><?php endif; ?>
            <?php else: ?><p class="text-soft"><?= e(t('She orders without an account.')) ?></p><?php endif; ?></section>
    </div>
</div>
