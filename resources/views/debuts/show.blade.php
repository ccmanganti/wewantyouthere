@php
    $name = trim($answers['debutante_name'] ?? '');
    $displayName = filled($answers['display_name'] ?? null) ? $answers['display_name'] : $name;
    $first = filled($answers['signature_name'] ?? null) ? $answers['signature_name'] : \Illuminate\Support\Str::before($name, ' ');
    $initials = collect(preg_split('/\s+/u', $name, -1, PREG_SPLIT_NO_EMPTY))->take(3)->map(fn($word) => mb_strtoupper(mb_substr($word,0,1)))->implode('');
    if (filled($answers['monogram'] ?? null)) $initials = $answers['monogram'];
    $section = fn(string $key) => (string)($answers['sections'][$key] ?? '1') !== '0';
    $date = null;
    $start = null;
    try {
        if (filled($answers['event_date'] ?? null)) {
            $date = \Carbon\CarbonImmutable::parse($answers['event_date'], 'Asia/Manila')->startOfDay();
            $start = $date->setTimeFromTimeString($answers['event_time'] ?? '00:00');
        }
    } catch (\Throwable $ignored) {}
    $time = function ($key) use ($answers) {
        try { return filled($answers[$key] ?? null) ? \Carbon\CarbonImmutable::parse($answers[$key])->format('g:i A') : ''; }
        catch (\Throwable $e) { return ''; }
    };
    $venue = $answers['venue_name'] ?? '';
    $address = $answers['venue_address'] ?? '';
    $mapQuery = filled($answers['venue_map_query'] ?? null) ? trim($answers['venue_map_query']) : trim($venue.' '.$address);
    $deadline = null;
    try { if (filled($answers['rsvp_deadline'] ?? null)) $deadline = \Carbon\CarbonImmutable::parse($answers['rsvp_deadline'],'Asia/Manila'); } catch (\Throwable $ignored) {}
    $attire = $answers['dress_code'] ?? '';
    $motif = $answers['color_motif'] ?? '';
    $dressSwatches = \App\Support\DebutInvitation::palette($answers['dress_palette'] ?? null,$attire);
    $motifSwatches = \App\Support\DebutInvitation::palette($answers['motif_palette'] ?? null,$motif);
    $people = [];
    foreach (config('debut.traditions',[]) as $key) {
        $value=$answers[$key] ?? null;
        if (!is_string($value) || !filled($value) || in_array(strtolower(trim($value)),['n/a','none','not applicable'],true)) continue;
        $lines=preg_split('/\R/u',trim($value)) ?: [];
        $names=[];
        foreach ($lines as $line) {
            $line=trim(preg_replace('/^\s*\d{1,3}[.)]\s+/u','',$line) ?? $line);
            if ($line!=='') $names[]=$line;
        }
        if ($names) $people[$key]=$names;
    }
    $family=array_filter(array_map('trim',preg_split('/\R/u',trim(($answers['parent_name']??'')."\n".($answers['family_members']??''))) ?: []),fn($person)=>$person!=='');
    $family=array_values(array_unique($family));
    $photoList = array_values($photos ?? []);
    $countPhotos = count($photoList);
    $albumPhotoList = array_values($albumPhotos ?? $photoList);
    if (count($albumPhotoList) !== $countPhotos) $albumPhotoList = $photoList;
    $photoSizeList = array_values($photoSizes ?? []);
    if ((string)($answers['placeholder_photos'] ?? '0') === '1') {
        while (count($photoList) < 6) {
            $position = count($photoList);
            [$placeholder, $size] = \App\Support\DebutPlaceholderPortraits::at($position);
            $photoList[] = $placeholder;
            $albumPhotoList[] = $placeholder;
            $photoSizeList[$position] = $size;
        }
        $countPhotos = count($photoList);
    }
    $portraitRatio = function (int $index, string $fallback = '2 / 3') use ($photoSizeList) {
        $size = $photoSizeList[$index] ?? null;
        return $size && $size[0] > 0 && $size[1] > 0 ? ((int)$size[0]).' / '.((int)$size[1]) : $fallback;
    };
    $isWide = fn(int $index) => isset($photoSizeList[$index][0], $photoSizeList[$index][1]) ? $photoSizeList[$index][0] > $photoSizeList[$index][1] : $index === 2;
    $wideIndex = $countPhotos > 2 ? 2 : 0;
    foreach ($photoSizeList as $index => $size) {
        if ($size && $size[0] > $size[1] && isset($photoList[$index])) { $wideIndex = $index; break; }
    }
    // Selections reference the numbered gallery order. Automatic defaults
    // reproduce the existing invitation exactly; removed/out-of-range
    // selections safely fall back rather than leaving broken images.
    $photoRole = function (string $role, int $fallback) use ($answers,$countPhotos) {
        $selection=(int)($answers['photo_roles'][$role] ?? 0);
        return $selection>=1 && $selection<=$countPhotos ? $selection-1 : max(0,min($fallback,$countPhotos-1));
    };
    $coverIndex=$photoRole('cover',0);
    $openerIndex=$photoRole('opener',$coverIndex);
    $letterIndex=$photoRole('letter',1);
    $showcasePrimary=$photoRole('showcase_primary',$countPhotos>3?3:1);
    $showcaseSecondary=$photoRole('showcase_secondary',$countPhotos>4?4:0);
    $gazetteIndex=$photoRole('gazette',5);
    $wideIndex=$photoRole('cinema',$wideIndex);
    $finaleIndex=$photoRole('finale',$countPhotos-1);
    $monthFirst = $date?->startOfMonth();
    $firstWeekday = $monthFirst?->dayOfWeek ?? 0;
    $daysInMonth = $date?->daysInMonth ?? 0;
    $ics = $start && $date ? ['title'=>$name.' — '.($answers['event_title']??'18th Birthday'),'start'=>$start->utc()->format('Ymd\THis\Z'),'venue'=>$venue.', '.$address] : null;
@endphp
@if(($answers['design_theme'] ?? '') === 'velvet_nocturne')
@include('debuts.velvet-nocturne')
@elseif(($answers['design_theme'] ?? $template->settings['theme'] ?? '') === 'fleur_focus')
@include('debuts.fleur-focus')
@else
@php
    $isRoseReverie = ($answers['design_theme'] ?? '') === 'rose_reverie';
    $editionName = $isRoseReverie ? 'ROSE REVERIE' : 'MAISON BLEU';
    $isAfternoon = $isRoseReverie && (int)substr($answers['event_time'] ?? '18:00',0,2) < 17;
    $occasion = $isAfternoon ? 'celebration' : 'evening';
@endphp
<!doctype html>
<html lang="en" @if($isRoseReverie) data-debut-theme="rose_reverie" @endif>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="robots" content="noindex,nofollow">
<meta name="theme-color" content="{{ $isRoseReverie ? '#551e35' : '#101c30' }}">
<meta name="wwyt-design" content="maison-bleu-plus-one-v13">
<title>{{ $answers['debutante_name'] ?? 'Debut' }} | The Eighteenth Chapter</title>
@include('debuts.partials.maison-bleu-styles')
@include('debuts.partials.signature-styles')
@include('debuts.partials.motion-polish-styles')
@include('debuts.partials.heritage-styles')
@include('debuts.partials.editorial-styles')
@include('debuts.partials.gazette-styles')
@include('debuts.partials.duet-styles')
@include('debuts.partials.traditions-styles')
@if($isRoseReverie) @include('debuts.partials.rose-reverie-styles') @endif
<style>.mb-custom-note,.mb-letter-body,.mb-traditions-grid article p,.mb-gift p,.mb-gazette-story p{white-space:pre-line;overflow-wrap:anywhere}.mb-rsvp-deadline{font-weight:600}.mb-hero h1,.mb-letter-border strong,.mb-gazette-headline h3{overflow-wrap:anywhere}</style>
</head>
<body>

@if(!$website)<div class="mb-preview">{{ $editionName }} · Illustrative design preview</div>@endif

<main id="mb-main" data-maison-edition="plus-one-v13">
    <header class="mb-hero" id="top">
        <div class="mb-hero-photo" data-mb-parallax data-mb-safe-frame>
            @if($countPhotos)
                <img src="{{ $photoList[$coverIndex] }}" alt="Celebrant portrait" data-mb-depth fetchpriority="high" decoding="async">
            @else
                <div class="mb-hero-monogram" aria-hidden="true"><span>{{ $initials ?: 'XVIII' }}</span><small>THE EIGHTEENTH CHAPTER</small></div>
            @endif
            <div class="mb-photo-caption"><span>THE PORTRAIT</span><span>FIG. 01 / XVIII</span></div>
        </div>
        <div class="mb-hero-copy">
            @if($isRoseReverie) @include('debuts.partials.rose-petals') @endif
            @include('debuts.partials.heritage-corners')
            <div class="mb-overline"><span>PRIVATE INVITATION</span><span>EST. XVIII</span></div>
            <div class="mb-hero-inner">
                <span class="mb-kicker">{{ $isAfternoon ? 'A day to remember' : 'An evening to remember' }}</span>
                @include('debuts.partials.heritage-crest',['crestClass'=>'mb-hero-crest'])
                <div class="mb-xviii" aria-hidden="true">XVIII</div>
                <h1>{{ $displayName }}</h1>
                <div class="mb-rule">@include('debuts.partials.heritage-icon',['icon'=>'flourish'])</div>
                <p class="mb-hero-sub">{{ $answers['event_title'] ?? 'A celebration of eighteen.' }}</p>
                @if($date)<p class="mb-date">{{ $date->format('l, F j, Y') }}</p>@endif
                <a class="mb-button mb-button-light" href="#celebration">Discover the {{ $occasion }} @include('debuts.partials.heritage-icon',['icon'=>'down'])</a>
            </div>
            <div class="mb-overline mb-overline-bottom"><span>THE EIGHTEENTH CHAPTER</span><span>NO. 018</span></div>
        </div>
    </header>

    <nav class="mb-nav" aria-label="Invitation sections">
        <a class="mb-nav-mark" href="#top" aria-label="Back to top">{{ $initials ?: 'XVIII' }} <span>·</span> 18</a>
        <div><a href="#celebration">Invitation</a><a href="#details">Details</a><a href="#venue">Venue</a>@if($countPhotos>1 && $section('gallery'))<a href="#portraits">Portraits</a>@endif<a href="#rsvp">RSVP</a></div><span class="mb-reading-progress" aria-hidden="true"></span>
    </nav>

    <section class="mb-letter-section mb-section mb-deckled-letter" id="celebration" data-mb-scene="letter">
        <div class="mb-letter-photo mb-reveal">
            @if($countPhotos>1)
                <figure class="mb-print"><img style="aspect-ratio:{{ $portraitRatio($letterIndex) }}" src="{{ $photoList[$letterIndex] }}" alt="Celebrant editorial portrait" loading="lazy" decoding="async"><figcaption>THE EIGHTEENTH CHAPTER &nbsp; · &nbsp; 01</figcaption></figure>
            @else
                <div class="mb-paper-monogram"><span>XVIII</span><small>A NEW CHAPTER</small></div>
            @endif
        </div>
        <article class="mb-letter-copy mb-reveal">
            <div class="mb-letter-stamp" aria-hidden="true">@include('debuts.partials.heritage-icon',['icon'=>'botanical'])</div>
            <span class="mb-kicker">01 / The invitation</span>
            <h2>To the next<br><em>beautiful chapter.</em></h2>
            <div class="mb-rule">@include('debuts.partials.heritage-icon',['icon'=>'flourish'])</div>
            <p class="mb-letter-body">{{ $answers['host_message'] ?? 'You are cordially invited to celebrate my eighteenth birthday.' }}</p>
            @if($family)
                <div class="mb-parent">
                    <span class="mb-kicker">Together with my family</span>
                    @foreach($family as $person)
                        <span class="mb-family-name">{{ $person }}</span>
                    @endforeach
                </div>
            @endif
            <p class="mb-signature">{{ $first ?: $name }}</p>
            <span class="mb-kicker">With love, always</span>
        </article>
    </section>

    @if($section('showcase'))
        @include('debuts.partials.editorial-showcase')
    @endif
    @if($section('gazette'))
        @include('debuts.partials.gazette')
    @endif
    @if($section('album'))
        @include('debuts.partials.signature-album')
    @endif
    @if($date)
    <section class="mb-calendar-section mb-section mb-deckled-calendar" id="details" data-mb-scene="calendar">
        <div class="mb-section-heading mb-reveal"><span class="mb-kicker">02 / Save the date</span><h2>Circle the date.</h2><p>One {{ $isAfternoon ? 'day' : 'evening' }}. A lifetime of memories.</p></div>
        <div class="mb-calendar-layout">
            <article class="mb-calendar mb-reveal" data-mb-ornament>
                @include('debuts.partials.heritage-corners')
                <div class="mb-cal-header"><h3>{{ $date->format('F') }}</h3><span>{{ $date->year }}</span></div>
                <div class="mb-cal-grid" aria-label="{{ $date->format('F Y') }} calendar">
                    @foreach(['S','M','T','W','T','F','S'] as $day)<span class="mb-weekday">{{ $day }}</span>@endforeach
                    @for($blank=0;$blank<$firstWeekday;$blank++)<span aria-hidden="true"></span>@endfor
                    @for($day=1;$day<=$daysInMonth;$day++)
                        <span @class(['mb-cal-day','mb-cal-selected'=>$day===$date->day]) @if($day===$date->day) aria-current="date" aria-label="Celebration date {{ $date->format('F j, Y') }}" @endif>{{ $day }}@if($day===$date->day)<svg class="mb-date-ring" viewBox="0 0 48 48" aria-hidden="true" focusable="false"><path d="M25 3C37 2 45 10 45 23C45 37 35 45 23 45C10 45 3 36 3 24C3 11 12 3 25 3C31 3 36 5 39 8" pathLength="1"/></svg>@endif</span>
                    @endfor
                </div>
                <p class="mb-cal-note">@include('debuts.partials.heritage-icon',['icon'=>'calendar']) {{ $date->format('l, F j, Y') }}</p>
            </article>
            <div class="mb-calendar-copy mb-reveal">
                <span class="mb-kicker">The countdown</span>
                <h3>Until we <em>celebrate.</em></h3>
                @if($start)
                <div class="mb-countdown" id="mb-countdown" data-target="{{ $start->toIso8601String() }}">
                    @foreach(['Days','Hours','Minutes','Seconds'] as $unit)<div><strong data-unit="{{ strtolower($unit) }}">—</strong><span>{{ $unit }}</span></div>@endforeach
                </div>
                <p id="mb-countdown-note" class="mb-muted" aria-live="polite">Counting down to the program start, Philippine time.</p>
                @endif
                @if($ics)<button class="mb-button" type="button" id="mb-calendar-download" data-calendar="{{ json_encode($ics, JSON_UNESCAPED_UNICODE) }}">Add to calendar @include('debuts.partials.heritage-icon',['icon'=>'calendar'])</button>@endif
            </div>
        </div>
    </section>
    @endif

    @if($countPhotos>2 && $section('cinema'))
    <section class="mb-cinematic mb-deckled-photo" data-mb-parallax data-mb-scene="cinema" data-mb-safe-frame style="--mb-image-ratio:{{ $portraitRatio($wideIndex, '3 / 2') }}" aria-label="A portrait of the celebrant">
        <img src="{{ $photoList[$wideIndex] }}" alt="Editorial landscape feature" data-mb-depth loading="lazy" decoding="async">
        <div class="mb-paper-edge mb-paper-edge-top" aria-hidden="true">@include('debuts.partials.paper-edge')</div><div class="mb-paper-edge mb-paper-edge-bottom" aria-hidden="true">@include('debuts.partials.paper-edge')</div><div class="mb-cinematic-edge" aria-hidden="true"></div><div class="mb-cinematic-caption"><span>CHAPTER XVIII</span><span>The art of becoming.</span><span>THE DEBUT EDITION</span></div>
    </section>
    @endif

    <section class="mb-schedule-section mb-section" data-mb-scene="schedule" @unless($date)id="details"@endunless>
        <div class="mb-section-heading mb-reveal"><span class="mb-kicker">03 / The {{ $occasion }}</span><h2>Meet me there.</h2><p>A special occasion shared with the people who matter.</p></div>
        <div class="mb-schedule-layout">
            <article class="mb-schedule mb-reveal">
                <span class="mb-kicker">The schedule</span>
                @if($time('call_time'))<div class="mb-timeline"><div class="mb-timeline-number">@include('debuts.partials.heritage-icon',['icon'=>'clock'])</div><div><span class="mb-time">{{ $time('call_time') }}</span><h3>Guest arrival</h3><p>Kindly arrive by the call time.</p></div></div>@endif
                @if($time('event_time'))<div class="mb-timeline"><div class="mb-timeline-number">@include('debuts.partials.heritage-icon',['icon'=>'toast'])</div><div><span class="mb-time">{{ $time('event_time') }}</span><h3>Program begins</h3><p>Let the celebration begin.</p></div></div>@endif
                @if(filled($answers['schedule_note'] ?? null))<p class="mb-custom-note">{{ $answers['schedule_note'] }}</p>@endif
            </article>
            <article class="mb-venue mb-reveal" id="venue">
                @include('debuts.partials.heritage-corners')
                <span class="mb-kicker">The venue</span>
                <div class="mb-venue-crest" aria-hidden="true">@include('debuts.partials.heritage-icon',['icon'=>'venue'])</div>
                <h3>{{ $venue }}</h3>
                <p>{{ $address }}</p>
                @if(filled($address))<a class="mb-button mb-button-light" href="https://www.google.com/maps/dir/?api=1&amp;destination={{ rawurlencode($mapQuery) }}" target="_blank" rel="noopener noreferrer">Get directions @include('debuts.partials.heritage-icon',['icon'=>'pin'])</a>@endif
            </article>
        </div>
        @if($section('map'))
        @include('debuts.partials.editorial-map')
    @endif
    </section>

    @if($section('ticket'))
        @include('debuts.partials.signature-ticket')
    @endif
    @if(filled($attire)||filled($motif)||$dressSwatches||$motifSwatches)
    <section class="mb-attire-section mb-section" data-mb-scene="attire">
        <div class="mb-section-heading mb-reveal"><span class="mb-kicker">04 / The dress edit</span><h2>Elegance, <em>in good company.</em></h2><p>Dress for a memorable {{ $occasion }}.</p></div>
        <div class="mb-attire-layout">
            @if(filled($attire)||$dressSwatches)<article class="mb-swatch-card mb-reveal"><span class="mb-kicker mb-icon-label">@include('debuts.partials.heritage-icon',['icon'=>'attire']) Guest dress code</span><h3>{{ \Illuminate\Support\Str::before($attire,' (') }}</h3>
                @if(str_contains($attire,' ('))<p>{{ trim(\Illuminate\Support\Str::after($attire,' ('),')') }}</p>@endif
                @if($dressSwatches)<div class="mb-swatches" data-mb-ornament>@foreach($dressSwatches as $label=>$hex)<div><i style="--swatch:{{ $hex }}"></i><span>{{ $label }}</span></div>@endforeach</div>@endif
            </article>@endif
            @if(filled($motif)||$motifSwatches)<article class="mb-swatch-card mb-reveal"><span class="mb-kicker mb-icon-label">@include('debuts.partials.heritage-icon',['icon'=>'palette']) The event motif</span><h3>{{ $motif }}</h3>
                @if($motifSwatches)<div class="mb-swatches" data-mb-ornament>@foreach($motifSwatches as $label=>$hex)<div><i style="--swatch:{{ $hex }}"></i><span>{{ $label }}</span></div>@endforeach</div>@endif
            </article>@endif
        </div>
    </section>
    @endif

    @if($section('gallery'))
        @include('debuts.partials.editorial-gallery')
    @endif

    @include('debuts.partials.traditions')

    @if($section('finale'))
        @include('debuts.partials.signature-finale')
    @endif
    <section class="mb-rsvp mb-section mb-deckled-rsvp" id="rsvp" data-mb-scene="reply">
        <div class="mb-rsvp-inner mb-reveal">
            @include('debuts.partials.heritage-corners')
            @include('debuts.partials.heritage-crest',['crestClass'=>'mb-rsvp-heritage'])
            <span class="mb-kicker">06 / Kindly reply</span>
            <h2>Will I <em>see you there?</em></h2>
            <p class="mb-custom-note">{{ filled($answers['rsvp_note'] ?? null) ? $answers['rsvp_note'] : 'It would mean so much to share this '. $occasion .' with you.' }}</p>
            @if($deadline)<p class="mb-rsvp-deadline">Kindly reply by {{ $deadline->format('F j, Y') }}.</p>@endif
            @include('debuts.partials.rsvp-form')
            @if(filled($answers['gift_message']??null))<div class="mb-gift"><span class="mb-kicker mb-icon-label">@include('debuts.partials.heritage-icon',['icon'=>'gift']) A note on gifts</span><p>{{ $answers['gift_message'] }}</p></div>@endif
        </div>
    </section>
    <footer class="mb-footer" data-mb-scene="farewell">@include('debuts.partials.heritage-crest',['crestClass'=>'mb-footer-crest'])<span class="mb-kicker">The eighteenth chapter</span><p class="mb-signature">{{ $first ?: $name }}</p>@if($date)<span>{{ $date->format('d · m · Y') }}</span>@endif
        <div>@if($website)<a href="{{ route('wedding.qr',['slug'=>$website->slug,'download'=>1]) }}">Download QR</a><span> · </span>@endif<a href="#top">Back to top</a><span> · </span><button type="button" id="mb-replay">Replay invitation</button></div>
    </footer>
</main>

<div class="mb-intro" id="mb-intro" hidden data-intro-click-only="true" data-rsvp-return="{{ $website && session('debut_rsvp_return') ? '1' : '0' }}" role="dialog" aria-modal="true" aria-label="Sealed debut invitation">
    @if($isRoseReverie) @include('debuts.partials.rose-petals') @endif
    <div class="mb-intro-art" aria-hidden="true">@include('debuts.partials.heritage-corners')</div>
    <div class="mb-intro-top"><span>{{ $editionName }}</span><span>PRIVATE CORRESPONDENCE</span></div>
    <div class="mb-intro-stage">
        <p class="mb-intro-heading">An invitation <em>to celebrate.</em></p>
        <button class="mb-envelope" id="mb-open" type="button" aria-label="Open the sealed invitation">
            <span class="mb-envelope-back" aria-hidden="true"></span>
            <span class="mb-flap-open" aria-hidden="true"></span>
            <span class="mb-insert-stack"><span class="mb-intro-letter"><span class="mb-letter-border"><span class="mb-letter-crest">{{ $initials ?: 'XVIII' }}</span><small>YOU ARE CORDIALLY INVITED</small><strong>{{ $displayName }}</strong><span class="mb-letter-date">{{ $date?->format('F j, Y') }}</span><span class="mb-letter-bottom">THE EIGHTEENTH CHAPTER</span></span></span>
            @if($countPhotos)
            <span class="mb-intro-portrait" aria-hidden="true">
                <span class="mb-intro-portrait-print">
                    <img src="{{ $albumPhotoList[$openerIndex] }}" alt="" loading="eager" decoding="async" fetchpriority="high">
                    <span>{{ $first ?: $name }} &nbsp; · &nbsp; XVIII</span>
                </span>
            </span>
            @endif
            </span>
            <span class="mb-envelope-pocket" aria-hidden="true"></span>
            <span class="mb-envelope-flap" aria-hidden="true"></span>
            <span class="mb-wax" aria-hidden="true"><span>{{ $initials ?: '18' }}</span></span>
        </button>
        <p class="mb-open-caption">@include('debuts.partials.heritage-icon',['icon'=>'flourish']) Tap the seal to open @include('debuts.partials.heritage-icon',['icon'=>'flourish'])</p>
    </div>
    <div class="mb-intro-bottom"><span>NO. 018</span><span>SEALED WITH LOVE</span></div>
</div>

<dialog id="mb-lightbox" class="mb-lightbox" aria-label="Portrait viewer">
    <button class="mb-lb-close" type="button" aria-label="Close portrait">@include('debuts.partials.heritage-icon',['icon'=>'close'])</button>
    <button class="mb-lb-prev" type="button" aria-label="Previous portrait">@include('debuts.partials.heritage-icon',['icon'=>'left'])</button>
    <img alt="Enlarged celebrant portrait">
    <button class="mb-lb-next" type="button" aria-label="Next portrait">@include('debuts.partials.heritage-icon',['icon'=>'right'])</button>
    <span class="mb-lb-count" aria-live="polite"></span>
</dialog>
@include('debuts.partials.visible-motion')
@include('debuts.partials.maison-bleu-script')
@include('debuts.partials.signature-script')
@include('debuts.partials.heritage-motion')
@include('debuts.partials.gazette-motion')
</body>
</html>

@endif
