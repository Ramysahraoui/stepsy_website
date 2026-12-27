<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Setting;
use App\Services\Showcase;

final class GiftController extends Controller
{
    public function index(): void
    {
        $this->findOr404(Showcase::giftPage() ? [] : null);
        $budgets = Showcase::budgets();
        $chosen = ctype_digit($this->query('budget')) && isset($budgets[(int) $this->query('budget')]) ? (int) $this->query('budget') : null;
        $budget = $chosen === null ? [] : $budgets[$chosen];
        $image = Setting::get('gift_image');
        $this->view('gifts', [
            'title' => t('Gifts'),
            'description' => mb_strimwidth(Setting::translated('gift_text'), 0, 155, '…'),
            'overPhoto' => $image !== '',
            'ogImage' => $image ?: null,
            'image' => $image,
            'budgets' => $budgets,
            'chosen' => $chosen,
            // A piece at exactly the limit belongs to the smaller budget.
            'results' => Product::search(['available' => true, 'above' => $budget['min'] ?? null, 'max' => $budget['max'] ?? null, 'sort' => 'price_asc'], $this->page()),
        ]);
    }
}
