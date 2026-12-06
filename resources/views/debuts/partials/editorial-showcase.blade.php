@if($countPhotos>1)
<section class="mb-editorial" id="showcase" data-mb-scene="showcase" aria-labelledby="mb-editorial-title">
    <div class="mb-paper-edge mb-paper-edge-top" aria-hidden="true">@include('debuts.partials.paper-edge')</div>
    <div class="mb-editorial-art" data-mb-parallax aria-hidden="true"><span data-mb-art="horizontal">EIGHTEEN &nbsp; / &nbsp; XVIII</span></div>
    <div class="mb-editorial-heading">
        <span class="mb-kicker">The private collection &nbsp; / &nbsp; Chapter XVIII</span>
        <h2 id="mb-editorial-title">A portrait of <em>becoming.</em></h2>
        <p>Every chapter begins with a moment.</p>
    </div>
    <div class="mb-editorial-spread">
        <figure class="mb-editorial-lead" data-mb-reveal="print">
            <div class="mb-editorial-image" data-mb-parallax data-mb-safe-frame style="--mb-image-ratio:{{ $portraitRatio($countPhotos > 3 ? 3 : 1) }}">
                <img src="{{ $albumPhotoList[3] ?? $albumPhotoList[1] }}" data-mb-depth alt="Featured portrait of {{ $name }}" loading="lazy" decoding="async">
            </div>
            <figcaption><span>FIG. I &nbsp; / &nbsp; THE PORTRAIT</span><span>XVIII</span></figcaption>
        </figure>
        <div class="mb-editorial-side">
            <div class="mb-editorial-inscription" data-mb-reveal="inscription">
                @include('debuts.partials.heritage-crest',['crestClass'=>'mb-editorial-crest'])
                <span class="mb-kicker">A new chapter</span>
                <p>Elegance is in<br><em>the details.</em></p>
                <div class="mb-rule">@include('debuts.partials.heritage-icon',['icon'=>'flourish'])</div>
            </div>
            @if($countPhotos>2)
            <figure class="mb-editorial-small" data-mb-reveal="print">
                <div class="mb-editorial-image" data-mb-parallax data-mb-safe-frame style="--mb-image-ratio:{{ $portraitRatio($countPhotos > 4 ? 4 : 0) }}">
                    <img src="{{ $albumPhotoList[4] ?? $albumPhotoList[0] }}" data-mb-depth alt="Another portrait of {{ $name }}" loading="lazy" decoding="async">
                </div>
                <figcaption>FIG. II &nbsp; / &nbsp; THE EDIT</figcaption>
            </figure>
            @endif
        </div>
        <div class="mb-editorial-flourish" aria-hidden="true" data-mb-parallax>
            <svg data-mb-art="vertical" viewBox="0 0 220 300" fill="none" stroke="currentColor" stroke-width=".85" stroke-linejoin="round" stroke-linecap="round">
                <path d="M31 292C68 223 95 169 148 104S188 35 193 8M69 225C32 219 11 187 15 161c34 9 61 29 54 64ZM91 184C51 176 40 146 48 120c33 11 52 31 43 64ZM120 147C86 130 79 103 93 76c25 15 39 39 27 71ZM151 101C125 83 128 58 143 39c20 15 24 39 8 62ZM173 66C156 45 166 18 191 5c11 21 3 46-18 61ZM64 239c11-39 40-53 71-44-7 29-31 45-71 44ZM93 189c11-31 42-43 73-30-12 28-39 38-73 30ZM123 145c16-30 47-36 75-20-14 23-39 30-75 20ZM154 103c12-22 35-29 61-15-12 21-35 25-61 15Z"/>
                <path d="M31 292C38 242 31 203 10 183M89 195c37-25 76-35 117-29M147 107c-4-33-12-49-26-64"/>
                <circle cx="10" cy="183" r="2"/><circle cx="206" cy="166" r="2"/><circle cx="121" cy="43" r="2"/>
            </svg>
        </div>
    </div>
    <p class="mb-editorial-note">MAISON BLEU &nbsp; — &nbsp; THE DEBUT EDITION</p>
    <div class="mb-paper-edge mb-paper-edge-bottom" aria-hidden="true">@include('debuts.partials.paper-edge')</div>
</section>
@endif
