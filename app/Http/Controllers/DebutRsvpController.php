<?php

namespace App\Http\Controllers;

use App\Models\InvitationWebsite;
use App\Support\DebutInvitation;
use App\Support\DebutRsvpNotification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DebutRsvpController extends Controller
{
    public function store(Request $request, string $slug, DebutRsvpNotification $notification)
    {
        $website = InvitationWebsite::with('user', 'template.eventType')
            ->where('slug', $slug)->where('status', 'published')->firstOrFail();
        abort_unless(DebutInvitation::supports($website->template), 404);

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'guest_name' => ['required', 'string', 'min:2', 'max:120'],
            'attendance' => ['required', Rule::in(['attending', 'declined'])],
            'message' => ['nullable', 'string', 'max:500'],
            'website' => ['nullable', 'size:0'],
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) throw new ValidationException($validator);
            return redirect()->route('wedding.show', $website->slug)->withFragment('rsvp')
                ->withErrors($validator, 'debutRsvp')
                ->withInput($request->only(['guest_name','attendance','message']))
                ->with('debut_rsvp_return', true);
        }

        $data = $validator->validated();
        // One named invitee per response. Never rely on a guest-supplied
        // recipient, sender, subject, invitation ID or headcount.
        $rsvp = $website->rsvps()->create([
            'guest_name' => trim($data['guest_name']),
            'attendance' => $data['attendance'],
            'guest_count' => $data['attendance'] === 'attending' ? 1 : 0,
            'message' => trim($data['message'] ?? '') ?: null,
            'notification_status' => 'pending',
        ]);

        // The answer survives mail transport errors. Guests are told the
        // RSVP was recorded, not that an email reached an inbox.
        $notification->send($website, $rsvp);
        $message = $rsvp->attendance === 'attending'
            ? 'Thank you! Your attendance has been recorded.'
            : 'Thank you for letting us know. Your response has been recorded.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 201);
        }

        return redirect()->route('wedding.show', $website->slug)->withFragment('rsvp')
            ->with('debut_rsvp_success', $message)->with('debut_rsvp_return', true);
    }
}
