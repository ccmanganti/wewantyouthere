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
