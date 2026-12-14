<section class="mb-gazette mb-section" id="gazette" data-mb-scene="gazette" aria-labelledby="mb-gazette-title">
    <div class="mb-gazette-paper">
        <div class="mb-gazette-masthead">
            <div class="mb-gazette-edition"><span>{{ $editionName }} PRESS</span><span>COMMEMORATIVE EDITION</span><span>VOL. XVIII &nbsp; NO. 018</span></div>
            <div class="mb-gazette-title-row">
                @include('debuts.partials.heritage-crest',['crestClass'=>'mb-gazette-crest'])
                <h2 id="mb-gazette-title">The Debut Gazette</h2>
                <span class="mb-gazette-roman" aria-hidden="true">XVIII</span>
            </div>
            <div class="mb-gazette-edition mb-gazette-dateline"><span>THE EIGHTEENTH CHAPTER</span><span>{{ $date?->format('l, F j, Y') ?? 'Special edition' }}</span><span>PRIVATE CELEBRATION</span></div>
        </div>
        <div class="mb-gazette-headline"><span class="mb-kicker">The society pages</span><h3>{{ filled($answers['gazette_headline'] ?? null) ? $answers['gazette_headline'] : 'Introducing a new chapter.' }}</h3><p>{{ $name }} &nbsp; / &nbsp; {{ $answers['event_title'] ?? '18th Birthday' }}</p></div>
        <div class="mb-gazette-columns {{ $countPhotos ? '' : 'mb-gazette-text-only' }}">
            @if($countPhotos)
                <figure class="mb-gazette-portrait">
                    <img src="{{ $albumPhotoList[$gazetteIndex] }}" style="aspect-ratio:{{ $portraitRatio($gazetteIndex) }}" alt="Commemorative portrait of {{ $name }}" loading="lazy" decoding="async">
                    <figcaption>PLATE XVIII &nbsp; / &nbsp; FROM THE PORTRAIT COLLECTION</figcaption>
                </figure>
            @endif
            <div class="mb-gazette-story">
                <span class="mb-kicker">An invitation to celebrate</span>
                <p class="mb-gazette-dropcap">{{ $answers['host_message'] ?? 'You are cordially invited to celebrate this special milestone.' }}</p>
                <div class="mb-gazette-rule"></div>
                <h4>On the calendar</h4>
                @if($date)<p><strong>{{ $date->format('F j, Y') }}</strong>@if($time('call_time'))<br>Guest arrival: {{ $time('call_time') }}@endif @if($time('event_time'))<br>Program: {{ $time('event_time') }}@endif</p>@endif
                @if(filled($venue))<h4>At the venue</h4><p>{{ $venue }}<br>{{ $address }}</p>@endif
                <a class="mb-gazette-link" href="#rsvp">Kindly reply @include('debuts.partials.heritage-icon',['icon'=>'right'])</a>
            </div>
        </div>
        <div class="mb-gazette-footer"><span>KEEPSAKE EDITION</span><span>{{ $editionName }} &nbsp; · &nbsp; XVIII</span></div>
    </div>
</section>
