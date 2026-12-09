<?php

namespace App\Http\Controllers;

use App\Models\InvitationWebsite;
use App\Support\InvitationPremium;
use App\Support\DebutRsvpNotification;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Response;

class WeddingRsvpController extends Controller
{
    public function store(Request $request, string $slug, DebutRsvpNotification $notification): RedirectResponse
    {
        $website = InvitationWebsite::query()->where('slug', $slug)
            ->where('status', 'published')->firstOrFail();

        // Debut responses must use their own named-companion validation.
        abort_if(\App\Support\DebutInvitation::supports($website->template), 404);
        abort_unless(InvitationPremium::has($website->user, $website->template), 403, 'RSVP is a premium invitation feature.');

        $answers = $website->answers ?? [];
        if (filled($answers['rsvp_deadline'] ?? null)) {
            try {
                if (CarbonImmutable::parse($answers['rsvp_deadline'])->endOfDay()->isPast()) {
                    throw ValidationException::withMessages(['attendance' => 'RSVPs for this wedding have closed. Please contact the couple.']);
                }
            } catch (ValidationException $e) {
                throw $e;
            } catch (\Throwable $e) {
                // An invalid stored date must not prevent guest response.
            }
        }

        // Per-invitation allowance, never a global headcount or paid seat limit.
        $maximum = max(1, min(12, (int) ($answers['guest_limit'] ?? 3)));
        $data = $request->validate([
            'guest_name' => ['required','string','min:2','max:120'],
            'attendance' => ['required',Rule::in(['attending','declined'])],
            'party_size' => ['nullable','integer','min:1','max:'.$maximum],
            'message' => ['nullable','string','max:500'],
            'website' => ['nullable','size:0'], // honeypot
        ]);

        if ($data['attendance'] === 'attending' && empty($data['party_size'])) {
            throw ValidationException::withMessages(['party_size' => 'Select how many guests will attend, including you.']);
        }

        $rsvp = $website->rsvps()->create([
            'guest_name' => trim($data['guest_name']),
            'attendance' => $data['attendance'],
            'guest_count' => $data['attendance'] === 'declined' ? 0 : (int) $data['party_size'],
            'message' => trim($data['message'] ?? '') ?: null,
            'notification_status' => 'pending',
        ]);

        // Share the reliable branded notification and owner-only guest-list link.
        $notification->send($website, $rsvp);

        return redirect()->route('wedding.show', $website->slug)
            ->with('rsvp_success', $data['attendance'] === 'attending'
                ? 'Thank you! Your attendance has been recorded.'
                : 'Thank you for letting us know. Your response has been recorded.');
    }

    public function manage(Request $request, InvitationWebsite $website): Response
    {
        abort_unless((int) $website->user_id === (int) $request->user()->id, 403);
        abort_unless(\App\Support\DebutInvitation::supports($website->template) || InvitationPremium::has($request->user(), $website->template), 403, 'RSVP management requires premium.');

        // Normalize invalid and stale page URLs before querying an offset.
        // Use a stable secondary sort for submissions made in the same second.
        $perPage = 25;
        $total = $website->rsvps()->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $requestedPage = filter_var($request->query('page', 1), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        $page = min($lastPage, $requestedPage ?: 1);
        $responses = $website->rsvps()
            ->latest('created_at')->orderByDesc('id')
            ->paginate($perPage, ['*'], 'page', $page, $total)
            // Relative links remain on the current HTTPS origin even behind a
            // reverse proxy. No unrelated query parameters are carried over.
            ->withPath(route('wedding.rsvps.manage', $website, false))
            ->fragment('guest-list');

        return response()->view('weddings.rsvps.index', [
            'website' => $website,
            'responses' => $responses,
            'attending' => $website->rsvps()->where('attendance', 'attending')->sum('guest_count'),
            'declined' => $website->rsvps()->where('attendance', 'declined')->count(),
        ])->header('Cache-Control','private, no-store, max-age=0');
    }
}
