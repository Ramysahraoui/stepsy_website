<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\CSRF;
use App\Core\Session;
use App\Models\Notification;

final class NotificationController extends Controller
{
    protected string $layout = 'admin';

    public function index(): void
    {
        $page = $this->page();
        $items = Notification::latest(31, ($page - 1) * 30);
        $this->view('admin/notifications', [
            'title' => t('Notifications'),
            'items' => array_slice($items, 0, 30),
            'page' => $page,
            'hasMore' => count($items) > 30,
        ]);
    }

    /** Called by the bell every 30 seconds. */
    public function poll(): void
    {
        Session::reflash();
        $this->json($this->state());
    }

    public function read(int $id): void
    {
        $notification = $this->findOr404(Notification::findVisible($id));
        Notification::markRead($id);
        if ($this->isFetch()) {
            Session::reflash();
            $this->json($this->state());
            return;
        }
        self::redirect($this->input('open') ? $notification['link'] : '/admin/notifications');
    }

    public function readAll(): void
    {
        Notification::markRead();
        if ($this->isFetch()) {
            Session::reflash();
            $this->json($this->state());
            return;
        }
        self::redirect('/admin/notifications');
    }

    private function state(): array
    {
        return [
            'unread' => Notification::unreadCount(),
            'token' => CSRF::token(),
            'items' => array_map(static fn ($n) => [
                'id' => (int) $n['id'],
                'type' => $n['type'],
                'title' => $n['title'],
                'body' => $n['body'],
                'url' => url($n['link']),
                'read' => (bool) $n['is_read'],
                'when' => time_ago($n['created_at']),
            ], Notification::latest()),
        ];
    }
}
