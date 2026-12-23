<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\ContactMessage;
use App\Models\Notification;

final class MessageController extends Controller
{
    protected string $layout = 'admin';

    public function index(): void
    {
        $this->view('admin/messages/index', ['title' => t('Messages'), 'results' => ContactMessage::adminList($this->page())]);
    }

    public function show(int $id): void
    {
        $message = $this->findOr404(ContactMessage::find($id));
        ContactMessage::update($id, ['is_read' => 1]);
        Notification::markLinkRead("/admin/messages/$id");
        $this->view('admin/messages/show', ['title' => t('Message from :name', ['name' => $message['name']]), 'message' => $message]);
    }

    public function destroy(int $id): void
    {
        $this->findOr404(ContactMessage::find($id));
        ContactMessage::delete($id);
        Notification::markLinkRead("/admin/messages/$id");
        Session::flash('success', t('Message deleted.'));
        self::redirect('/admin/messages');
    }
}
