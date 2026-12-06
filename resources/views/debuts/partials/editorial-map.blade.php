@if(filled($address))
<section class="mb-map-section" data-mb-scene="map" aria-labelledby="mb-map-title">
    <div class="mb-map-heading">
        <div><span class="mb-kicker">The destination</span><h3 id="mb-map-title">Find your <em>way there.</em></h3></div>
        @include('debuts.partials.heritage-icon',['icon'=>'pin','iconClass'=>'mb-map-heading-icon'])
    </div>
    <div class="mb-map-card">
        <div class="mb-map-frame">
            @if($website)
                <iframe title="Google Maps: {{ $venue }}" src="https://www.google.com/maps?q={{ rawurlencode(trim($venue.' '.$address)) }}&amp;z=16&amp;output=embed" width="800" height="420" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            @else
                <div class="mb-map-preview">@include('debuts.partials.heritage-icon',['icon'=>'pin'])<span>Venue map appears on your published invitation.</span></div>
            @endif
        </div>
        <div class="mb-map-details">
            <div class="mb-map-address"><span class="mb-kicker">Location</span><h4>{{ $venue }}</h4><p>{{ $address }}</p></div>
            @if($website)<a class="mb-button" href="https://www.google.com/maps/dir/?api=1&amp;destination={{ rawurlencode(trim($venue.' '.$address)) }}" target="_blank" rel="noopener noreferrer">Get directions @include('debuts.partials.heritage-icon',['icon'=>'pin'])</a>@endif
        </div>
    </div>
</section>
@endif
