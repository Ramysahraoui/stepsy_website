<?php $tone = ['Pending' => 'bg-lamp/60', 'Confirmed' => 'bg-sky', 'Shipped' => 'bg-rose', 'Delivered' => 'bg-leaf-soft text-leaf', 'Cancelled' => 'bg-line text-soft', 'Refused' => 'bg-alarm-soft text-alarm'][$status]; ?>
<span class="tag <?= $tone ?>"><?= e(t($status)) ?></span>
