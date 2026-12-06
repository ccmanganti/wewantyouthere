@extends('layouts.wwyt')
@section('title','Customize your debut invitation')
@push('styles')
<style>
.debut-editor{max-width:820px;margin:40px auto;padding:0 18px 60px;color:#162239}.debut-editor h1{font:42px Georgia,serif}.debut-editor form{display:grid;gap:19px}.debut-editor fieldset{border:1px solid #d2c6ac;padding:24px;background:#fffdf8;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}.debut-editor legend{font:25px Georgia,serif;padding:0 8px}.debut-editor label{display:grid;gap:7px;font-size:13px;font-weight:600}.debut-editor input,.debut-editor textarea{width:100%;box-sizing:border-box;padding:11px;border:1px solid #cabfae;border-radius:4px;font:15px Arial,sans-serif}.debut-editor button{background:#142239;color:white;border:1px solid #b49b67;padding:16px;cursor:pointer}.debut-editor .wide{grid-column:1/-1}.debut-editor .thumbs{display:flex;flex-wrap:wrap;gap:10px}.debut-editor .thumbs img{width:85px;height:110px;object-fit:cover}.debut-editor .hint{font-size:13px;color:#645e53;line-height:1.5}@media(max-width:600px){.debut-editor fieldset{grid-template-columns:1fr;padding:18px}}
</style>
@endpush
@section('content')
<div class="debut-editor"><p>MAISON BLEU · THE EIGHTEENTH CHAPTER</p><h1>{{ $website?'Edit your debut':'Create your debut invitation' }}</h1><p>Midnight navy, brushed gold and ivory. Make the celebration yours.</p>
<p><a href="{{ route('debut.preview',$template->slug) }}" target="_blank" rel="noopener">Preview sample design</a> @if($website&&$website->status==='published') · <a href="{{ route('wedding.show',$website->slug) }}">View invitation</a>@endif</p>
@if($errors->any())<div role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="post" enctype="multipart/form-data" action="{{ $website?route('debut.update',$website):route('debut.publish',$template->slug) }}">@csrf @if($website)@method('PUT')@endif
@foreach(collect(config('debut.fields'))->groupBy(fn($field)=>$field[3],true) as $group=>$fields)
<fieldset><legend>{{ $group }}</legend>@foreach($fields as $key=>[$label,$type,$required,$section])
<label @if($type==='textarea')class="wide"@endif>{{ $label }}{{ $required?' *':'' }}
@if($type==='textarea')<textarea name="answers[{{ $key }}]" rows="3" maxlength="2000" @required($required)>{{ old('answers.'.$key,$answers[$key]??'') }}</textarea>
@else<input type="{{ $type }}" name="answers[{{ $key }}]" value="{{ old('answers.'.$key,$answers[$key]??'') }}" @required($required) @if(in_array($type,['text','email']))maxlength="255"@endif>@endif
</label>@endforeach</fieldset>
@endforeach
<fieldset><legend>Portrait gallery</legend><label class="wide">Upload portraits (up to 12)<input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple></label>
<p class="hint wide">First image is the cover portrait. Upload JPG, PNG or WebP, up to 8 MB each. Selecting new photos replaces the existing gallery. Leave blank to keep your current gallery.</p>
@if($photos)<div class="thumbs wide">@foreach($photos as $url)<img src="{{ $url }}" alt="Current portrait {{ $loop->iteration }}">@endforeach</div>@endif
</fieldset>
<button type="submit">{{ $website?'Save invitation':'Publish invitation' }}</button>
<p class="hint">Published invitations can be viewed by anyone who has the link. Your invitation can be unpublished from My Invitations.</p>
</form></div>
@endsection
