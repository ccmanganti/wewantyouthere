<?php

namespace App\Console\Commands;

use App\Mail\DebutRsvpMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestRsvpMail extends Command
{
    protected $signature = 'rsvp:mail-test {recipient : Test inbox address}';
    protected $description = 'Send one synthetic RSVP email through the authenticated RSVP mailbox';

    public function handle(): int
    {
        $recipient = $this->argument('recipient');
        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            $this->error('Enter a valid test email address.');
            return self::FAILURE;
        }
        if (!config('mail.mailers.rsvp_smtp.password')) {
            $this->error('RSVP SMTP password is not configured. Set RSVP_SMTP_PASSWORD in the private .env file and clear config cache.');
            return self::FAILURE;
        }
        try {
            Mail::mailer('rsvp_smtp')->to($recipient)->send(new DebutRsvpMail([
                'event'=>'Sample Celebrant',
                'event_title'=>'18th Birthday',
                'event_date'=>null,
                'guest'=>'Sample Invitee',
                'attendance'=>'attending',
                'guest_count'=>1,
                'message'=>'This is a test of the RSVP notification layout and sender.',
                'received'=>now('Asia/Manila')->format('F j, Y \a\t g:i A').' PHT',
                'dashboard'=>null,
            ], true));
            $this->info('Test message accepted by the SMTP server. Check the inbox (and spam folder) to confirm delivery.');
            return self::SUCCESS;
        } catch (\Throwable $error) {
            $this->error('SMTP send failed ('.get_class($error).'). Check mailbox password, SMTP host, port and provider settings.');
            return self::FAILURE;
        }
    }
}
