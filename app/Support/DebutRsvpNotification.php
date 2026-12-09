<?php

namespace App\Support;

use App\Mail\DebutRsvpMail;
use App\Models\InvitationRsvp;
use App\Models\InvitationWebsite;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DebutRsvpNotification
{
    public function send(InvitationWebsite $website, InvitationRsvp $rsvp): bool
    {
        $owner = $website->user?->email;
        $mailer = null;
        try {
            if (!$owner || !filter_var($owner, FILTER_VALIDATE_EMAIL)) {
                throw new \RuntimeException('No valid invitation owner email.');
            }
            $debut = DebutInvitation::supports($website->template);
            $details = [
                'event' => trim($debut ? ($website->answers['debutante_name'] ?? $website->name) : $website->name),
                'event_title' => $website->answers['event_title'] ?? ($debut ? '18th Birthday' : 'Wedding'),
                'event_date' => $website->answers['event_date'] ?? null,
                'guest' => $rsvp->guest_name,
                'plus_one_name' => $rsvp->plus_one_name,
                'attendance' => $rsvp->attendance,
                'guest_count' => $rsvp->guest_count,
                'message' => $rsvp->message,
                'received' => $rsvp->created_at?->copy()->timezone('Asia/Manila')->format('F j, Y \a\t g:i A').' PHT',
                'dashboard' => DebutRsvpMailer::guestListUrl($website),
                'totals' => [
                    'responses' => $website->rsvps()->count(),
                    'attending' => (int) $website->rsvps()->where('attendance','attending')->sum('guest_count'),
                    'declined' => $website->rsvps()->where('attendance','declined')->count(),
                ],
            ];
            $mailer = DebutRsvpMailer::name();
            $mail = Mail::mailer($mailer)->to($owner);

            // A temporary private copy for one explicitly configured
            // invitation only. Never BCC unrelated customers' responses.
            $copies = [];
            foreach ($debut ? [$website->answers['rsvp_copy_email'] ?? null, DebutRsvpMailer::testCopy((int) $website->id, $website->slug)] : [] as $copy) {
                if (is_string($copy) && filter_var($copy,FILTER_VALIDATE_EMAIL) && strcasecmp($copy,$owner)!==0) {
                    $copies[strtolower($copy)]=$copy;
                }
            }
            if ($copies) $mail->bcc(array_values($copies));
            $mail->send(new DebutRsvpMail($details));
        } catch (\Throwable $error) {
            // Do not expose mail credentials, message contents or recipient
            // details in the guest response or ordinary application logs.
            $rsvp->update(['notification_status'=>'failed', 'notification_sent_at'=>null]);
            Log::warning('RSVP notification failed', [
                'invitation_id'=>$website->id, 'rsvp_id'=>$rsvp->id, 'exception'=>get_class($error),
                'mailer'=>$mailer, 'reason'=>DebutRsvpMailer::failureReason($error),
            ]);
            return false;
        }

        $rsvp->update(['notification_status'=>'sent', 'notification_sent_at'=>now()]);
        return true;
    }
}
