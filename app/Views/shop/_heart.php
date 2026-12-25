<?php /** Heart: keeps a piece in the favourites. @var array $product @var ?bool $label with words beside it */ $on = App\Services\Wishlist::has((int) $product['id']); ?>
<form method="post" action="<?= e(url('wishlist')) ?>" class="heart-form" data-heart><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
    <button class="heart <?= empty($label) ? '' : 'gap-3' ?>" aria-pressed="<?= $on ? 'true' : 'false' ?>" <?php if (empty($label)): ?>aria-label="<?= e(t('Keep :name in your favourites', ['name' => $product['name']])) ?>"<?php endif; ?>><?= icon('heart') ?><?php if (!empty($label)): ?><span><?= e(t('Favourite')) ?></span><?php endif; ?></button>
</form>
