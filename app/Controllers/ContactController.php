<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\RateLimiter;
use App\Core\Session;
use App\Core\Validator;
use App\Models\ContactMessage;
use App\Models\Notification;
use App\Services\Mailer;

final class ContactController extends Controller
{
    public const SUBJECTS = ['Question about a product', 'Help with my size', 'My order', 'Custom or group order', 'Something else'];

    public function index(): void
    {
        $this->view('contact', [
            'title' => 'Contact us',
            'description' => 'Ask about sizes, an order or a custom request.',
            'subjects' => self::SUBJECTS,
        ]);
    }

    public function store(): void
    {
        $v = new Validator($_POST);
        $message = [
            'name' => $v->text('name', 'your name', 120, true, 2),
            'phone' => $v->phone('phone'),
            'email' => $v->email('email'),
            'subject' => $v->text('subject', 'a subject', 80),
            'message' => $v->text('message', 'your message', 3000, true, 10),
        ];
        if ($message['subject'] !== '' && !in_array($message['subject'], self::SUBJECTS, true)) {
            $v->fail('subject', 'Choose a subject from the list.');
        }
        if ($v->passes() && RateLimiter::tooMany('contact', RateLimiter::ip(), 10, 60)) {
            $v->fail('message', 'Too many messages from this connection. Try again in an hour, or call us.');
        }
        if (!$v->passes()) {
            $this->backWithErrors('/contact', $v);
        }
        // "website" is invisible to people; only bots fill it in.
        if ($this->input('website') === '') {
            Database::transaction(static function () use ($message): void {
                $id = ContactMessage::create($message);
                Notification::push('message', "New message from {$message['name']}", $message['subject'], "/admin/messages/$id");
            });
            RateLimiter::hit('contact', RateLimiter::ip());
            Mailer::newMessage($message);
        }
        Session::flash('success', 'Message sent. We will call or write back to you.');
        self::redirect('/contact');
    }
}
