<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\InvitationWebsite;
use App\Models\InvitationTemplate;
use Database\Seeders\DebutTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DebutInvitationTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_preview_and_seed_are_idempotent(): void
    {
        $this->seed(DebutTemplateSeeder::class);
        $this->seed(DebutTemplateSeeder::class);
        $this->assertSame(1, InvitationTemplate::where('slug', 'maison-bleu-debut')->count());
        $this->get('/debut-invitation-templates')->assertOk()->assertSee('Maison Bleu');
        $this->get('/templates/debut/maison-bleu-debut/preview')->assertOk()->assertSee('Isabel Grace')->assertSee('noindex,nofollow')->assertSee('The Debut Gazette')->assertSee('mb-gazette-text-only');
    }

    public function test_existing_invitation_photo_import_preserves_answers_and_order(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create();
        $template = InvitationTemplate::where('slug','maison-bleu-debut')->firstOrFail();
        $answers = array_replace(config('debut.sample'), ['debutante_name'=>'Existing Celebrant']);
        $site = \App\Support\DebutInvitation::create($owner,$template,$answers,[],'existing-debut');
        $directory = storage_path('framework/testing/debut-photos-'.\Illuminate\Support\Str::random(10));
        \Illuminate\Support\Facades\File::ensureDirectoryExists($directory);
        try {
            // Create in reverse order; filenames determine final presentation order.
            foreach (['02-second.jpg','01-cover.jpg','03-wide.jpg'] as $name) {
                $file = $name === '03-wide.jpg' ? UploadedFile::fake()->image($name, 600, 400) : UploadedFile::fake()->image($name, 400, 600);
                copy($file->getPathname(),$directory.'/'.$name);
            }
            $this->artisan('debut:photos',['slug'=>$site->slug,'directory'=>$directory,'--owner'=>'wrong@example.test'])->assertFailed();
            $this->assertEmpty($site->fresh()->media);
            $this->artisan('debut:photos',['slug'=>$site->slug,'directory'=>$directory,'--owner'=>$owner->email])->assertSuccessful();
            $site->refresh();
            $this->assertSame($answers,$site->answers);
            $this->assertSame('published',$site->status);
            $this->assertCount(3,$site->media);
            $this->assertSame([[400,600],[400,600],[600,400]], \App\Support\DebutInvitation::photoSizes($site));
            $media = $site->media;
            uasort($media,fn($a,$b)=>$b['position']<=>$a['position']);
            foreach ($media as &$entry) unset($entry['width'], $entry['height']);
            unset($entry);
            $site->update(['media'=>$media]);
            $this->assertSame([[400,600],[400,600],[600,400]], \App\Support\DebutInvitation::photoSizes($site->fresh()));
            $urls = \App\Support\DebutInvitation::photoUrls($site->fresh());
            $positions = array_column(array_values($media),'position');
            $this->assertSame([2,1,0],$positions);
            $cover = array_search(0,array_column($media,'position'),true);
            $this->assertStringContainsString(array_keys($media)[$cover],$urls[0]);
            $this->get('/i/'.$site->slug)->assertOk()
                ->assertSee('data-intro-click-only="true"',false)
                ->assertSee('mb-countdown')
                ->assertSee('Portraits of')
                ->assertSee('mb-gallery-print')
                ->assertSee('Get directions')
                ->assertSee('data-photo-index="2"',false)
                ->assertSee('sg-book-current')
                ->assertSee('data-ticket')
                ->assertSee('mb-heritage-crest')
                ->assertSee('mb-date-ring')
                ->assertSee('data-mb-parallax')
                ->assertSee('data-maison-edition="rsvp-v10"',false)
                ->assertSee('mb-editorial-spread')
                ->assertSee('The Debut Gazette')
                ->assertSee('class="mb-intro-portrait"',false)
                ->assertSee('class="mb-insert-stack"',false)
                ->assertSee('data-mb-scene="gazette"',false)
                ->assertSee('data-maison-gallery="editorial"',false)
                ->assertSee('mb-gallery-wide')
                ->assertSee('--mb-image-ratio:600 / 400')
                ->assertSee('mb-paper-edge')
                ->assertSee('output=embed')
                ->assertSee('https://www.google.com/maps/dir/?api=1')
                ->assertSee('loading="lazy"',false);
            $this->get($urls[0])->assertOk();
        } finally {
            \Illuminate\Support\Facades\File::deleteDirectory($directory);
        }
    }

    public function test_smaller_portraits_are_private_and_cacheable_only_when_published(): void
    {
        if (!function_exists('imagewebp')) $this->markTestSkipped('GD WebP support is required.');
        Storage::fake('local');
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $template = InvitationTemplate::where('slug','maison-bleu-debut')->firstOrFail();
        $site = \App\Support\DebutInvitation::create($owner,$template,config('debut.sample'),[
            UploadedFile::fake()->image('cover.jpg',1200,1600),
        ],'optimized-debut');
        $slot = array_key_first($site->media);
        $path = $site->media[$slot]['path'];
        $variant = \App\Support\DebutPortraits::variantPath($path);
        Storage::disk('local')->assertExists($path);
        Storage::disk('local')->assertExists($variant);
        $size = getimagesize(Storage::disk('local')->path($variant));
        $this->assertSame(900,max($size[0],$size[1]));
        $url = \App\Support\DebutInvitation::photoUrls($site,true)[0];
        $this->assertStringContainsString('variant=album',$url);
        $response = $this->get($url)->assertOk()->assertHeader('Content-Type','image/webp');
        $this->assertStringContainsString('private',$response->headers->get('Cache-Control'));
        $this->assertStringContainsString('max-age=120',$response->headers->get('Cache-Control'));
        $this->get($url,['If-None-Match'=>$response->headers->get('ETag')])->assertStatus(304);
        $this->artisan('debut:optimize-photos',['slug'=>$site->slug,'--owner'=>$other->email])->assertFailed();
        $this->artisan('debut:optimize-photos',['slug'=>$site->slug,'--owner'=>$owner->email])->assertSuccessful();
        $site->update(['status'=>'draft']);
        $this->get($url)->assertNotFound();
        $draft = $this->actingAs($owner)->get($url)->assertOk();
        $this->assertStringContainsString('no-store',$draft->headers->get('Cache-Control'));
        \App\Support\DebutInvitation::replacePhotos($site,[UploadedFile::fake()->image('new.jpg')]);
        Storage::disk('local')->assertMissing($path);
        Storage::disk('local')->assertMissing($variant);
    }

    public function test_create_edit_and_private_photos(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $answers = array_replace(config('debut.sample'), ['debutante_name' => 'Test Celebrant', 'rsvp_contact' => 'guest@example.com']);
        $this->actingAs($owner)->get('/templates/debut/maison-bleu-debut')->assertOk();
        $this->post('/templates/debut/maison-bleu-debut', [
            'answers' => $answers, 'photos' => [UploadedFile::fake()->image('portrait.jpg')],
        ])->assertRedirect();
        $site = InvitationWebsite::where('user_id', $owner->id)->firstOrFail();
        $this->assertSame('published', $site->status);
        $this->get('/i/'.$site->slug)->assertOk()->assertSee('Test Celebrant')->assertDontSee('Isabel Grace');
        $slot = array_key_first($site->media);
        $url = '/i/'.$site->slug.'/debut-photos/'.$slot;
        $this->get($url)->assertOk();
        $this->actingAs($other)->get(route('debut.edit',$site))->assertNotFound();
        $site->update(['status'=>'draft']);
        $this->get($url)->assertNotFound();
        $this->get('/i/'.$site->slug)->assertNotFound();
        $this->actingAs($owner)->get(route('debut.edit',$site))->assertOk();
        $this->get($url)->assertOk();
        $answers['debutante_name']='Updated Celebrant';
        $this->put(route('debut.update',$site), ['answers'=>$answers])->assertRedirect();
        $this->assertSame('Updated Celebrant',$site->fresh()->answers['debutante_name']);
        $this->assertSame($slot,array_key_first($site->fresh()->media));
    }
}
