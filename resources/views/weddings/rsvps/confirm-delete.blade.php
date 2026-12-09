@extends('layouts.wwyt')
@section('title','Delete RSVP | We Want You There')
@section('robots','noindex,nofollow')

@push('styles')
<style>
.wwyt-delete-page{max-width:620px;margin:0 auto;padding:42px 20px 70px}
.wwyt-delete-card{border:1px solid #e1cfc2;border-radius:12px;background:#fff;padding:clamp(20px,5vw,34px)}
.wwyt-delete-card h1{font:400 clamp(28px,5vw,38px)/1.15 Georgia,serif;color:#6f101a;letter-spacing:-.5px;margin:0 0 14px}
.wwyt-delete-card p{color:#695956;line-height:1.6;font-size:14px;overflow-wrap:anywhere}
.wwyt-delete-details{border:1px solid #e3d4c8;background:#fcf6ec;border-radius:8px;padding:16px;margin:20px 0;overflow-wrap:anywhere}
.wwyt-delete-details strong{display:block;color:#231c1e;font-size:19px;line-height:1.4}
.wwyt-delete-details p{margin:6px 0 0}
.wwyt-delete-actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:24px}
.wwyt-delete-actions a,.wwyt-delete-actions button{display:inline-flex;align-items:center;justify-content:center;min-height:46px;flex:1 1 145px;padding:12px 16px;border:1px solid #d9c8bb;border-radius:7px;font-weight:600;font-size:14px;text-align:center}
.wwyt-delete-actions a{background:#fff;color:#6f101a}
.wwyt-delete-actions button{background:#8e292b;color:#fff;border-color:#8e292b;cursor:pointer}
.wwyt-delete-actions button:hover{background:#6f101a}
.wwyt-delete-actions :focus-visible{outline:2px solid #a32936;outline-offset:3px}
</style>
@endpush

@section('content')
<div class="wwyt-delete-page">
    <section class="wwyt-delete-card" aria-labelledby="delete-rsvp-title">
        <h1 id="delete-rsvp-title">Delete this RSVP?</h1>
        <p>{{ $website->name }}</p>
        <div class="wwyt-delete-details">
            <strong>{{ $response->guest_name }}</strong>
            @if(filled($response->plus_one_name))
                <p>Plus-one: {{ $response->plus_one_name }}</p>
            @endif
            <p>{{ $response->attendance === 'attending' ? 'Attending' : 'Declined' }} · {{ $response->guest_count }} {{ $response->guest_count === 1 ? 'attendee' : 'attendees' }}</p>
        </div>
        <p>This permanently removes the entire response, including its companion and message. Your guest totals will be updated. Previously sent notification emails are not recalled.</p>
        <form method="POST" action="{{ route('wedding.rsvps.destroy',['website'=>$website,'response'=>$response->id],false) }}">
            @csrf
            @method('DELETE')
            <input type="hidden" name="page" value="{{ $page }}">
            <div class="wwyt-delete-actions">
                <a href="{{ $returnUrl }}">Cancel</a>
                <button type="submit">Delete RSVP</button>
            </div>
        </form>
    </section>
</div>
@endsection
