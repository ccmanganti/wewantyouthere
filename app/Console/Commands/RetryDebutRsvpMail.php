<?php

namespace App\Console\Commands;

use App\Models\InvitationRsvp;
use App\Support\DebutRsvpNotification;
use Illuminate\Console\Command;

class RetryDebutRsvpMail extends Command
{
    protected $signature = 'rsvp:retry {id : Existing RSVP response ID} {--accepted : Explicitly allow resending a previously accepted message}';
    protected $description = 'Retry a failed RSVP notification after correcting mail configuration';

    public function handle(DebutRsvpNotification $notification): int
    {
        $rsvp = InvitationRsvp::with('website.user','website.template.eventType')->find($this->argument('id'));
        $retryable = $rsvp && ($rsvp->notification_status === 'failed'
            || ($rsvp->notification_status === 'sent' && $this->option('accepted'))
            || ($rsvp->notification_status === 'pending' && $rsvp->updated_at?->lt(now()->subMinutes(15))));
        if (!$rsvp || !$rsvp->website || !$retryable) {
            $this->error('Only failed or stale pending notifications can be retried. For accepted mail that did not arrive, explicitly use --accepted.');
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
