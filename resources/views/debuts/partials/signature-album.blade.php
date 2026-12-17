@if($countPhotos>2)
<section class="sg-album mb-section" data-mb-scene="album" aria-labelledby="sg-album-title">
 <div class="sg-album-heading"><span class="mb-kicker">From the private collection</span><h2 id="sg-album-title">A study in <em>eighteen.</em></h2><p>Explore the pages of a new chapter.</p></div>
 <div class="sg-book" id="sg-book">
  <div class="sg-book-spread">
   <div class="sg-book-left"><span class="mb-kicker">{{ $editionName }} / VOL. XVIII</span>@include('debuts.partials.heritage-crest',['crestClass'=>'mb-book-crest'])<span class="sg-book-roman">XVIII</span><p>The portrait<br>collection.</p><span class="mb-kicker">A moment in time</span></div>
   <div class="sg-book-right"><div class="sg-book-image"><img id="sg-book-current" class="sg-book-page" src="{{ $albumPhotoList[3] ?? $albumPhotoList[0] }}" alt="Featured portrait" loading="lazy" decoding="async"></div><span class="sg-page-number" id="sg-page-number">01</span></div>
  </div>

 </div>
 <div class="sg-book-controls" hidden aria-label="Portrait album controls"><button type="button" data-book-step="-1" aria-label="Previous portrait">@include('debuts.partials.heritage-icon',['icon'=>'left'])</button><span id="sg-book-status" aria-live="polite">01 / {{ str_pad($countPhotos,2,'0',STR_PAD_LEFT) }}</span><button type="button" data-book-step="1" aria-label="Next portrait">@include('debuts.partials.heritage-icon',['icon'=>'right'])</button></div>
 <div hidden id="sg-book-sources" data-images="{{ json_encode(array_values(array_merge(array_slice($albumPhotoList,3),array_slice($albumPhotoList,0,3)))) }}"></div>
</section>
@endif
