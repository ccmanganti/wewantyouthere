<?php

namespace App\Http\Controllers;

use App\Models\InvitationTemplate;
use App\Models\InvitationWebsite;
use App\Support\DebutInvitation;
use App\Support\DebutPortraits;
use App\Support\InvitationAccounts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DebutController extends Controller
{
    private function template(string $slug): InvitationTemplate
    {
        return DebutInvitation::templates()->where('slug', $slug)->firstOrFail();
    }

    public function catalog()
    {
        return view('debuts.catalog', ['templates' => DebutInvitation::templates()->orderBy('name')->get()]);
    }

    public function preview(string $slug)
    {
        $template = $this->template($slug);
        $sample = config('debut.sample');
        if (($template->settings['theme'] ?? '') === 'fleur_focus') {
            $sample = array_replace($sample, ['design_theme'=>'fleur_focus','placeholder_photos'=>'1','dress_code'=>'Pink and maroon','color_motif'=>'Dreamy floral pink and maroon','event_time'=>'14:00']);
        }
        return view('debuts.show', ['template' => $template,
            'answers' => $sample, 'website' => null, 'photos' => []]);
    }

    public function editor(Request $request, string $slug)
    {
        $template = $this->template($slug);
        if (! InvitationAccounts::canCreateWebsite($request->user())) {
            return redirect('/app/invitations')->with('status', 'Your free invitation slot is already in use.');
        }
        return view('debuts.editor', ['template' => $template, 'website' => null, 'answers' => ['design_theme'=>$template->settings['theme']??'maison_bleu'], 'photos' => []]);
    }

    public function publish(Request $request, string $slug)
    {
        $template = $this->template($slug);
        abort_if($template->is_premium, 403);
        $data = $request->validate(DebutInvitation::rules() + DebutInvitation::photoRules());
        $website = DebutInvitation::create($request->user(), $template, $data['answers'], $request->file('photos', []));
        return redirect()->route('wedding.show', $website->slug);
    }

    private function owned(Request $request, InvitationWebsite $website): void
    {
        abort_unless(DebutInvitation::supports($website->template)
            && ((int) $website->user_id === (int) $request->user()->id || $request->user()->hasRole('Superadmin')), 404);
    }

    public function edit(Request $request, InvitationWebsite $website)
    {
        $this->owned($request, $website);
        return view('debuts.editor', ['template' => $website->template, 'website' => $website,
            'answers' => $website->answers ?? [], 'photos' => DebutInvitation::photoUrls($website),
            'gallery' => DebutInvitation::gallery($website),
            'adminEditing' => (int) $website->user_id !== (int) $request->user()->id]);
    }

    public function update(Request $request, InvitationWebsite $website)
    {
        $this->owned($request, $website);
        $data = $request->validate(DebutInvitation::rules() + DebutInvitation::photoRules() + DebutInvitation::galleryRules());
        // Retain older optional metadata when an API client omits it.
        $answers = array_replace($website->answers ?? [], $data['answers']);
        if ($request->boolean('manage_gallery')) {
            DebutInvitation::editGallery($website, $answers, $data['photo_order'] ?? [], $data['photo_remove'] ?? [],
                array_filter($request->file('photo_replacements', []) ?? []), $request->file('photos', []) ?? []);
        } else {
            // Backward compatibility with existing whole-gallery imports.
            DebutInvitation::replacePhotos($website, $request->file('photos', []));
            $website->update(['answers' => $answers, 'name' => $answers['debutante_name'].' — Debut']);
        }
        return redirect()->route('debut.edit', $website)->with('status', 'Invitation updated.');
    }

    public function photo(Request $request, string $slug, string $slot)
    {
        $website = InvitationWebsite::with('template.eventType')->where('slug', $slug)->firstOrFail();
        abort_unless(DebutInvitation::supports($website->template), 404);
        abort_unless($website->status === 'published' || (int) $request->user()?->id === (int) $website->user_id
            || $request->user()?->hasRole('Superadmin'), 404);
        abort_unless(preg_match('/^debut_[a-z0-9]{16}$/D', $slot), 404);
        $item = ($website->media ?? [])[$slot] ?? null;
        abort_unless($item && in_array($item['mime'] ?? '', ['image/jpeg', 'image/png', 'image/webp'], true)
            && str_starts_with($item['path'] ?? '', 'wedding-sites/'.$website->id.'/debut/')
            && Storage::disk('local')->exists($item['path']), 404);
        $disk = Storage::disk('local');
        $path = $item['path'];
        $mime = $item['mime'];
        if ($request->query('variant') === 'album' && $disk->exists(DebutPortraits::variantPath($path))) {
            $path = DebutPortraits::variantPath($path);
            $mime = 'image/webp';
        }
        // Only the browser may retain already-published portraits briefly.
        // Drafts remain non-cacheable, and every server request is authorized above.
        $published = $website->status === 'published';
        $response = response()->file($disk->path($path), [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff', 'X-Robots-Tag' => 'noindex',
        ]);
        $response->headers->set('Cache-Control', $published ? 'private, max-age=120, must-revalidate' : 'private, no-store');
        if ($published) {
            $response->setEtag(hash('sha256', $path.'|'.$disk->size($path).'|'.$disk->lastModified($path)));
            $response->isNotModified($request);
        }
        return $response;
    }

    public function showWebsite(InvitationWebsite $website)
    {
        abort_unless($website->status === 'published' && DebutInvitation::supports($website->template), 404);
        return response()->view('debuts.show', ['template' => $website->template, 'website' => $website,
            'answers' => $website->answers ?? [], 'photos' => DebutInvitation::photoUrls($website),
            'albumPhotos' => DebutInvitation::photoUrls($website, true),
            'photoSizes' => DebutInvitation::photoSizes($website)])->header('Cache-Control', 'private, no-store, max-age=0');
    }
}
