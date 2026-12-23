<?php $tone = ['Pending' => 'bg-lamp/60', 'Confirmed' => 'bg-sky', 'Shipped' => 'bg-rose', 'Delivered' => 'bg-leaf-soft text-leaf', 'Cancelled' => 'bg-line text-soft'][$status]; ?>
<span class="tag <?= $tone ?>"><?= e(t($status)) ?></span>
