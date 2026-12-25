<?php /** @var array $subjects */ use App\Models\Setting; $phone = Setting::get('shop_phone'); $email = Setting::get('shop_email'); ?>
<div class="wrap grid max-w-5xl gap-10 pt-8 sm:pt-12 lg:grid-cols-[2fr_3fr]">
    <div>
        <h1 class="font-display text-4xl leading-tight  sm:text-5xl"><?= e(t('Contact us')) ?></h1>
        <p class="mt-4 max-w-sm text-lg leading-relaxed"><?= e(t('Write to us about a size, an order or a custom request. We will call or write back.')) ?></p>
        <?php if ($whatsapp = whatsapp_link()): ?><p class="mt-6"><a class="btn-quiet" href="<?= e($whatsapp) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'size-5') ?><?= e(t('Write on WhatsApp')) ?></a></p><?php endif; ?>
        <?php if ($phone): ?><p class="mt-4"><a class="link" dir="ltr" href="tel:<?= e(preg_replace('/[^\d+]/', '', $phone)) ?>"><?= e($phone) ?></a></p><?php endif; ?>
        <?php if ($email): ?><p class="mt-2"><a class="link" href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p><?php endif; ?>
    </div>
    <div>
        <?= App\Core\View::partial('partials/flash') ?>
        <form method="post" action="<?= e(url('contact')) ?>" class="space-y-5" data-submit-once>
            <?= csrf_field() ?>
            <?= field('name', t('Your name'), '', ['required' => true, 'maxlength' => 120, 'autocomplete' => 'name']) ?>
            <div class="grid gap-5 sm:grid-cols-2">
                <?= field('phone', t('Phone'), '', ['type' => 'tel', 'dir' => 'ltr', 'required' => true, 'maxlength' => 30, 'autocomplete' => 'tel', 'placeholder' => '0550 12 34 56']) ?>
                <?= field('email', t('Email'), '', ['type' => 'email', 'dir' => 'ltr', 'maxlength' => 190, 'autocomplete' => 'email']) ?>
            </div>
            <div class="field"><label for="subject"><?= e(t('What is it about?')) ?></label><select class="input" id="subject" name="subject" required<?= invalid('subject') ?>>
                <?php foreach ($subjects as $subject): ?><option value="<?= e($subject) ?>" <?= old('subject') === $subject ? 'selected' : '' ?>><?= e(t($subject)) ?></option><?php endforeach; ?></select><?= field_error('subject') ?></div>
            <?= field('message', t('Message'), '', ['type' => 'textarea', 'required' => true, 'maxlength' => 3000, 'rows' => 6]) ?>
            <div class="absolute start-[-9999px]" aria-hidden="true"><label><?= e(t('Leave empty')) ?> <input name="website" tabindex="-1" autocomplete="off"></label></div>
            <button class="btn w-full sm:w-auto"><?= e(t('Send message')) ?></button>
        </form>
    </div>
</div>
