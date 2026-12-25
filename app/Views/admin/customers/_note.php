<?php /** @var string $phone @var string $note @var ?int $order go back to this order */ ?>
<form method="post" action="<?= e(url("/admin/customers/$phone/note")) ?>" class="space-y-3"><?= csrf_field() ?><?php if (!empty($order)): ?><input type="hidden" name="order" value="<?= (int) $order ?>"><?php endif; ?>
    <?= field('note', t('Private note'), $note, ['type' => 'textarea', 'maxlength' => 2000, 'rows' => 3, 'dir' => 'auto'], t('Only you see it. It follows this phone number.')) ?>
    <button class="btn-sm"><?= e(t('Save the note')) ?></button></form>
