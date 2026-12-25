@extends('layouts.wwyt')
@section('title','Customize your debut invitation')
@push('styles')
<style>
.debut-editor{--ink:#19283f;--gold:#9b8050;max-width:1040px;margin:34px auto;padding:0 20px 60px;color:var(--ink)}.debut-editor *{box-sizing:border-box}.debut-editor h1{font:400 clamp(32px,5vw,46px)/1.05 Georgia,serif;margin:8px 0}.debut-editor h2{font:400 23px/1.2 Georgia,serif;margin:0}.debut-editor p{line-height:1.55}.debut-editor .editor-kicker{font-size:10px;font-weight:700;letter-spacing:.16em;color:#8c7043}.debut-editor .editor-head{display:flex;justify-content:space-between;align-items:start;gap:20px;margin-bottom:22px}.debut-editor .editor-links{display:flex;flex-wrap:wrap;gap:12px;margin:10px 0}.debut-editor a{color:#3d536e;text-decoration:underline;text-underline-offset:3px}.debut-editor form{display:grid;gap:16px}.debut-editor .editor-group{border:1px solid #d8cfbd;background:#fffdf8;border-radius:7px;overflow:hidden}.debut-editor summary{cursor:pointer;list-style:none;padding:17px 20px;display:flex;align-items:center;justify-content:space-between;gap:10px}.debut-editor summary::-webkit-details-marker{display:none}.debut-editor summary:after{content:'+';font:22px Georgia,serif;color:var(--gold)}.debut-editor details[open] summary:after{content:'−'}.debut-editor details[open] summary{border-bottom:1px solid #e4dccd}.debut-editor .editor-fields{padding:20px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:17px}.debut-editor label{display:grid;gap:7px;font-size:13px;font-weight:600;min-width:0;align-content:start}.debut-editor input:not([type=checkbox]),.debut-editor textarea,.debut-editor select{width:100%;padding:11px;border:1px solid #cabfae;border-radius:4px;background:#fff;color:#162239;font:16px/1.4 Arial,sans-serif;min-width:0}.debut-editor textarea{resize:vertical}.debut-editor .wide{grid-column:1/-1}.debut-editor .hint{font:400 12px/1.55 Arial,sans-serif;color:#686054;margin:0}.debut-editor .notice{padding:14px 16px;border:1px solid #cbbb9a;background:#f7f1e4;border-radius:4px;font-size:14px;margin:0 0 16px}.debut-editor .notice-error{border-color:#d7a29a;background:#fff1ec;color:#7c3027}.debut-editor .notice ul{margin:5px 0;padding-left:20px}.debut-editor .editor-save{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding:15px 0;border-top:1px solid #dfd5c3}.debut-editor .primary{background:#19283f;color:#fff;border:1px solid #b49b67;padding:14px 25px;border-radius:4px;font-size:14px;font-weight:600;cursor:pointer}.debut-editor .secondary{border:1px solid #bfb19a;background:white;color:var(--ink);padding:7px 11px;border-radius:4px;font-size:12px;cursor:pointer}.debut-editor .secondary:disabled{opacity:.35;cursor:default}.debut-editor .gallery-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}.debut-editor .photo-card{padding:10px;background:#fff;border:1px solid #d9cfbd;border-radius:5px;display:grid;gap:9px;min-width:0}.debut-editor .photo-card.is-removed{opacity:.55;background:#f2ece5}.debut-editor .photo-card img{width:100%;aspect-ratio:4/3;object-fit:contain;background:#eae4d8;border-radius:3px}.debut-editor .photo-top{display:flex;justify-content:space-between;align-items:center;gap:6px;font-size:12px;font-weight:600}.debut-editor .photo-actions{display:flex;gap:5px}.debut-editor .photo-card input[type=file]{font-size:11px;padding:6px}.debut-editor .remove-choice{display:flex;align-items:center;gap:7px;font-size:12px;font-weight:400;color:#7f3930}.debut-editor .remove-choice input{accent-color:#7f3930}.debut-editor .photo-role-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px}.debut-editor .section-choice{display:grid;grid-template-columns:1fr 100px;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #ebe3d5}.debut-editor .section-choice select{font-size:13px}.debut-editor .section-choice label{font-size:13px}.debut-editor .section-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));column-gap:20px}.debut-editor [hidden]{display:none!important}.debut-editor .file-list{font-size:12px;line-height:1.5;color:#686054;margin:0;overflow-wrap:anywhere}.debut-editor .photo-preview-note{font-size:11px;color:#686054}
@media(max-width:720px){.debut-editor{padding-inline:14px}.debut-editor .editor-head{display:block}.debut-editor .editor-fields{grid-template-columns:1fr;padding:15px}.debut-editor summary{padding:15px}.debut-editor .gallery-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.debut-editor .section-list,.debut-editor .photo-role-list{grid-template-columns:1fr}.debut-editor .primary{width:100%}.debut-editor .photo-actions{gap:3px}.debut-editor .secondary{padding:6px 8px}}
@media(max-width:350px){.debut-editor .gallery-grid{grid-template-columns:1fr}}
</style>
@endpush
@section('content')
@php
    $gallery = $gallery ?? [];
    $order = old('photo_order',array_keys($gallery));
    if (!is_array($order) || count($order)!==count($gallery) || array_filter($order,fn($slot)=>!is_string($slot)) || array_diff(array_keys($gallery),$order) || array_diff($order,array_keys($gallery))) $order=array_keys($gallery);
    $removed = old('photo_remove',[]);
    if (!is_array($removed)) $removed=[];
    $value = function ($key,$default='') use ($answers) {
        $input=old('answers.'.$key,data_get($answers,$key,$default));
        return is_scalar($input) ? $input : '';
    };
    $help = [
        'debutante_name'=>'Used for the invitation, newspaper, guest list and RSVP email subject.',
        'display_name'=>'Leave blank to use the full name.',
        'family_members'=>'One additional family member per line. The parent/guardian above is included automatically.',
        'signature_name'=>'Leave blank to use the celebrant’s first name.',
        'monogram'=>'Leave blank to generate initials automatically.',
        'venue_map_query'=>'Optional exact place name or coordinates, e.g. 15.1234, 120.5678. Leave blank to use the venue and address.',
        'rsvp_copy_email'=>'The account owner always receives guest responses. Enter an additional authorized recipient only if they should also receive guest names and messages.',
        'rsvp_plus_one'=>'If enabled, each attending invitee can name one companion. At most two attendees per RSVP.',
        'rsvp_deadline'=>'Displayed to guests as a suggested reply date; it does not close the form.',
        'dress_palette'=>'Optional. One color per line, e.g. Dusty rose: #C58D96. Blank uses recognized color names from the dress code.',
        'motif_palette'=>'Optional. One color per line, e.g. Emerald: #24664D. Blank uses recognized color names from the motif.',
        'gazette_headline'=>'Leave blank to retain the original newspaper headline.',
        'closing_message'=>'Leave blank to retain the original closing message.',
    ];
@endphp
<div class="debut-editor">
    <div class="editor-head">
        <div><p class="editor-kicker">{{ match($answers['design_theme'] ?? $template->settings['theme'] ?? 'maison_bleu') {'velvet_nocturne'=>'Velvet Nocturne','fleur_focus'=>'FLEUR & FOCUS','rose_reverie'=>'ROSE REVERIE',default=>'MAISON BLEU'} }} · THE EIGHTEENTH CHAPTER</p><h1>{{ $website?'Edit your debut':'Create your debut invitation' }}</h1><p class="hint">Personalize the event details, photographs and sections. The signature design and animations remain intact.</p></div>
        <div class="editor-links"><a href="{{ route('debut.preview',$template->slug) }}" target="_blank" rel="noopener">Preview sample</a>
        @if($website && $website->status==='published')<a href="{{ route('wedding.show',$website->slug) }}" target="_blank" rel="noopener">View published invitation</a>@endif
        <a href="{{ ($adminEditing ?? false) ? '/admin/invitation-websites' : '/app/invitations' }}">{{ ($adminEditing ?? false) ? 'Manage invitations' : 'My invitations' }}</a></div>
    </div>
    @if(session('status'))<div class="notice" role="status">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="notice notice-error" role="alert"><strong>Check your changes.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul><p class="hint">For security, selected image files must be selected again after a validation error.</p></div>@endif
    <form id="debut-editor-form" method="post" enctype="multipart/form-data" action="{{ $website?route('debut.update',$website):route('debut.publish',$template->slug) }}">
        @csrf
        @if($website)
            @method('PUT')
            <input type="hidden" name="manage_gallery" value="1">
        @endif
        @foreach(collect(config('debut.fields'))->except('rsvp_contact')->groupBy(fn($field)=>$field[3],true) as $group=>$fields)
        <details class="editor-group" @if(in_array($group,['Celebrant','Event details']) || $errors->any()) open @endif>
            <summary><h2>{{ $group }}</h2></summary>
            <div class="editor-fields">
            @if($group==='Optional traditions')<p class="hint wide">Enter one participant per line, in program order. Existing numbered lists are accepted. Blank sections will not appear.</p>@endif
            @if($group==='Guest information')<p class="hint wide">RSVP notifications are sent to the account owner's email. A separate notification copy is optional. The additional address is never displayed to guests.</p>@endif
            @foreach($fields as $key=>[$label,$type,$required,$section])
            <label @class(['wide'=>$type==='textarea'])>
                <span>{{ $label }}{{ $required?' *':'' }}</span>
                @if($key==='design_theme')
                    <select name="answers[{{ $key }}]">
                        <option value="maison_bleu" @selected($value($key,$template->settings['theme']??'maison_bleu')==='maison_bleu')>Maison Bleu — classic navy and gold</option>
                        <option value="rose_reverie" @selected($value($key,$template->settings['theme']??'maison_bleu')==='rose_reverie')>Rose Reverie — dreamy pink and maroon</option>
                        <option value="velvet_nocturne" @selected($value($key,$template->settings['theme']??'maison_bleu')==='velvet_nocturne')>Velvet Nocturne — vampire velvet</option>
                        <option value="fleur_focus" @selected($value($key,$template->settings['theme']??'maison_bleu')==='fleur_focus')>Fleur &amp; Focus — floral camera experience</option>
                    </select>
                @elseif($key==='placeholder_photos')
                    <select name="answers[{{ $key }}]">
                        <option value="0" @selected((string)$value($key,'0')!=='1')>Off</option>
                        <option value="1" @selected((string)$value($key,'0')==='1')>Fill up to six missing photo positions</option>
                    </select>
                    <span class="hint">Generic artwork only. Upload real portraits to replace the placeholders progressively.</span>
                @elseif($key==='rsvp_plus_one')
                    <select name="answers[{{ $key }}]">
                        <option value="0" @selected((string)$value($key,'0')!=='1')>Invitee only</option>
                        <option value="1" @selected((string)$value($key,'0')==='1')>Invitee + one companion</option>
                    </select>
                @elseif($type==='textarea')
                    <textarea name="answers[{{ $key }}]" rows="3" maxlength="{{ in_array($key,['dress_palette','motif_palette']) ? 600 : 2000 }}" @required($required)>{{ $value($key) }}</textarea>
                @else
                    <input type="{{ $type }}" name="answers[{{ $key }}]" value="{{ $value($key) }}" @required($required) @if(in_array($type,['text','email']))maxlength="{{ $key==='monogram'?6:255 }}"@endif>
                @endif
                @if(isset($help[$key]))<span class="hint">{{ $help[$key] }}</span>@endif
            </label>
            @endforeach
            </div>
        </details>
        @endforeach
        <details class="editor-group" open>
            <summary><h2>Portrait gallery</h2></summary>
            <div class="editor-fields">
                <p class="hint wide">Keep up to 12 JPG, PNG or WebP portraits (8 MB each). Replace individual images, reorder with the arrows, remove unwanted images, or add new ones. Existing photos are kept unless you explicitly replace or remove them.</p>
                @if($gallery)
                <div id="debut-gallery" class="gallery-grid wide">
                    @foreach($order as $slot)
                    <div class="photo-card" data-photo-card>
                        <input type="hidden" name="photo_order[]" value="{{ $slot }}">
                        <div class="photo-top"><span data-photo-number>Photo {{ $loop->iteration }}</span><div class="photo-actions"><button class="secondary" type="button" data-move="-1" aria-label="Move photo earlier">↑</button><button class="secondary" type="button" data-move="1" aria-label="Move photo later">↓</button></div></div>
                        <img src="{{ route('debut.photo',['slug'=>$website->slug,'slot'=>$slot,'variant'=>'album']) }}" alt="Current portrait {{ $loop->iteration }}" loading="lazy">
                        <label>Replace this photo<input type="file" name="photo_replacements[{{ $slot }}]" accept="image/jpeg,image/png,image/webp" data-replace-photo></label>
                        <label class="remove-choice"><input type="checkbox" name="photo_remove[]" value="{{ $slot }}" @checked(in_array($slot,$removed,true)) data-remove-photo> Remove this photo</label>
                    </div>
                    @endforeach
                </div>
                @endif
                <label class="wide">{{ $website?'Add more portraits':'Upload portraits' }}<input id="debut-add-photos" type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple></label>
                <p class="hint wide" id="debut-photo-count">New uploads are appended in the selected file order.</p>
                <p id="debut-new-files" class="file-list wide" aria-live="polite"></p>
            </div>
        </details>
        <details class="editor-group" @if($errors->any()) open @endif>
            <summary><h2>Photo placements</h2></summary>
            <div class="editor-fields">
                <p class="hint wide">Choose the photo number in the gallery's final order, after any removal or reordering. Automatic retains the template's default placements. If a selected number is unavailable, the section uses its automatic photo.</p>
                <div class="photo-role-list wide">
                    @foreach(config('debut.photo_roles') as $key=>$label)
                        <label>{{ $label }}<select name="answers[photo_roles][{{ $key }}]">
                            <option value="0" @selected((int)$value('photo_roles.'.$key,0)===0)>Automatic</option>
                            @for($number=1;$number<=12;$number++)<option value="{{ $number }}" @selected((int)$value('photo_roles.'.$key,0)===$number)>Photo {{ $number }}</option>@endfor
                        </select></label>
                    @endforeach
                </div>
            </div>
        </details>
        <details class="editor-group" @if($errors->any()) open @endif>
            <summary><h2>Optional sections</h2></summary>
            <div class="editor-fields">
                <p class="hint wide">Hide any optional creative section without removing its data. Essential invitation details and the RSVP form always remain available. Photo-dependent sections appear when enough photographs are present.</p>
                <div class="section-list wide">
                    @foreach(config('debut.sections') as $key=>$label)
                    <div class="section-choice"><label for="section-{{ $key }}">{{ $label }}</label><select id="section-{{ $key }}" name="answers[sections][{{ $key }}]"><option value="1" @selected((string)$value('sections.'.$key,'1')!=='0')>Show</option><option value="0" @selected((string)$value('sections.'.$key,'1')==='0')>Hide</option></select></div>
                    @endforeach
                </div>
            </div>
        </details>
        <div class="editor-save"><p class="hint">Published invitations can be viewed by anyone with the link. Unpublish from My Invitations.</p><button class="primary" type="submit">{{ $website?'Save invitation':'Publish invitation' }}</button></div>
    </form>
</div>
<script>
(()=>{
    const grid=document.getElementById('debut-gallery');
    const add=document.getElementById('debut-add-photos');
    const count=document.getElementById('debut-photo-count');
    const list=document.getElementById('debut-new-files');
    const cards=()=>grid?[...grid.querySelectorAll('[data-photo-card]')]:[];
    function sync(){
        const items=cards();
        let kept=0;
        items.forEach((card,i)=>{
            const remove=card.querySelector('[data-remove-photo]');
            const replacement=card.querySelector('[data-replace-photo]');
            card.classList.toggle('is-removed',remove.checked);
            card.querySelector('[data-photo-number]').textContent=remove.checked?'Removed':'Photo '+(++kept);
            replacement.disabled=remove.checked;
            if(remove.checked)replacement.value='';
            card.querySelector('[data-move="-1"]').disabled=i===0;
            card.querySelector('[data-move="1"]').disabled=i===items.length-1;
        });
        const files=[...add.files];
        count.textContent=(kept+files.length)+' / 12 portraits after saving. New uploads are appended in selection order.';
        list.textContent=files.map((file,i)=>'Photo '+(kept+i+1)+': '+file.name).join(' · ');
        add.setCustomValidity(kept+files.length>12?'Keep at most 12 portraits. Remove some existing photos or select fewer files.':'');
    }
    grid?.addEventListener('click',event=>{
        const button=event.target.closest('[data-move]');
        if(!button)return;
        const card=button.closest('[data-photo-card]');
        if(button.dataset.move==='-1'&&card.previousElementSibling)grid.insertBefore(card,card.previousElementSibling);
        else if(button.dataset.move==='1'&&card.nextElementSibling)grid.insertBefore(card.nextElementSibling,card);
        sync();
    });
    grid?.addEventListener('change',sync);
    add.addEventListener('change',sync);
    sync();
})();
</script>
@endsection
