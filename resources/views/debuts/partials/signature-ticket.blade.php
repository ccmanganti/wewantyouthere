@if($date)
<section class="sg-ticket-section mb-section" data-mb-scene="ticket">
 <div class="sg-album-heading"><span class="mb-kicker">Reserved for you</span><h2>Your invitation <em>to the {{ $occasion }}.</em></h2><p>A keepsake for the eighteenth chapter.</p></div>
 <article class="sg-ticket" data-ticket>
  <div class="sg-ticket-main"><span class="mb-kicker">PRIVATE EVENT / ADMIT GUEST</span>@include('debuts.partials.heritage-crest',['crestClass'=>'mb-ticket-crest'])<h3>{{ $name }}</h3><p>{{ $answers['event_title'] ?? '18th Birthday' }}</p><div class="sg-ticket-details"><div><small>DATE</small><strong>{{ $date->format('d M Y') }}</strong></div><div><small>PROGRAM</small><strong>{{ $time('event_time') }}</strong></div></div><p class="sg-ticket-venue">{{ $venue }}</p></div>
  <div class="sg-ticket-stub"><span class="mb-kicker">NO. 018</span><span class="sg-ticket-18">18</span><span class="mb-kicker">THE DEBUT EDITION</span><div class="sg-ticket-lines" aria-hidden="true"></div><a href="#rsvp">Kindly reply @include('debuts.partials.heritage-icon',['icon'=>'down'])</a></div>
 </article>
 <p class="sg-ticket-note">An invitation keepsake, not a separate admission requirement.</p>
</section>
@endif
