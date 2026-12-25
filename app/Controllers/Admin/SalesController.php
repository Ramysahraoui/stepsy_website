<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Sales;

final class SalesController extends Controller
{
    protected string $layout = 'admin';

    public function index(): void
    {
        $days = (int) $this->query('days');
        $days = in_array($days, Sales::PERIODS, true) ? $days : Sales::PERIODS[0];
        $this->view('admin/sales', ['title' => t('Sales'), 'days' => $days, 'best' => Sales::bestSellers($days), 'restock' => Sales::toRestock($days)]);
    }
}
