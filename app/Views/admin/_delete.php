<form method="post" action="<?= e(url($action)) ?>" data-confirm="<?= e($confirm) ?>"><?= csrf_field() ?><button class="btn-sm btn-danger"><?= icon('trash', 'size-4') ?> Delete</button></form>
