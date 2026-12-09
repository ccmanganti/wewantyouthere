@php
    $replySent = $website ? session('debut_rsvp_success') : null;
    $replyErrors = $website ? $errors->getBag('debutRsvp') : null;
    $oldName = $website && is_string(old('guest_name')) ? old('guest_name') : '';
    $allowPlusOne = !$website || \App\Support\DebutInvitation::allowsPlusOne($answers ?? []);
    $oldPlusOne = $website && is_string(old('plus_one_name')) ? old('plus_one_name') : '';
    $withCompanion = $website && (old('companion_choice', $oldPlusOne !== '' ? 'with_companion' : 'alone') === 'with_companion');
    $oldMessage = $website && is_string(old('message')) ? old('message') : '';
@endphp
<div id="mb-rsvp-status" class="mb-rsvp-status" role="status" aria-live="polite" tabindex="-1" data-kind="{{ $replySent ? 'success' : 'error' }}" @if(!$replySent && !$replyErrors?->any()) hidden @endif>
    @if($replySent){{ $replySent }}@elseif($replyErrors?->any()){{ implode(' ', $replyErrors->all()) }}@endif
</div>
<form class="mb-rsvp-form mb-rsvp-stationery" id="mb-rsvp-form" data-rsvp-live="{{ $website ? '1' : '0' }}" @if($website) method="POST" action="{{ route('debut.rsvp.store', $website->slug) }}" @endif @if($replySent) hidden @endif>
    @if($website)
        @csrf
        <div class="mb-rsvp-trap" aria-hidden="true"><label>Leave blank<input name="website" tabindex="-1" autocomplete="off"></label></div>
    @endif
    <span class="mb-rsvp-card-caption">RÉPONSE S'IL VOUS PLAÎT</span>
    <label for="mb-guest-name"><span>Your full name <span aria-hidden="true">*</span></span>
        <input id="mb-guest-name" name="guest_name" value="{{ $oldName }}" required minlength="2" maxlength="120" autocomplete="section-invitee name" placeholder="First and last name">
    </label>
    <fieldset class="mb-rsvp-choices">
        <legend>Will you be joining us? <span aria-hidden="true">*</span></legend>
        <label><input type="radio" name="attendance" value="attending" required @checked($website && old('attendance') === 'attending')><span>Joyfully accepts</span></label>
        <label><input type="radio" name="attendance" value="declined" required @checked($website && old('attendance') === 'declined')><span>Regretfully declines</span></label>
    </fieldset>
    @if($allowPlusOne)
    <div id="mb-rsvp-plus-one" class="mb-plus-one">
        <fieldset class="mb-rsvp-choices">
            <legend>Are you bringing a companion?</legend>
            <label><input type="radio" name="companion_choice" value="alone" @checked(!$withCompanion)><span>Just me</span></label>
            <label><input type="radio" name="companion_choice" value="with_companion" @checked($withCompanion)><span>Me and one companion</span></label>
        </fieldset>
        <div id="mb-companion-details">
            <label for="mb-plus-one-name"><span>Your companion's full name</span>
                <input id="mb-plus-one-name" name="plus_one_name" value="{{ $oldPlusOne }}" minlength="2" maxlength="120" autocomplete="off" autocapitalize="words" spellcheck="false" placeholder="Enter a different person's full name" aria-describedby="mb-companion-help">
            </label>
            <small id="mb-companion-help">Enter your companion's name, not your own.</small>
        </div>
        <small>Maximum of two guests, including you. If attending alone, select Just me.</small>
    </div>
    @endif
    <label for="mb-rsvp-message"><span>A message for the celebrant <small>(optional)</small></span>
        <textarea id="mb-rsvp-message" name="message" maxlength="500" rows="3" placeholder="Write a little note...">{{ $oldMessage }}</textarea>
    </label>
    @if($website)
        <button class="mb-button mb-button-light" type="submit"><span data-submit-label>Send my RSVP</span> @include('debuts.partials.heritage-icon',['icon'=>'envelope'])</button>
        <small>Your response is shared with the invitation host. {{ $allowPlusOne ? 'Please submit one response for yourself and your optional companion.' : 'Please submit one response per invited guest.' }}</small>
    @else
        <button class="mb-button mb-button-light" type="button" disabled>Send my RSVP @include('debuts.partials.heritage-icon',['icon'=>'envelope'])</button>
        <small>Template preview only. Guest responses can be sent on a published invitation.</small>
    @endif
</form>
