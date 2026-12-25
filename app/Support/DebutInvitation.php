<?php

namespace App\Support;

use App\Models\InvitationTemplate;
use App\Models\InvitationWebsite;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class DebutInvitation
{
    public static function templates(): Builder
    {
        return InvitationTemplate::with('eventType')->where('status', 'published')
            ->where('settings->renderer', 'builtin_debut')
            ->whereHas('eventType', fn ($q) => $q->where('slug', 'debut')->where('is_active', true));
    }

    public static function supports(?InvitationTemplate $template): bool
    {
        return $template && $template->eventType?->slug === 'debut'
            && ($template->settings['renderer'] ?? '') === 'builtin_debut';
    }

    public static function rules(): array
    {
        $rules = ['answers' => ['required', 'array:'.implode(',', array_merge(array_keys(config('debut.fields')), ['sections','photo_roles']))]];
        foreach (config('debut.fields') as $key => [$label, $type, $required]) {
            $rules['answers.'.$key] = [$required ? 'required' : 'nullable', match ($type) {
                'date' => 'date_format:Y-m-d', 'time' => 'date_format:H:i',
                'email' => 'email:rfc', default => 'string',
            }];
            if (in_array($type, ['text', 'textarea', 'email'], true)) {
                $rules['answers.'.$key][] = 'max:'.($type === 'textarea' ? 2000 : 255);
            }
        }
        $rules['answers.design_theme'] = ['sometimes', 'nullable', 'in:maison_bleu,rose_reverie,fleur_focus,velvet_nocturne'];
        $rules['answers.placeholder_photos'] = ['sometimes', 'nullable', 'in:0,1'];
        $rules['answers.rsvp_plus_one'] = ['sometimes', 'nullable', 'in:0,1'];
        $rules['answers.monogram'] = ['nullable','string','max:6'];
        $rules['answers.sections'] = ['sometimes','array:'.implode(',',array_keys(config('debut.sections')))];
        $rules['answers.sections.*'] = ['required','in:0,1'];
        $rules['answers.photo_roles'] = ['sometimes','array:'.implode(',',array_keys(config('debut.photo_roles')))];
        $rules['answers.photo_roles.*'] = ['required','integer','min:0','max:12'];
        foreach (['dress_palette','motif_palette'] as $field) {
            $rules['answers.'.$field] = ['bail','nullable','string','max:600',function ($attribute,$value,$fail) {
                foreach (preg_split('/\R/u', trim($value)) as $line) {
                    if (trim($line) !== '' && !preg_match('/^\s*[^:#\r\n]{1,40}\s*:\s*#[0-9a-fA-F]{6}\s*$/uD',$line)) {
                        $fail('Use one color per line, for example: Dusty rose: #C58D96.');
                        return;
                    }
                }
            }];
        }
        return $rules;
    }

    public static function allowsPlusOne(array $answers): bool
    {
        return in_array($answers['rsvp_plus_one'] ?? null, ['1', 1, true], true);
    }

    public static function galleryRules(): array
    {
        $upload = array_replace(self::photoRules()['photos.*'],[0=>'nullable']);
        return [
            'manage_gallery'=>['sometimes','in:1'],
            'photo_order'=>['sometimes','array','max:12'],
            'photo_order.*'=>['required','string','regex:/^debut_[a-z0-9]{16}$/D','distinct'],
            'photo_remove'=>['sometimes','array','max:12'],
            'photo_remove.*'=>['required','string','regex:/^debut_[a-z0-9]{16}$/D','distinct'],
            'photo_replacements'=>['sometimes','array','max:12'],
            'photo_replacements.*'=>$upload,
        ];
    }

    /** The ordered stable photo IDs are shared by all debut designs. */
    public static function gallery(InvitationWebsite $website): array
    {
        $media = array_filter($website->media ?? [],fn($slot)=>preg_match('/^debut_[a-z0-9]{16}$/D',$slot),ARRAY_FILTER_USE_KEY);
        uasort($media, fn($a,$b)=>($a['position']??PHP_INT_MAX)<=>($b['position']??PHP_INT_MAX));
        return $media;
    }

    public static function palette(?string $custom, string $text): array
    {
        $colors=[];
        foreach (preg_split('/\R/u', trim($custom ?? '')) as $line) {
            if (preg_match('/^\s*([^:#\r\n]{1,40})\s*:\s*(#[0-9a-fA-F]{6})\s*$/uD',$line,$m)) $colors[trim($m[1])]=$m[2];
        }
        if ($colors) return array_slice($colors,0,12,true);
        $known=['Light blue'=>'#b8d0e4','Cream'=>'#f4e8cf','Beige'=>'#cbb69b','Black'=>'#15171c','Navy blue'=>'#162740','Silver'=>'#b8bcc3','White'=>'#faf9f4','Gold'=>'#b99a58','Dusty rose'=>'#c58d96','Blush'=>'#e5b5b7','Pink'=>'#e3a4ba','Burgundy'=>'#762b3c','Maroon'=>'#702f3b','Red'=>'#b94148','Sage green'=>'#a8b39b','Olive'=>'#85865b','Emerald'=>'#24664d','Green'=>'#678b60','Lavender'=>'#b6a6d3','Purple'=>'#79578f','Champagne'=>'#e5d3b2','Brown'=>'#8c6c50','Gray'=>'#97999c','Peach'=>'#eabca5','Blue'=>'#4675a7','Ivory'=>'#f9f1dd'];
        $remaining=mb_strtolower($text);
        foreach ($known as $label=>$hex) {
            $pattern='/\b'.preg_quote(mb_strtolower($label),'/').'\b/u';
            if (preg_match($pattern,$remaining)) {
                $colors[$label]=$hex;
                $remaining=preg_replace($pattern,' ',$remaining);
            }
        }
        return $colors;
    }

    private static function savePortrait(InvitationWebsite $website, $upload, array &$added): string
    {
        $slot='debut_'.Str::lower(Str::random(16));
        $mime=$upload->getMimeType();
        $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
        if (!$ext) throw new RuntimeException('Unsupported portrait format.');
        $path=$upload->storeAs('wedding-sites/'.$website->id.'/debut',$slot.'.'.$ext,'local');
        if (!$path) throw new RuntimeException('Unable to save portrait.');
        $added[$slot]=['path'=>$path,'mime'=>$mime,'position'=>0];
        $size=@getimagesize(Storage::disk('local')->path($path));
        $added[$slot]['width']=(int)($size[0]??0);
        $added[$slot]['height']=(int)($size[1]??0);
        DebutPortraits::optimize($path);
        return $slot;
    }

    private static function deletePortrait(InvitationWebsite $website, array $entry): void
    {
        $path=$entry['path']??'';
        if (str_starts_with($path,'wedding-sites/'.$website->id.'/debut/') && !str_contains($path,'..')) {
            Storage::disk('local')->delete([$path,DebutPortraits::variantPath($path)]);
        }
    }

    /**
     * Owner editing: keep untouched files, replace individual images using new
     * immutable IDs, reorder or remove existing slots, and append new uploads.
     * Commit the answer and media changes together before deleting old files.
     */
    public static function editGallery(InvitationWebsite $website, array $answers, array $order, array $remove, array $replacements, array $uploads): void
    {
        $added=[];$retired=[];
        try {
            DB::transaction(function () use ($website,$answers,$order,$remove,$replacements,$uploads,&$added,&$retired) {
                $locked=InvitationWebsite::query()->lockForUpdate()->findOrFail($website->id);
                $current=self::gallery($locked);
                $slots=array_keys($current);
                if (array_diff(array_merge($order,$remove,array_keys($replacements)),$slots)
                    || count($order)!==count($slots) || array_diff($slots,$order)
                    || array_intersect($remove,array_keys($replacements))) {
                    throw ValidationException::withMessages(['photos'=>'The gallery changed or conflicting changes were selected. Reload the editor and try again.']);
                }
                if (count($slots)-count($remove)+count($uploads)>12) {
                    throw ValidationException::withMessages(['photos'=>'Keep at most 12 portraits. Remove some existing photos before adding more.']);
                }
                $media=array_diff_key($locked->media??[],$current);
                $position=0;
                foreach ($order as $slot) {
                    if (in_array($slot,$remove,true)) { $retired[]=$current[$slot]; continue; }
                    if (isset($replacements[$slot])) {
                        $retired[]=$current[$slot];
                        $newSlot=self::savePortrait($locked,$replacements[$slot],$added);
                        $media[$newSlot]=array_replace($added[$newSlot],['position'=>$position++]);
                    } else {
                        $media[$slot]=array_replace($current[$slot],['position'=>$position++]);
                    }
                }
                foreach ($uploads as $upload) {
                    $slot=self::savePortrait($locked,$upload,$added);
                    $media[$slot]=array_replace($added[$slot],['position'=>$position++]);
                }
                $locked->update(['answers'=>$answers,'name'=>$answers['debutante_name'].' — Debut','media'=>$media]);
            });
        } catch (\Throwable $e) {
            foreach ($added as $entry) self::deletePortrait($website,$entry);
            throw $e;
        }
        foreach ($retired as $entry) self::deletePortrait($website,$entry);
    }

    public static function photoRules(): array
    {
        return ['photos' => ['nullable', 'array', 'max:12'], 'photos.*' => [
            'required', 'image', 'mimes:jpeg,png,webp', 'max:8192', 'dimensions:max_width=8000,max_height=8000',
        ]];
    }

    public static function create(User $owner, InvitationTemplate $template, array $answers, array $photos = [], ?string $slug = null, bool $publish = true, bool $enforceQuota = true): InvitationWebsite
    {
        if (!self::supports($template) || $template->is_premium) {
            throw new RuntimeException('This debut design is unavailable for free creation.');
        }
        if ($slug === null) {
            do {
                $slug = Str::limit(Str::slug($answers['debutante_name']) ?: 'debut', 52, '').'-'.Str::lower(Str::random(8));
            } while (InvitationWebsiteManager::slugTaken($slug));
        }
        $website = DB::transaction(function () use ($owner, $template, $answers, $slug, $enforceQuota) {
            $owner = User::query()->lockForUpdate()->findOrFail($owner->id);
            if ($enforceQuota && !InvitationAccounts::canCreateWebsite($owner)) {
                throw ValidationException::withMessages(['answers.debutante_name' => 'Your invitation limit has been reached.']);
            }
            if (InvitationWebsiteManager::slugTaken($slug)) {
                throw ValidationException::withMessages(['slug' => 'This invitation link is already in use.']);
            }
            return InvitationWebsite::create([
                'user_id' => $owner->id, 'invitation_template_id' => $template->id,
                'name' => $answers['debutante_name'].' — Debut', 'slug' => $slug,
                'answers' => $answers, 'status' => 'draft',
            ]);
        });
        try {
            self::replacePhotos($website, $photos);
            if ($publish) $website->update(['status' => 'published']);
        } catch (\Throwable $e) {
            Storage::disk('local')->deleteDirectory('wedding-sites/'.$website->id.'/debut');
            $website->delete();
            throw $e;
        }
        return $website->fresh();
    }

    // New uploads replace the existing gallery. No uploads = keep it intact.
    public static function replacePhotos(InvitationWebsite $website, array $uploads): void
    {
        if (!$uploads) return;
        $media = $website->media ?? [];
        $added = [];
        try {
            foreach (array_values($uploads) as $position => $upload) {
                $slot = 'debut_'.Str::lower(Str::random(16));
                $mime = $upload->getMimeType();
                $ext = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'][$mime] ?? null;
                if (!$ext) throw new RuntimeException('Unsupported portrait format.');
                $path = $upload->storeAs('wedding-sites/'.$website->id.'/debut', $slot.'.'.$ext, 'local');
                if (!$path) throw new RuntimeException('Unable to save portrait.');
                $size = @getimagesize(Storage::disk('local')->path($path));
                $added[$slot] = ['path' => $path, 'mime' => $mime, 'position' => $position,
                    'width' => (int)($size[0] ?? 0), 'height' => (int)($size[1] ?? 0)];
                DebutPortraits::optimize($path);
            }
            $website->update(['media' => array_replace(array_filter($media, fn ($key) => !str_starts_with($key, 'debut_'), ARRAY_FILTER_USE_KEY), $added)]);
        } catch (\Throwable $e) {
            foreach ($added as $entry) Storage::disk('local')->delete([$entry['path'], DebutPortraits::variantPath($entry['path'])]);
            throw $e;
        }
        foreach ($media as $key => $entry) {
            if (str_starts_with($key, 'debut_') && isset($entry['path'])) Storage::disk('local')->delete([$entry['path'], DebutPortraits::variantPath($entry['path'])]);
        }
    }

    /**
     * Match the exact photoUrls order. Read headers only for older uploads
     * without saved dimensions; never decode or resize on a guest request.
     */
    public static function photoSizes(InvitationWebsite $website): array
    {
        $sizes = [];
        $media = $website->media ?? [];
        uasort($media, fn ($a, $b) => ($a['position'] ?? PHP_INT_MAX) <=> ($b['position'] ?? PHP_INT_MAX));
        foreach ($media as $slot => $entry) {
            if (!preg_match('/^debut_[a-z0-9]{16}$/D', $slot)) continue;
            $width = (int)($entry['width'] ?? 0);
            $height = (int)($entry['height'] ?? 0);
            if (($width < 1 || $height < 1) && str_starts_with($entry['path'] ?? '', 'wedding-sites/'.$website->id.'/debut/')) {
                $path = Storage::disk('local')->path($entry['path']);
                if (is_file($path)) {
                    $size = @getimagesize($path);
                    $width = (int)($size[0] ?? 0);
                    $height = (int)($size[1] ?? 0);
                }
            }
            $sizes[] = $width > 0 && $height > 0 ? [$width, $height] : null;
        }
        return $sizes;
    }

    public static function photoUrls(InvitationWebsite $website, bool $album = false): array
    {
        $urls = [];
        $media = $website->media ?? [];
        uasort($media, fn ($a, $b) => ($a['position'] ?? PHP_INT_MAX) <=> ($b['position'] ?? PHP_INT_MAX));
        foreach ($media as $slot => $entry) {
            if (!preg_match('/^debut_[a-z0-9]{16}$/D', $slot)) continue;
            $params = ['slug' => $website->slug, 'slot' => $slot];
            if ($album && isset($entry['path']) && Storage::disk('local')->exists(DebutPortraits::variantPath($entry['path']))) {
                $params['variant'] = 'album';
            }
            $urls[] = route('debut.photo', $params);
        }
        return $urls;
    }
}
