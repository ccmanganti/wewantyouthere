<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Guest RSVP | We Want You There</title></head>
<body style="margin:0;padding:0;background:#f1ede5;font-family:Arial,Helvetica,sans-serif;color:#1c2b3e;-webkit-text-size-adjust:100%;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f1ede5;"><tr><td align="center" style="padding:24px 12px;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;background:#ffffff;border:1px solid #ded2bc;">
<tr><td align="center" style="background:#14243a;padding:30px 20px 26px;border-bottom:3px solid #b99b65;">
    <p style="margin:0 0 12px;font:11px Arial,sans-serif;letter-spacing:2px;color:#d8bf8d;">WE WANT YOU THERE</p>
    <h1 style="margin:0;font:normal 30px/1.2 Georgia,serif;color:#faf4e8;">{{ $test ? 'RSVP notification test' : 'A new guest response' }}</h1>
    <p style="margin:12px 0 0;font:14px/1.5 Arial,sans-serif;color:#e8dcc6;">{{ $details['event'] }} &middot; {{ $details['event_title'] }}</p>
</td></tr>
<tr><td style="padding:28px 25px;">
    @if($test)<p style="margin:0 0 18px;padding:12px;background:#f6efdf;font:13px/1.6 Arial,sans-serif;color:#655338;">This is a sample notification. No real guest response was created.</p>@endif
    <p style="margin:0 0 18px;font:15px/1.7 Arial,sans-serif;">Hello,</p>
    <p style="margin:0 0 22px;font:15px/1.7 Arial,sans-serif;">A guest has submitted an RSVP through your invitation website. Here are the response details.</p>
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="border:1px solid #d8c8a9;background:#faf7ef;">
        <tr><td style="padding:20px 18px 8px;font:11px Arial,sans-serif;letter-spacing:1px;color:#766341;">INVITED GUEST</td></tr>
        <tr><td style="padding:0 18px 18px;font:normal 26px/1.25 Georgia,serif;overflow-wrap:anywhere;">{{ $details['guest'] }}</td></tr>
        @if(filled($details['plus_one_name'] ?? null))
        <tr><td style="border-top:1px solid #d8c8a9;padding:16px 18px;font:15px/1.5 Arial,sans-serif;overflow-wrap:anywhere;"><strong style="color:#7c6949;">Plus-one:</strong> {{ $details['plus_one_name'] }}</td></tr>
        @endif
        <tr><td style="border-top:1px solid #d8c8a9;padding:16px 18px;font:15px/1.5 Arial,sans-serif;"><strong style="color:#7c6949;">Attendance:</strong> {{ $details['attendance'] === 'attending' ? 'Joyfully accepts' : 'Regretfully declines' }}</td></tr>
        <tr><td style="border-top:1px solid #d8c8a9;padding:16px 18px;font:15px/1.5 Arial,sans-serif;"><strong style="color:#7c6949;">Guests attending:</strong> {{ $details['guest_count'] }}</td></tr>
        <tr><td style="border-top:1px solid #d8c8a9;padding:16px 18px;font:14px/1.5 Arial,sans-serif;"><strong style="color:#7c6949;">Received:</strong> {{ $details['received'] }}</td></tr>
        @if(filled($details['event_date']))<tr><td style="border-top:1px solid #d8c8a9;padding:16px 18px;font:14px/1.5 Arial,sans-serif;"><strong style="color:#7c6949;">Event date:</strong> {{ $details['event_date'] }}</td></tr>@endif
    </table>
    @if(filled($details['message']))
    <h2 style="margin:24px 0 8px;font:normal 19px/1.4 Georgia,serif;">A personal message</h2>
    <p style="margin:0 0 24px;padding:14px;border-left:3px solid #b99b65;background:#f7f3eb;font:15px/1.7 Arial,sans-serif;overflow-wrap:anywhere;">{!! nl2br(e($details['message'])) !!}</p>
    @endif
    @if(isset($details['totals']))
    <h2 style="margin:24px 0 12px;font:normal 20px/1.4 Georgia,serif;">RSVP overview</h2>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border:1px solid #ded2bc;background:#f8f4ec;text-align:center;"><tr>
        <td width="33%" style="padding:14px 4px;border-right:1px solid #ded2bc;"><strong style="font:normal 27px Georgia,serif;">{{ $details['totals']['responses'] }}</strong><br><span style="font:11px/1.4 Arial,sans-serif;color:#625d55;">Responses</span></td>
        <td width="34%" style="padding:14px 4px;border-right:1px solid #ded2bc;"><strong style="font:normal 27px Georgia,serif;">{{ $details['totals']['attending'] }}</strong><br><span style="font:11px/1.4 Arial,sans-serif;color:#625d55;">Attending guests</span></td>
        <td width="33%" style="padding:14px 4px;"><strong style="font:normal 27px Georgia,serif;">{{ $details['totals']['declined'] }}</strong><br><span style="font:11px/1.4 Arial,sans-serif;color:#625d55;">Declined responses</span></td>
    </tr></table>
    @endif
    @if($details['dashboard'])
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:25px 0 16px;"><tr><td bgcolor="#14243a" style="border:1px solid #b99b65;"><a href="{{ $details['dashboard'] }}" style="display:inline-block;padding:14px 22px;color:#ffffff;font:bold 14px/1.4 Arial,sans-serif;text-decoration:none;">View all RSVPs</a></td></tr></table>
    <p style="margin:0;font:12px/1.6 Arial,sans-serif;color:#625d55;">View the full, up-to-date guest list, including companions, attendance and messages. Sign in to the invitation owner's account to keep guest information private.</p>
    <p style="margin:12px 0 0;font:11px/1.6 Arial,sans-serif;color:#625d55;overflow-wrap:anywhere;">If the button does not open, copy this link: <a href="{{ $details['dashboard'] }}" style="color:#45556a;">{{ $details['dashboard'] }}</a></p>
    @endif
</td></tr>
<tr><td align="center" style="border-top:1px solid #ded2bc;background:#f8f4ec;padding:21px 18px;color:#625d55;font:12px/1.6 Arial,sans-serif;">
    <strong>We Want You There</strong><br>Transactional RSVP notification for your invitation.<br>Sent from rsvp@wewantyouthere.com
</td></tr></table>
</td></tr></table>
</body></html>
