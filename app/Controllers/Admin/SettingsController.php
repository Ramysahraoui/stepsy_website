<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Setting;
use App\Models\Wilaya;

final class SettingsController extends Controller
{
    protected string $layout = 'admin';

    public function index(): void
    {
        $this->view('admin/settings', ['title' => t('Settings'), 'wilayas' => Wilaya::all()]);
    }

    public function update(): void
    {
        $v = new Validator($_POST);
        $values = [
            'shop_phone' => $v->text('shop_phone', t('the phone number'), 30, false),
            'shop_email' => $v->email('shop_email'),
            'shop_address' => $v->text('shop_address', t('the address'), 200, false),
            'instagram_url' => $v->text('instagram_url', t('the Instagram link'), 200, false),
            'facebook_url' => $v->text('facebook_url', t('the Facebook link'), 200, false),
            'tiktok_url' => $v->text('tiktok_url', t('the TikTok link'), 200, false),
            'story_title' => $v->text('story_title', t('the story title'), 120, false),
            'story_text' => $v->text('story_text', t('the story'), 2000, false),
            'free_delivery_from' => (string) ($v->number('free_delivery_from', t('the free delivery amount'), 0, 9999999, false) ?? 0),
        ];
        foreach (['ar' => 'Arabic', 'en' => 'English'] as $locale => $language) {
            $values["story_title_$locale"] = $v->text("story_title_$locale", t("the $language text"), 120, false);
            $values["story_text_$locale"] = $v->text("story_text_$locale", t("the $language text"), 2000, false);
        }
        foreach (['instagram_url', 'facebook_url', 'tiktok_url'] as $key) {
            if ($values[$key] !== '' && (!preg_match('#^https://#i', $values[$key]) || !filter_var($values[$key], FILTER_VALIDATE_URL))) {
                $v->fail($key, t('Paste the full link, starting with https://'));
            }
        }
        if (!$v->passes()) {
            $this->backWithErrors('/admin/settings', $v);
        }
        foreach ($values as $name => $value) {
            Setting::set($name, $value);
        }
        Session::flash('success', t('Settings saved.'));
        self::redirect('/admin/settings');
    }

    public function updateDelivery(): void
    {
        $rows = [];
        foreach (Wilaya::all() as $wilaya) {
            $row = $_POST['wilaya'][$wilaya['code']] ?? null;
            if (!is_array($row)) {
                continue;
            }
            $fee = is_string($row['fee'] ?? null) ? str_replace([' ', ','], ['', '.'], $row['fee']) : '';
            if (!is_numeric($fee) || $fee < 0 || $fee > 999999) {
                Session::flash('error', t('Nothing was saved: the fee for :wilaya must be a number, 0 or more.', ['wilaya' => $wilaya['name']]));
                self::redirect('/admin/settings');
            }
            $rows[] = [(int) $wilaya['code'], (float) $fee, !empty($row['active'])];
        }
        Database::transaction(static fn () => array_map(static fn ($r) => Wilaya::update(...$r), $rows));
        Session::flash('success', t('Delivery fees saved.'));
        self::redirect('/admin/settings');
    }
}
