<div class="mb-5 flex items-center justify-between gap-3"><h1 class="text-2xl font-bold">Products</h1><a class="btn-main" href="<?= e(url('/admin/products/new')) ?>">Add product</a></div>
<form class="mb-4 flex max-w-md gap-2" method="get"><input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="Product name" aria-label="Search products"><button class="btn-main">Search</button></form>
<div class="panel"><?php if ($results['items']): ?><div class="relative overflow-x-auto"><table class="table"><thead><tr><th>Product</th><th>Price</th><th>Stock</th><th>Shown in shop</th><th><span class="sr-only">Actions</span></th></tr></thead><tbody>
<?php foreach ($results['items'] as $row): ?><tr>
    <td><a class="flex min-w-52 items-center gap-3 font-semibold hover:text-berry" href="<?= e(url('/admin/products/' . $row['id'])) ?>"><img src="<?= e(image_url($row['image'], true)) ?>" alt="" loading="lazy" class="aspect-4/5 w-11 rounded-md bg-blush object-cover"><?= e($row['name']) ?></a></td>
    <td class="whitespace-nowrap"><?= e(money($row['price'])) ?></td><td><?= (int) $row['stock'] ?></td>
    <td><span class="tag <?= $row['is_published'] ? 'bg-leaf-soft text-leaf' : 'bg-line text-soft' ?>"><?= $row['is_published'] ? 'Published' : 'Hidden' ?></span></td>
    <td><div class="flex justify-end gap-2"><form method="post" action="<?= e(url("/admin/products/{$row['id']}/publish")) ?>"><?= csrf_field() ?><button class="btn-sm"><?= $row['is_published'] ? 'Unpublish' : 'Publish' ?></button></form>
    <?= App\Core\View::partial('admin/_delete', ['action' => "/admin/products/{$row['id']}/delete", 'confirm' => "Delete {$row['name']}? Past orders keep their details."]) ?></div></td></tr>
<?php endforeach; ?></tbody></table></div><?php else: ?><p class="text-soft">No products here yet.</p><?php endif; ?></div>
<?= App\Core\View::partial('partials/pagination', ['results' => $results, 'path' => '/admin/products', 'query' => ['q' => $q]]) ?>
