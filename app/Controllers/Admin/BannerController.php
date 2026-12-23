<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Validator;
use App\Models\Banner;

final class BannerController extends ContentController
{
    protected string $model = Banner::class;
    protected string $path = 'banners';
    protected string $singular = 'banner';

    protected function rows(): array
    {
        return Banner::adminList();
    }

    protected function validated(Validator $v, ?array $row): array
    {
        $data = [
            'title' => $v->text('title', 'a title', 120),
            'subtitle' => $v->text('subtitle', 'the text', 255, false),
            'button_label' => $v->text('button_label', 'the button text', 40, false),
            'button_link' => $this->link($v, 'button_link'),
            'sort_order' => (int) $v->number('sort_order', 'the position', 0, 999),
            'is_active' => (int) isset($_POST['is_active']),
        ];
        if ($data['button_label'] !== '' && $data['button_link'] === '') {
            $v->fail('button_link', 'Say where the button leads, for example /shop.');
        }
        return $data;
    }
}
