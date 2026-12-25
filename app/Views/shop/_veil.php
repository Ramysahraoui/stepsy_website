<?php /** Button that uncovers, or covers again, the private photos. @var bool $show @var string $class */ ?>
<form method="post" action="<?= e(url('private')) ?>" data-lift><?= csrf_field() ?><input type="hidden" name="show" value="<?= $show ? 1 : 0 ?>"><button class="<?= e($class) ?>"><?= e(t($show ? 'See the photos' : 'Cover the photos again')) ?></button></form>
