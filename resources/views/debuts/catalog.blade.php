@extends('layouts.wwyt')
@section('body_class','marketing-v2')
@section('title','Debut Invitation Website Templates | We Want You There')
@section('meta_description','Create an elegant digital invitation website for your 18th birthday. Explore debut designs with editable portraits, event details and a shareable link.')
@push('styles')
@include('marketing.partials.styles')
@endpush
@section('content')
<div class="mkt"><section class="mkt-page-hero"><div class="mkt-wrap"><div class="mkt-kicker">THE DEBUT COLLECTION</div><h1 class="mkt-display">EIGHTEEN. <span class="mkt-serif">A new chapter.</span></h1><p>Beautiful, personal invitation websites for your 18th birthday.</p><a class="mkt-button ghost-light" href="{{ route('marketing.templates') }}">Browse wedding designs</a></div></section>
<section class="mkt-section"><div class="mkt-wrap"><div class="mkt-template-grid">
@forelse($templates as $template)
<article class="mkt-template-card"><div style="min-height:310px;background:#142239;padding:25px;display:grid;place-items:center;color:#e9ddc7;text-align:center"><div style="border:1px solid #b49b67;padding:25px;width:100%;font-family:Georgia,serif"><small style="letter-spacing:.2em">THE EIGHTEENTH CHAPTER</small><div style="font-size:100px;line-height:1.2;color:#b49b67">18</div><div style="font-size:28px">Maison Bleu</div><small>AN INVITATION TO CELEBRATE</small></div></div>
<div class="mkt-template-content"><div class="mkt-kicker red">DEBUT · WEBSITE INVITATION</div><h3>{{ $template->name }}</h3><p>{{ $template->settings['description']??'' }}</p><div class="mkt-template-actions"><a class="mkt-button small ghost" href="{{ route('debut.preview',$template->slug) }}" target="_blank" rel="noopener">Preview</a>@unless($template->is_premium)<a class="mkt-button small" href="{{ route('debut.editor',$template->slug) }}">Use design</a>@endunless</div></div></article>
@empty<p>The debut collection is being prepared.</p>@endforelse
</div></div></section></div>
@endsection
