<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Session;
use App\Core\Validator;
use App\Core\Controller;
use App\Models\Setting;
use App\Services\ImageUploader;
use App\Services\Showcase;
use App\Services\UploadException;

/** The homepage photo, the gift page and the wrapping, on one page of the dashboard. */
final class ShowcaseController extends Controller
{
    protected string $layout = 'admin';

    public function index(): void
    {
        $this->view('admin/showcase', ['title' => t('Homepage and gifts')]);
    }

    public function update(): void
    {
        $v = new Validator($_POST);
        $values = ['gift_page' => isset($_POST['gift_page']) ? '1' : '', 'still_link' => $this->link($v, 'still_link')];
        foreach (Showcase::TEXTS as $name => [$label, $max]) {
            $values[$name] = $v->text($name, t('the text'), $max, false);
            foreach (['ar' => 'Arabic', 'en' => 'English'] as $locale => $language) {
                $values["{$name}_$locale"] = $v->text("{$name}_$locale", t("the $language text"), $max, false);
            }
        }
        $budgets = str_replace(["\u{202F}", "\u{A0}"], ' ', $this->input('gift_budgets'));
        $steps = Showcase::steps((string) preg_replace('/(?<=\d) (?=\d{3}\b)/', '', $budgets)); // "4 000" is one amount
        if (($budgets !== '' && !$steps) || count($steps) > 5 || max([0, ...$steps]) > 9999999) {
            $v->fail('gift_budgets', t('Write up to five amounts in DA, separated by commas.'));
        }
        $values['gift_budgets'] = implode(', ', $steps);

        $uploads = [];
        foreach ($v->passes() ? Showcase::PHOTOS : [] as $name) {
            try {
                $path = ImageUploader::storeAll(array_slice(ImageUploader::files($name), 0, 1), in_array($name, ['still_image', 'gift_image'], true) ? 2400 : 1600)[0] ?? null;
            } catch (UploadException $e) {
                $v->fail($name, $e->getMessage());
                continue;
            }
            if ($path) {
                $uploads[$name] = $path;
            }
        }
        if (!$v->passes()) {
            array_map(ImageUploader::delete(...), $uploads);
            $this->backWithErrors('/admin/showcase', $v);
        }
        foreach (Showcase::PHOTOS as $name) {
            if (isset($uploads[$name]) || isset($_POST["remove_$name"])) {
                $old = Setting::get($name);
                Setting::set($name, $uploads[$name] ?? '');
                ImageUploader::delete($old);
            }
        }
        foreach ($values as $name => $value) {
            Setting::set($name, $value);
        }
        Session::flash('success', t('Saved.'));
        self::redirect('/admin/showcase');
    }
}
