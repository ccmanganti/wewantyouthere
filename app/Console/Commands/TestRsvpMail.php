<?php

namespace App\Console\Commands;

use App\Mail\DebutRsvpMail;
use App\Models\InvitationWebsite;
use App\Support\DebutInvitation;
use App\Support\DebutRsvpMailer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestRsvpMail extends Command
{
    protected $signature = 'rsvp:mail-test {recipient : Test inbox address} {--copy-for= : Enable a 24-hour test BCC for this debut slug after sending} {--invitation= : Include the private guest-list button for this invitation without enabling a BCC}';
    protected $description = 'Send one synthetic RSVP email through the existing application mail transport';

    public function handle(): int
    {
        $recipient = $this->argument('recipient');
        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            $this->error('Enter a valid test email address.');
            return self::FAILURE;
        }
        $website = null;
        $copyFor = $this->option('copy-for');
        $invitation = $this->option('invitation');
        if ($copyFor && $invitation && $copyFor !== $invitation) {
            $this->error('Use matching invitation slugs.');
            return self::FAILURE;
        }
        if ($slug = $copyFor ?: $invitation) {
            $website = InvitationWebsite::with('template.eventType')->where('slug',$slug)->where('status','published')->first();
            if (!$website || ($copyFor && !DebutInvitation::supports($website->template))) {
                $this->error('Published debut invitation not found.');
                return self::FAILURE;
            }
        }
        try {
            $mailer = DebutRsvpMailer::name();
            $this->info('Using existing delivery transport: '.$mailer);
            if ($mailer === 'rsvp_local') $this->warn('Using hosting server mail; sender authentication and inbox placement are not guaranteed.');
            Mail::mailer($mailer)->to($recipient)->send(new DebutRsvpMail([
                'event'=>'Sample Celebrant',
                'event_title'=>'18th Birthday',
                'event_date'=>null,
                'guest'=>'Sample Invitee',
                'plus_one_name'=>'Sample Companion',
                'attendance'=>'attending',
                'guest_count'=>2,
                'message'=>'This is a test of the RSVP notification layout and sender.',
                'received'=>now('Asia/Manila')->format('F j, Y \a\t g:i A').' PHT',
                'dashboard'=>$website ? DebutRsvpMailer::guestListUrl($website) : null,
                'totals'=>['responses'=>1,'attending'=>2,'declined'=>0],
            ], true));
            $this->info('Test message accepted by the mail transport. Check the inbox (and spam folder) to confirm delivery.');
            if ($website && $copyFor) {
                Cache::put(DebutRsvpMailer::testCopyKey((int) $website->id), $recipient, now()->addHours(24));
                $this->info('Temporary test BCC enabled for this invitation for 24 hours. Clearing the application cache also removes it.');
            }
            return self::SUCCESS;
        } catch (\Throwable $error) {
            $this->error('Test send failed: '.DebutRsvpMailer::failureReason($error).' ('.get_class($error).'). No guest data was created.');
            return self::FAILURE;
        }
    }
}
