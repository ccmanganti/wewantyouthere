<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Str;

class DebutRsvpMail extends Mailable
{
    public function __construct(public array $details, public bool $test = false) {}

    public function envelope(): Envelope
    {
        $event = Str::limit(trim(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $this->details['event']) ?? 'Debut invitation'), 100, '');
        $status = $this->details['attendance'] === 'attending' ? 'Attending' : 'Declined';

        return new Envelope(
            from: new Address('rsvp@wewantyouthere.com', 'We Want You There'),
            subject: ($this->test ? 'Test RSVP: ' : 'New RSVP: ').$event.' - '.$status,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.debut-rsvp',
            text: 'emails.debut-rsvp-text',
        );
    }
}
