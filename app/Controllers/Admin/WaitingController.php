<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Notification;
use App\Models\StockRequest;

/** Women waiting for a sold-out size. */
final class WaitingController extends Controller
{
    protected string $layout = 'admin';

    public function __construct()
    {
        if (!StockRequest::installed()) {
            Session::flash('error', t('The waiting list needs one database update first: import database/upgrade-service.sql in phpMyAdmin.'));
            self::redirect('/admin');
        }
    }

    public function index(): void
    {
        Notification::markLinkRead('/admin/waiting');
        $this->view('admin/waiting', ['title' => t('Waiting list'), 'results' => StockRequest::waiting($this->page())]);
    }

    /** Told, or no longer interested: her number is erased. */
    public function destroy(int $id): void
    {
        $this->findOr404(StockRequest::find($id));
        StockRequest::delete($id);
        Session::flash('success', t('Removed from the waiting list. The number is erased.'));
        self::redirect('/admin/waiting');
    }
}
