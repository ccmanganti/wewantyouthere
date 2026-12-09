{{ $test ? 'RSVP notification test' : 'A new guest response' }}
We Want You There

Invitation: {{ $details['event'] }} - {{ $details['event_title'] }}
Guest: {{ $details['guest'] }}
@if(filled($details['plus_one_name'] ?? null))
Plus-one: {{ $details['plus_one_name'] }}
@endif
Attendance: {{ $details['attendance'] === 'attending' ? 'Joyfully accepts' : 'Regretfully declines' }}
Guests attending: {{ $details['guest_count'] }}
Received: {{ $details['received'] }}
Event date: {{ $details['event_date'] ?: 'Not specified' }}

Personal message:
{{ $details['message'] ?: 'No message provided.' }}

@if(isset($details['totals']))
RSVP overview: {{ $details['totals']['responses'] }} responses; {{ $details['totals']['attending'] }} attending guests; {{ $details['totals']['declined'] }} declined responses.
@endif
@if($details['dashboard'])
View all RSVPs: {{ $details['dashboard'] }}
Sign in to your We Want You There account to review your guest list.
@endif
@if($test)
This is a sample notification. No real guest response was created.
@endif

We Want You There
Transactional RSVP notification
rsvp@wewantyouthere.com
