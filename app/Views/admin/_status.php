<?php $tone = ['Pending' => 'bg-berry text-white', 'Confirmed' => 'bg-ink text-black', 'Shipped' => 'bg-sky', 'Delivered' => 'bg-leaf-soft text-leaf', 'Cancelled' => 'bg-line text-soft', 'Refused' => 'bg-alarm-soft text-alarm'][$status]; ?>
<span class="tag <?= $tone ?>"><?= e(t($status)) ?></span>
