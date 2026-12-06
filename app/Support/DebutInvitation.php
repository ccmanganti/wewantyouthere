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
        $rules = ['answers' => ['required', 'array:'.implode(',', array_keys(config('debut.fields')))]];
        foreach (config('debut.fields') as $key => [$label, $type, $required]) {
            $rules['answers.'.$key] = [$required ? 'required' : 'nullable', match ($type) {
                'date' => 'date_format:Y-m-d', 'time' => 'date_format:H:i',
                'email' => 'email:rfc', default => 'string',
            }];
            if (in_array($type, ['text', 'textarea', 'email'], true)) {
                $rules['answers.'.$key][] = 'max:'.($type === 'textarea' ? 2000 : 255);
            }
        }
        return $rules;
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
