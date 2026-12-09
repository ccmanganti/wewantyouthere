<div class="wwyt-rsvp-pagebar" data-rsvp-pagination="{{ $position }}">
    <p class="wwyt-rsvp-page-summary">
        @if($responses->total())
            Showing {{ $responses->firstItem() }}–{{ $responses->lastItem() }} of {{ $responses->total() }} responses
        @else
            No responses to display.
        @endif
    </p>
    @if($responses->hasPages())
        @php
            $current = $responses->currentPage();
            $last = $responses->lastPage();
            $pages = array_values(array_unique(array_merge([1], range(max(1,$current-1),min($last,$current+1)), [$last])));
            sort($pages);
        @endphp
        <nav class="wwyt-rsvp-pagination" aria-label="Guest list pagination, {{ $position }}">
            @if($responses->onFirstPage())
                <span class="wwyt-rsvp-page-button" aria-disabled="true" aria-label="Previous page"><span aria-hidden="true">‹</span>&nbsp; Previous</span>
            @else
                <a class="wwyt-rsvp-page-button" href="{{ $responses->previousPageUrl() }}" rel="prev" aria-label="Previous page"><span aria-hidden="true">‹</span>&nbsp; Previous</a>
            @endif
            <span class="wwyt-rsvp-page-numbers">
                @foreach($pages as $index=>$number)
                    @if($index>0 && $number>$pages[$index-1]+1)
                        <span class="wwyt-rsvp-page-gap" aria-hidden="true">…</span>
                    @endif
                    @if($number===$current)
                        <span class="wwyt-rsvp-page-number" aria-current="page" aria-label="Page {{ $number }}">{{ $number }}</span>
                    @else
                        <a class="wwyt-rsvp-page-number" href="{{ $responses->url($number) }}" aria-label="Page {{ $number }}">{{ $number }}</a>
                    @endif
                @endforeach
            </span>
            <span class="wwyt-rsvp-page-indicator">Page {{ $current }} of {{ $last }}</span>
            @if($responses->hasMorePages())
                <a class="wwyt-rsvp-page-button" href="{{ $responses->nextPageUrl() }}" rel="next" aria-label="Next page">Next &nbsp;<span aria-hidden="true">›</span></a>
            @else
                <span class="wwyt-rsvp-page-button" aria-disabled="true" aria-label="Next page">Next &nbsp;<span aria-hidden="true">›</span></span>
            @endif
        </nav>
    @endif
</div>
