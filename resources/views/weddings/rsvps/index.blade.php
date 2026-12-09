@extends('layouts.wwyt')
@section('title','Guest RSVPs | We Want You There')
@section('robots','noindex,nofollow')

@push('styles')
<style>
.wwyt-responses{max-width:1080px;padding:45px 22px 100px;margin:0 auto;font:14px/1.5 'DM Sans',Arial,sans-serif}
.wwyt-responses h1{font:400 clamp(36px,5vw,60px) Georgia,serif;margin:10px 0;color:#630000}
.wwyt-responses>p{color:#655754;max-width:650px}
.wwyt-response-actions{margin:22px 0}.wwyt-response-actions a{color:#810100;font-weight:700}
.wwyt-response-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:24px 0}
.wwyt-response-stats>div{padding:20px;border:1px solid #e3d4c8;border-radius:12px;background:#fff}
.wwyt-response-stats strong{display:block;font:500 36px Georgia,serif;color:#6f101a}
.wwyt-response-stats span{font-size:12px;color:#695956}
.wwyt-response-table{overflow-x:auto;background:#fff;border:1px solid #e1cfc2;border-radius:12px}
.wwyt-response-table table{border-collapse:collapse;min-width:690px;width:100%}
.wwyt-response-table td,.wwyt-response-table th{text-align:left;border-bottom:1px solid #e7d9cd;padding:15px}
.wwyt-response-table th{font-size:11px;text-transform:uppercase;color:#83645c;letter-spacing:.08em;background:#fcf6ec}
.wwyt-response-table td{font-size:13px;vertical-align:top}
.wwyt-response-table .answer{white-space:pre-wrap;max-width:320px;overflow-wrap:anywhere}
.wwyt-response-table td:first-child{min-width:150px;max-width:260px;overflow-wrap:anywhere}
.wwyt-rsvp-delete{display:inline-flex;align-items:center;gap:6px;min-height:44px;padding:7px 10px;margin-top:9px;border:1px solid #d9b5ae;border-radius:7px;background:#fff9f7;color:#8e292b;font-size:12px;font-weight:600;text-decoration:none}
.wwyt-rsvp-delete:hover{background:#f8e6e3;border-color:#a32936}
.wwyt-rsvp-delete:focus-visible{outline:2px solid #a32936;outline-offset:3px}
.wwyt-rsvp-deleted{padding:13px 15px;margin:0 0 16px;border:1px solid #c5d7c1;border-radius:8px;background:#edf4e9;color:#31532f;font-size:13px;line-height:1.5}
.wwyt-response-empty{padding:35px;text-align:center;color:#7b6961}
#guest-list{scroll-margin-top:20px;min-width:0}
.wwyt-rsvp-pagebar{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;margin:16px 0;min-width:0}
.wwyt-rsvp-page-summary{font-size:13px;color:#695956;line-height:1.5;margin:0;font-variant-numeric:tabular-nums}
.wwyt-rsvp-pagination{display:flex;align-items:center;gap:8px;min-width:0}
.wwyt-rsvp-page-button,.wwyt-rsvp-page-number{display:inline-flex;align-items:center;justify-content:center;min-height:44px;min-width:44px;border:1px solid #d9c8bb;border-radius:7px;padding:9px 14px;background:#fff;color:#6f101a;font:600 13px/1.25 'DM Sans',Arial,sans-serif;white-space:nowrap;text-decoration:none}
a.wwyt-rsvp-page-button:hover,a.wwyt-rsvp-page-number:hover{background:#f5e9df;border-color:#a32936}
.wwyt-rsvp-pagination a:focus-visible{outline:2px solid #a32936;outline-offset:3px}
.wwyt-rsvp-page-button[aria-disabled=true]{color:#867c77;background:#f1ede7;border-color:#dfd8d2;cursor:default}
.wwyt-rsvp-page-number[aria-current=page]{background:#6f101a;border-color:#6f101a;color:white}
.wwyt-rsvp-page-numbers{display:flex;align-items:center;gap:5px}
.wwyt-rsvp-page-gap{color:#695956;padding:0 3px}
.wwyt-rsvp-page-indicator{display:none;color:#695956;font-size:12px;text-align:center;font-variant-numeric:tabular-nums}
@media(max-width:760px){
 .wwyt-rsvp-pagebar{display:grid;gap:10px}
 .wwyt-rsvp-pagination{display:grid;grid-template-columns:minmax(0,1fr) auto minmax(0,1fr);gap:7px;width:100%}
 .wwyt-rsvp-page-numbers{display:none}
 .wwyt-rsvp-page-indicator{display:block;min-width:0;white-space:nowrap}
 .wwyt-rsvp-page-button{padding:10px 8px;font-size:12px}
}
@media(max-width:350px){.wwyt-rsvp-page-indicator{font-size:11px}.wwyt-rsvp-pagination{gap:4px}.wwyt-rsvp-page-button{padding-inline:5px}}
@media(max-width:620px){.wwyt-responses{padding:23px 14px 70px}.wwyt-response-stats{gap:6px}.wwyt-response-stats>div{padding:12px}.wwyt-response-stats strong{font-size:26px}.wwyt-response-stats span{font-size:10px}}
</style>
@endpush

@section('content')
<main class="wwyt-responses">
    <span style="font-size:11px;letter-spacing:.18em;color:#810100">YOUR INVITATION / GUEST LIST</span>
    <h1>All guest responses</h1>
    <p>{{ $website->name }} · View attendance confirmations and personal messages submitted through your published website.</p>
    <div class="wwyt-response-actions"><a href="/app/invitations">← Back to My Invitations</a></div>
    <div class="wwyt-response-stats">
        <div><strong>{{ $responses->total() }}</strong><span>Responses</span></div>
        <div><strong>{{ $attending }}</strong><span>Attending guests</span></div>
        <div><strong>{{ $declined }}</strong><span>Declined</span></div>
    </div>
    <p style="font-size:12px">This is your complete saved guest list, even if email delivery fails. “Accepted by mail server” does not guarantee inbox delivery.</p>
    <div id="guest-list">
        @if(session('rsvp_deleted'))
            <div class="wwyt-rsvp-deleted" role="status">{{ session('rsvp_deleted') }}</div>
        @endif
        @include('weddings.rsvps.pagination', ['position'=>'top'])
    <div class="wwyt-response-table">
        @if($responses->count())
            <table>
                <thead><tr><th>Guest</th><th>Response</th><th>Party size</th><th>Message</th><th>Received</th><th>Email notification</th></tr></thead>
                <tbody>
                    @foreach($responses as $response)
                        <tr>
                            <td><strong>{{ $response->guest_name }}</strong>
                                @if(filled($response->plus_one_name))
                                    <div style="margin-top:6px;color:#695956;overflow-wrap:anywhere"><span style="font-size:11px">Plus-one:</span> {{ $response->plus_one_name }}</div>
                                @endif
                                <div><a class="wwyt-rsvp-delete" href="{{ route('wedding.rsvps.confirmDelete',['website'=>$website,'response'=>$response->id,'page'=>$responses->currentPage()],false) }}" aria-label="Delete RSVP for {{ $response->guest_name }}"><i class="fa-solid fa-trash-can" aria-hidden="true"></i> Delete</a></div>
                            </td>
                            <td>{{ $response->attendance === 'attending' ? 'Attending' : 'Declined' }}</td>
                            <td>{{ $response->guest_count }}</td>
                            <td class="answer">{{ $response->message ?: '—' }}</td>
                            <td>{{ $response->created_at?->format('M j, Y g:i A') }}</td>
                            <td>{{ match($response->notification_status) { 'sent' => 'Accepted by mail server', 'failed' => 'Send failed — response saved (#'.$response->id.')', 'pending' => 'Pending', default => 'Not tracked' } }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="wwyt-response-empty">No responses yet. Guests can reply using the RSVP form on your invitation website.</div>
        @endif
    </div>
        @if($responses->hasPages())
            @include('weddings.rsvps.pagination', ['position'=>'bottom'])
        @endif
    </div>
</main>
@endsection
