<?php

namespace App\Console\Commands;

use App\Models\InvitationRsvp;
use App\Support\DebutInvitation;
use App\Support\DebutRsvpNotification;
use Illuminate\Console\Command;

class RetryDebutRsvpMail extends Command
{
    protected $signature = 'rsvp:retry {id : Failed debut RSVP response ID}';
    protected $description = 'Retry a failed debut notification after correcting mail configuration';

    public function handle(DebutRsvpNotification $notification): int
    {
        $rsvp = InvitationRsvp::with('website.user','website.template.eventType')->find($this->argument('id'));
        if (!$rsvp || !$rsvp->website || !DebutInvitation::supports($rsvp->website->template)
            || $rsvp->notification_status !== 'failed') {
            $this->error('Only a recorded failed debut notification can be retried.');
            return self::FAILURE;
        }
        if (!$this->confirm('Retry this notification? If the original transport failed after acceptance, a duplicate email is possible.')) {
            return self::FAILURE;
        }
        if (!$notification->send($rsvp->website, $rsvp)) {
            $this->error('Notification failed again. The original RSVP remains saved.');
            return self::FAILURE;
        }
        $this->info('Notification accepted by the mail server.');
        return self::SUCCESS;
    }
}
