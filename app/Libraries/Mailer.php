<?php

namespace App\Libraries;

/**
 * Sends app emails from views in app/Views/emails/.
 *
 * Set `mail.transport = log` in .env (the default) to write each email as an .html file in
 * writable/mail/ instead of sending — handy locally without SMTP. Set it to `smtp` and fill the
 * `email.SMTP*` keys to really send.
 */
class Mailer
{
    public static function send(string $to, string $subject, string $view, array $data = [], ?int $userId = null, ?string $type = null, ?int $relatedId = null): bool
    {
        $html = view('emails/' . $view, $data + ['subject' => $subject], ['debug' => false]);
        $ok   = env('mail.transport', 'log') === 'log' ? self::writeToLog($to, $subject, $html) : self::sendSmtp($to, $subject, $html);

        if ($ok && $userId && $type) {
            db_connect()->table('notifications_log')->insert([
                'user_id' => $userId, 'type' => $type, 'related_id' => $relatedId, 'channel' => 'email', 'sent_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return $ok;
    }

    private static function sendSmtp(string $to, string $subject, string $html): bool
    {
        $email = service('email');
        $email->setTo($to)->setSubject($subject)->setMessage($html)->setMailType('html');
        if (! $email->send(false)) {
            log_message('error', 'Mail to {to} failed: {debug}', ['to' => $to, 'debug' => $email->printDebugger(['headers'])]);

            return false;
        }

        return true;
    }

    private static function writeToLog(string $to, string $subject, string $html): bool
    {
        $dir = WRITEPATH . 'mail';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $name = date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '-' . preg_replace('/[^a-z0-9]+/i', '-', $to) . '.html';
        $meta = '<!-- To: ' . esc($to) . ' | Subject: ' . esc($subject) . " -->\n";

        return file_put_contents($dir . DIRECTORY_SEPARATOR . $name, $meta . $html) !== false;
    }
}
