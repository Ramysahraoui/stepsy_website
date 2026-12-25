<?php /** @var array $collections */ ?>
<h1 class="wrap max-w-[96rem] pt-10 pb-8 font-display text-5xl leading-tight sm:pt-16 sm:pb-12 sm:text-7xl lg:px-10"><?= e(t('Collections')) ?></h1>
<div class="space-y-3"><?php foreach ($collections as $collection) { echo App\Core\View::partial('collections/_cover', ['collection' => $collection, 'tag' => 'h2', 'link' => true]); } ?></div>
