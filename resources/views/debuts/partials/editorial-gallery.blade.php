@if($countPhotos>1)
<section class="mb-gallery-section mb-section mb-editorial-gallery" id="portraits" data-maison-gallery="editorial" data-mb-scene="gallery">
    <div class="mb-gallery-art" data-mb-parallax aria-hidden="true"><span data-mb-art="horizontal">THE COLLECTION</span></div>
    <div class="mb-section-heading mb-reveal"><span class="mb-kicker">05 / The portrait collection</span><h2>Portraits of <em>eighteen.</em></h2><p>Moments, captured at the start of a new chapter.</p></div>
    <div class="mb-gallery-index"><span>THE PRIVATE COLLECTION</span><span>{{ str_pad($countPhotos,2,'0',STR_PAD_LEFT) }} PORTRAITS &nbsp; / &nbsp; XVIII</span></div>
    <div class="mb-gallery">
        @foreach($photoList as $index=>$url)
        <a @class(['mb-gallery-print', 'mb-gallery-wide' => $isWide($index)]) data-mb-scene="gallery-print" href="{{ $url }}" data-photo-index="{{ $index }}" aria-label="Enlarge portrait {{ $index+1 }}">
            <div class="mb-gallery-image" style="--mb-image-ratio:{{ $portraitRatio($index, $isWide($index) ? '3 / 2' : '2 / 3') }}">
                <img src="{{ $albumPhotoList[$index] ?? $url }}" alt="Celebrant portrait {{ $index+1 }}" loading="lazy" decoding="async">
                <span class="mb-gallery-view">@include('debuts.partials.heritage-icon',['icon'=>'expand'])</span>
            </div>
            <span class="mb-gallery-label"><span>FIG. {{ str_pad($index+1,2,'0',STR_PAD_LEFT) }}</span><span>CHAPTER XVIII</span></span>
        </a>
        @endforeach
    </div>
    <p class="mb-gallery-note">@include('debuts.partials.heritage-icon',['icon'=>'expand']) Select any portrait to view the complete photograph.</p>
</section>
@endif
