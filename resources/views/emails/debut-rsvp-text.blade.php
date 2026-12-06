{{ $test ? 'RSVP notification test' : 'A new guest response' }}
We Want You There

Invitation: {{ $details['event'] }} - {{ $details['event_title'] }}
Guest: {{ $details['guest'] }}
Attendance: {{ $details['attendance'] === 'attending' ? 'Joyfully accepts' : 'Regretfully declines' }}
Guests attending: {{ $details['guest_count'] }}
Received: {{ $details['received'] }}
Event date: {{ $details['event_date'] ?: 'Not specified' }}

Personal message:
{{ $details['message'] ?: 'No message provided.' }}

@if($details['dashboard'])
View guest responses: {{ $details['dashboard'] }}
Sign in to your We Want You There account to review your guest list.
@endif
@if($test)
This is a sample notification. No real guest response was created.
@endif

We Want You There
Transactional RSVP notification
rsvp@wewantyouthere.com
