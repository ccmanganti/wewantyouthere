<?php

namespace App\Http\Controllers;

use App\Models\InvitationWebsite;
use App\Support\DebutInvitation;
use App\Support\DebutRsvpNotification;
use App\Support\RsvpGuestNames;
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

        $allowPlusOne = DebutInvitation::allowsPlusOne($website->answers ?? []);
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'guest_name' => ['required', 'string', 'min:2', 'max:120'],
            'attendance' => ['required', Rule::in(['attending', 'declined'])],
            // Declines cannot add attendees; when the host does not allow
            // companions, reject a nonempty companion on an attending reply.
            'companion_choice' => ['exclude_unless:attendance,attending', 'sometimes', Rule::in($allowPlusOne ? ['alone','with_companion'] : ['alone'])],
            'plus_one_name' => [
                'exclude_unless:attendance,attending', 'exclude_if:companion_choice,alone', 'bail',
                Rule::prohibitedIf(!$allowPlusOne), 'required_if:companion_choice,with_companion',
                'nullable', 'string', 'min:2', 'max:120',
                function ($attribute, $value, $fail) use ($request) {
                    $guest = $request->input('guest_name');
                    if (is_string($guest) && RsvpGuestNames::possibleDuplicate($guest, $value)) {
                        $fail('Your plus-one appears to match your own name. Enter your companion’s distinct full name or choose Just me.');
                    }
                },
            ],
            'message' => ['nullable', 'string', 'max:500'],
            'website' => ['nullable', 'size:0'],
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) throw new ValidationException($validator);
            return redirect()->to(route('wedding.show', $website->slug).'#rsvp')
                ->withErrors($validator, 'debutRsvp')
                ->withInput($request->only(['guest_name','attendance','companion_choice','plus_one_name','message']))
                ->with('debut_rsvp_return', true);
        }

        $data = $validator->validated();
        $attending = $data['attendance'] === 'attending';
        $companion = $attending && $allowPlusOne && ($data['companion_choice'] ?? null) !== 'alone'
            ? (trim($data['plus_one_name'] ?? '') ?: null) : null;
        // Derive the count exclusively from validated names and attendance.
        // Never accept guest-supplied party sizes or arbitrary counts.
        $rsvp = $website->rsvps()->create([
            'guest_name' => trim($data['guest_name']),
            'attendance' => $data['attendance'],
            'plus_one_name' => $companion,
            'guest_count' => $attending ? ($companion !== null ? 2 : 1) : 0,
            'message' => trim($data['message'] ?? '') ?: null,
            'notification_status' => 'pending',
        ]);

        // The answer survives mail transport errors. Guests are told the
        // RSVP was recorded, not that an email reached an inbox.
        $notification->send($website, $rsvp);
        $message = $rsvp->attendance === 'attending'
            ? ($companion !== null ? 'Thank you! Your RSVP for two guests has been recorded.' : 'Thank you! Your attendance has been recorded.')
            : 'Thank you for letting us know. Your response has been recorded.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 201);
        }

        return redirect()->to(route('wedding.show', $website->slug).'#rsvp')
            ->with('debut_rsvp_success', $message)->with('debut_rsvp_return', true);
    }
}
