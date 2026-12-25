<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Env;
use App\Core\Lang;
use App\Core\View;
use App\Models\OrderItem;
use PHPMailer\PHPMailer\PHPMailer;

/** Alerts for the shop owner. A mail problem is logged and never breaks an order. */
final class Mailer
{
    public static function newOrder(array $order): void
    {
        self::afterResponse(static fn () => self::send(
            t('New order :number: :total', ['number' => $order['order_number'], 'total' => money($order['total'])]),
            View::partial('emails/order', ['order' => $order, 'items' => OrderItem::forOrder((int) $order['id'])])
        ));
    }

    public static function newMessage(array $message): void
    {
        self::afterResponse(static fn () => self::send(
            t('New message from :name', ['name' => $message['name']]),
            View::partial('emails/message', ['message' => $message]),
            $message['email']
        ));
    }

    /** A sign-in worth knowing about. */
    public static function security(string $title, string $address): void
    {
        self::afterResponse(static fn () => self::send($title, View::partial('emails/security', ['title' => $title, 'address' => $address])));
    }

    /** Send once the customer already has their page, so a slow mail server costs them nothing. */
    private static function afterResponse(callable $send): void
    {
        register_shutdown_function(static function () use ($send): void {
            session_write_close();
            if (function_exists('fastcgi_finish_request')) {
                fastcgi_finish_request();
            }
            try {
                Lang::forOwner($send);
            } catch (\Throwable $e) {
                error_log('Mail failed: ' . $e->getMessage());
            }
        });
    }

    private static function send(string $subject, string $html, string $replyTo = ''): void
    {
        $driver = Env::get('MAIL_DRIVER', 'none');
        $to = Env::get('MAIL_TO');
        if ($driver === 'none') {
            return;
        }
        $subject = trim(preg_replace('/[\r\n]+/', ' ', $subject));
        if ($driver === 'log') {
            $text = trim(preg_replace("/\n\s*\n+/", "\n", html_entity_decode(strip_tags(str_replace('<br>', "\n", $html)), ENT_QUOTES)));
            file_put_contents(BASE_PATH . '/storage/logs/mail.log', '[' . date('c') . '] To: ' . ($to ?? '(MAIL_TO not set)') . "\nSubject: $subject\n$text\n\n", FILE_APPEND | LOCK_EX);
            return;
        }
        if (!$to) {
            throw new \RuntimeException('MAIL_TO is empty in .env');
        }
        $from = Env::get('MAIL_FROM', 'shop@localhost');
        $fromName = Env::get('MAIL_FROM_NAME', 'Stepsy Pyjama');

        if ($driver === 'mail') {
            $headers = [
                'MIME-Version' => '1.0',
                'Content-Type' => 'text/html; charset=UTF-8',
                'Content-Transfer-Encoding' => 'base64',
                'From' => mb_encode_mimeheader($fromName, 'UTF-8') . " <$from>",
            ];
            if (filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
                $headers['Reply-To'] = $replyTo;
            }
            if (!mail($to, mb_encode_mimeheader($subject, 'UTF-8'), chunk_split(base64_encode($html)), $headers)) {
                throw new \RuntimeException('PHP mail() returned false');
            }
            return;
        }
        if ($driver !== 'smtp') {
            throw new \RuntimeException("Unknown MAIL_DRIVER: $driver");
        }
        if (!class_exists(PHPMailer::class)) {
            throw new \RuntimeException('MAIL_DRIVER=smtp needs PHPMailer: run composer install');
        }
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = (string) Env::get('SMTP_HOST');
        $mail->Port = (int) Env::get('SMTP_PORT', '587');
        $mail->Timeout = 10;
        $mail->SMTPAuth = (bool) Env::get('SMTP_USER');
        $mail->Username = (string) Env::get('SMTP_USER', '');
        $mail->Password = (string) Env::get('SMTP_PASS', '');
        $encryption = Env::get('SMTP_ENCRYPTION', 'tls');
        $mail->SMTPSecure = $encryption === 'none' ? '' : $encryption;
        $mail->SMTPAutoTLS = $encryption !== 'none';
        $mail->CharSet = PHPMailer::CHARSET_UTF8;
        $mail->setFrom($from, $fromName);
        $mail->addAddress($to);
        if (filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
            $mail->addReplyTo($replyTo);
        }
        $mail->isHTML();
        $mail->Subject = $subject;
        $mail->Body = $html;
        $mail->AltBody = trim(strip_tags($html));
        $mail->send();
    }
}
