<?php

namespace App\Commands;

use App\Libraries\Mailer;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * php spark mail:test you@example.com
 *
 * Sends one test email with the current .env mail settings and reports what happened.
 * Use it after filling the SMTP keys to confirm real sending works.
 */
class MailTest extends BaseCommand
{
    protected $group       = 'Alumni';
    protected $name        = 'mail:test';
    protected $description = 'Send a test email using the current mail settings.';
    protected $usage       = 'mail:test <email>';
    protected $arguments   = ['email' => 'Where to send the test email'];

    public function run(array $params): void
    {
        $to = $params[0] ?? CLI::prompt('Send the test email to');
        if (! filter_var($to, FILTER_VALIDATE_EMAIL)) {
            CLI::error('That is not a valid email address.');

            return;
        }
        $transport = env('mail.transport', 'log');
        CLI::write("Transport: {$transport}" . ($transport === 'smtp' ? ' via ' . config('Email')->SMTPHost . ':' . config('Email')->SMTPPort : ' (saved to writable/mail, not sent)'));

        $ok = Mailer::send($to, 'Northbridge Alumni: test email', 'test', ['when' => date('F j, Y g:i A')]);
        if (! $ok) {
            CLI::error('Sending failed. Check writable/logs for the SMTP conversation and your email.SMTP* settings.');

            return;
        }
        CLI::write($transport === 'smtp' ? "Sent to {$to}. Check the inbox (and spam folder)." : 'Saved. Open the newest file in writable/mail/ to see it.', 'green');
    }
}
