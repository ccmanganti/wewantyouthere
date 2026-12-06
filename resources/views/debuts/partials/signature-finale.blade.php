@if($countPhotos>3)
<section class="sg-finale" data-mb-parallax data-mb-safe-frame data-mb-scene="finale" aria-label="Final editorial portrait">
 <div class="sg-finale-pin"><div class="sg-finale-photo"><img src="{{ $photoList[$countPhotos-1] }}" alt="Final celebrant portrait" data-mb-depth loading="lazy" decoding="async"></div><div class="sg-finale-curtain sg-left" aria-hidden="true"></div><div class="sg-finale-curtain sg-right" aria-hidden="true"></div><div class="sg-finale-copy"><span>THE EIGHTEENTH CHAPTER</span><h2>Here’s to <em>what comes next.</em></h2><a href="#rsvp">Join the celebration @include('debuts.partials.heritage-icon',['icon'=>'down'])</a></div></div>
</section>
@endif
