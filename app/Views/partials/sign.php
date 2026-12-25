<?php /* The letters strike on one by one: each <i> shows one letter of the same picture. */ ?>
<div class="sign" style="--lit:url('<?= e(asset('brand/sign-lit.webp')) ?>')">
    <img src="<?= e(asset('brand/sign-glow.webp')) ?>" alt="" width="900" height="533" class="sign-glow" fetchpriority="high">
    <img src="<?= e(asset('brand/sign-lit.webp')) ?>" alt="<?= e(t('The pink and blue Stepsy sign, lit up in the dark')) ?>" width="2400" height="618" class="sign-letters" fetchpriority="high" data-sign>
    <?php foreach ([[-5, 26.5, 150], [26.5, 38.9, 700], [38.9, 51.4, 420], [51.4, 64.8, 950], [64.8, 76.6, 1150], [76.6, 105, 800]] as [$from, $to, $delay]): ?><i style="--from:<?= $from ?>%;--to:<?= $to ?>%;animation-delay:<?= $delay ?>ms"></i><?php endforeach; ?>
</div>
