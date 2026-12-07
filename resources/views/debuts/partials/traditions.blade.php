@if($people)
<section class="mb-traditions mb-section" id="traditions" data-mb-scene="traditions" aria-labelledby="mb-traditions-title">
    <div class="mb-section-heading mb-reveal">
        <span class="mb-kicker">The people who matter</span>
        <h2 id="mb-traditions-title">Celebrating <em>together.</em></h2>
        <p>Those who share in the traditions of this special chapter.</p>
    </div>
    <nav class="mb-traditions-nav" aria-label="Celebration traditions">
        @foreach($people as $key=>$names)
            <a href="#tradition-{{ $key }}">{{ config('debut.fields.'.$key.'.0') }}</a>
        @endforeach
    </nav>
    <div class="mb-traditions-grid">
        @foreach($people as $key=>$names)
            <article id="tradition-{{ $key }}" class="mb-reveal mb-tradition-card" data-tradition="{{ $key }}">
                @include('debuts.partials.heritage-corners')
                <div class="mb-tradition-header">
                    <span class="mb-kicker">The eighteenth chapter</span>
                    <h3>{{ config('debut.fields.'.$key.'.0') }}</h3>
                    <div class="mb-rule">@include('debuts.partials.heritage-icon',['icon'=>'flourish'])</div>
                </div>
                <ol class="mb-participants">
                    @foreach($names as $person)
                        <li>{{ $person }}</li>
                    @endforeach
                </ol>
            </article>
        @endforeach
    </div>
</section>
@endif
