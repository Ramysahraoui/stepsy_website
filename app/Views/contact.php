<?php /** @var array $subjects */ use App\Models\Setting; $phone = Setting::get('shop_phone'); $email = Setting::get('shop_email'); ?>
<div class="wrap grid max-w-5xl gap-10 pt-8 sm:pt-12 lg:grid-cols-[2fr_3fr]">
    <div>
        <h1 class="font-display text-4xl leading-tight font-medium sm:text-5xl">Ask us anything</h1>
        <p class="mt-4 max-w-sm text-lg leading-relaxed">Not sure about a size? Want matching sets for the whole family? Write to us and we will get back to you.</p>
        <?php if ($phone): ?><p class="mt-4"><a class="link" href="tel:<?= e(preg_replace('/[^\d+]/', '', $phone)) ?>"><?= e($phone) ?></a></p><?php endif; ?>
        <?php if ($email): ?><p class="mt-2"><a class="link" href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p><?php endif; ?>
    </div>
    <div>
        <?= App\Core\View::partial('partials/flash') ?>
        <form method="post" action="<?= e(url('contact')) ?>" class="space-y-5" data-submit-once>
            <?= csrf_field() ?>
            <?= field('name', 'Your name', '', ['required' => true, 'maxlength' => 120, 'autocomplete' => 'name']) ?>
            <div class="grid gap-5 sm:grid-cols-2">
                <?= field('phone', 'Phone', '', ['type' => 'tel', 'required' => true, 'maxlength' => 30, 'autocomplete' => 'tel', 'placeholder' => '0550 12 34 56']) ?>
                <?= field('email', 'Email', '', ['type' => 'email', 'maxlength' => 190, 'autocomplete' => 'email']) ?>
            </div>
            <div class="field"><label for="subject">What is it about?</label><select class="input" id="subject" name="subject" required<?= invalid('subject') ?>>
                <?php foreach ($subjects as $subject): ?><option <?= old('subject') === $subject ? 'selected' : '' ?>><?= e($subject) ?></option><?php endforeach; ?></select><?= field_error('subject') ?></div>
            <?= field('message', 'Message', '', ['type' => 'textarea', 'required' => true, 'maxlength' => 3000, 'rows' => 6]) ?>
            <div class="absolute -left-[9999px]" aria-hidden="true"><label>Leave empty <input name="website" tabindex="-1" autocomplete="off"></label></div>
            <button class="btn w-full sm:w-auto">Send message</button>
        </form>
    </div>
</div>
