<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Wilaya;
use App\Services\Extras;

final class SettingsController extends Controller
{
    protected string $layout = 'admin';

    public function index(): void
    {
        $this->view('admin/settings', ['title' => t('Settings'), 'wilayas' => Wilaya::all(), 'guide' => $this->guideRows()]);
    }

    public function update(): void
    {
        $v = new Validator($_POST);
        $values = [
            'shop_phone' => $v->text('shop_phone', t('the phone number'), 30, false),
            'shop_email' => $v->email('shop_email'),
            'shop_address' => $v->text('shop_address', t('the address'), 200, false),
            'map_url' => $v->text('map_url', t('the map'), 2000, false),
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
        if ($values['map_url'] !== '' && ($values['map_url'] = map_address($values['map_url'])) === '') {
            $v->fail('map_url', t('Paste the code Google Maps gives under Share, then Embed a map.'));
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

    /** WhatsApp, gift wrapping, discreet parcels, exchanges and the size guide. */
    public function updateServices(): void
    {
        $v = new Validator($_POST);
        $gift = $v->number('gift_price', t('the wrapping price'), 0, 99999, false);
        $values = [
            'whatsapp_number' => $this->input('whatsapp_number') === '' ? '' : $v->phone('whatsapp_number'),
            'gift_price' => $gift === null ? '' : (string) $gift,
            'discreet_parcel' => isset($_POST['discreet_parcel']) ? '1' : '',
            'exchange_policy' => $v->text('exchange_policy', t('the exchange rules'), 4000, false),
        ];
        foreach (['ar' => 'Arabic', 'en' => 'English'] as $locale => $language) {
            $values["exchange_policy_$locale"] = $v->text("exchange_policy_$locale", t("the $language text"), 4000, false);
        }
        $guide = [];
        foreach ((array) ($_POST['guide'] ?? []) as $row) {
            $row = array_map(static fn ($x) => is_string($x) ? trim($x) : '', is_array($row) ? $row : []) + ['size' => '', 'bust' => '', 'waist' => '', 'hips' => ''];
            $measures = array_map(static fn ($x) => preg_replace('/\s*[-–]\s*/u', '–', $x), array_intersect_key($row, Extras::MEASURES));
            if (implode('', $measures) === '') {
                continue; // a size without measurements is not shown
            }
            if ($row['size'] === '' || mb_strlen($row['size']) > 20 || preg_grep('/^(\d{2,3}([.,]\d)?(–\d{2,3}([.,]\d)?)?)?$/Du', $measures, PREG_GREP_INVERT)) {
                $v->fail('guide', t('In the size guide, write a size and measurements in centimetres, such as 84-88.'));
            }
            $guide[] = ['size' => $row['size']] + $measures;
        }
        $values['size_guide'] = json_encode($guide, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        if (!$v->passes()) {
            $this->backWithErrors('/admin/settings#services', $v);
        }
        foreach ($values as $name => $value) {
            Setting::set($name, $value);
        }
        Session::flash('success', t('Settings saved.'));
        self::redirect('/admin/settings');
    }

    /** How many orders may wait for a call before new ones are refused. */
    public function updateProtection(): void
    {
        $v = new Validator($_POST);
        $values = [
            'max_waiting_orders' => $v->number('max_waiting_orders', t('the number of orders'), 0, 999),
            'max_waiting_pieces' => $v->number('max_waiting_pieces', t('the number of pieces'), 0, 9999),
        ];
        if (!$v->passes()) {
            $this->backWithErrors('/admin/settings#protection', $v);
        }
        foreach ($values as $name => $value) {
            Setting::set($name, (string) (int) $value);
        }
        Session::flash('success', t('Settings saved.'));
        self::redirect('/admin/settings');
    }

    /** Saved measurements, then the sizes sold in the shop that have none yet, then two free rows. */
    private function guideRows(): array
    {
        $rows = Extras::sizeGuide();
        foreach (array_diff(Product::sizes(), array_column($rows, 'size')) as $size) {
            $rows[] = ['size' => $size];
        }
        usort($rows, static fn ($a, $b) => size_rank($a['size']) <=> size_rank($b['size']));
        return [...$rows, ['size' => ''], ['size' => '']];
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
