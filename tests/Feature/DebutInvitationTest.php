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
        $this->get('/templates/debut/maison-bleu-debut/preview')->assertOk()->assertSee('Isabel Grace')->assertSee('noindex,nofollow');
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
                $file = UploadedFile::fake()->image($name);
                copy($file->getPathname(),$directory.'/'.$name);
            }
            $this->artisan('debut:photos',['slug'=>$site->slug,'directory'=>$directory,'--owner'=>'wrong@example.test'])->assertFailed();
            $this->assertEmpty($site->fresh()->media);
            $this->artisan('debut:photos',['slug'=>$site->slug,'directory'=>$directory,'--owner'=>$owner->email])->assertSuccessful();
            $site->refresh();
            $this->assertSame($answers,$site->answers);
            $this->assertSame('published',$site->status);
            $this->assertCount(3,$site->media);
            $media = $site->media;
            uasort($media,fn($a,$b)=>$b['position']<=>$a['position']);
            $site->update(['media'=>$media]);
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
                ->assertSee('data-ticket');
            $this->get($urls[0])->assertOk();
        } finally {
            \Illuminate\Support\Facades\File::deleteDirectory($directory);
        }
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
