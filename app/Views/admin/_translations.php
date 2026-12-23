<?php
/**
 * Arabic and English versions of the French fields above.
 * @var array<string,array{string,int}> $columns @var callable(string,string):string $value column and language to text
 */
?>
<fieldset class="border-t border-line pt-5"><legend class="float-left w-full text-lg font-bold"><?= e(t('Arabic and English')) ?></legend>
    <p class="hint clear-both"><?= e(t('Write the fields above in French. Anything left empty here shows in French.')) ?></p>
    <div class="mt-4 grid gap-6 lg:grid-cols-2"><?php foreach (['ar' => 'Arabic', 'en' => 'English'] as $locale => $language): ?><div class="space-y-5">
        <?php foreach ($columns as $column => [$label, $max]) {
            echo field("{$column}_$locale", t(':label, :language', ['label' => t($label), 'language' => t($language)]), $value($column, $locale), ['maxlength' => $max, 'lang' => $locale, 'dir' => $locale === 'ar' ? 'rtl' : 'ltr'] + ($max > 1000 ? ['type' => 'textarea', 'rows' => $max > 10000 ? 12 : 5] : []));
        } ?>
    </div><?php endforeach; ?></div>
</fieldset>
