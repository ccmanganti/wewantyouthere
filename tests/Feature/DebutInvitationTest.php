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

    public function test_fleur_focus_is_a_separate_template_with_preserved_guest_features(): void
    {
        $this->seed(DebutTemplateSeeder::class);
        $this->assertSame(1, InvitationTemplate::where('slug','fleur-focus-debut')->count());
        $this->get('/debut-invitation-templates')->assertOk()->assertSee('Fleur & Focus');
        $this->get('/templates/debut/fleur-focus-debut/preview')->assertOk()
            ->assertSee('data-fleur-edition="camera-bloom-v1"',false)
            ->assertDontSee('The film rolls continuously. Pause, swipe or use the arrows to explore.')->assertSee('ff-roll')->assertSee('ff-contact')->assertSee('data-fleur-motion="continuous-film-v3"',false)
            ->assertSee('id="ff-toggle"',false)->assertDontSee('The Debut Gazette');
        $owner = User::factory()->create();
        $template = InvitationTemplate::where('slug','fleur-focus-debut')->firstOrFail();
        $site = \App\Support\DebutInvitation::create($owner,$template,array_replace(config('debut.sample'),['design_theme'=>'fleur_focus']),[],'fleur-test');
        $this->get('/i/'.$site->slug)->assertOk()->assertSee('ff-camera')->assertSee('mb-countdown')->assertSee('mb-rsvp-form')->assertSee('Get directions')->assertDontSee('The Debut Gazette');
        $this->actingAs($owner)->get(route('debut.edit',$site))->assertOk()->assertSee('Fleur & Focus');
        $this->get('/templates/debut/maison-bleu-debut/preview')->assertOk()->assertSee('The Debut Gazette')->assertDontSee('data-fleur-edition',false);
    }

    public function test_rose_reverie_is_per_invitation_and_placeholders_are_optional(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create();
        $template = InvitationTemplate::where('slug','maison-bleu-debut')->firstOrFail();
        $classic = \App\Support\DebutInvitation::create($owner,$template,config('debut.sample'),[],'classic-theme');
        $rose = \App\Support\DebutInvitation::create($owner,$template,array_replace(config('debut.sample'),[
            'design_theme'=>'rose_reverie','placeholder_photos'=>'1','event_time'=>'14:00',
        ]),[],'rose-theme',true,false);
        $this->get('/i/'.$classic->slug)->assertOk()
            ->assertDontSee('data-debut-theme="rose_reverie"',false)
            ->assertSee('mb-hero-monogram');
        $this->get('/i/'.$rose->slug)->assertOk()
            ->assertSee('data-debut-theme="rose_reverie"',false)
            ->assertSee('ROSE REVERIE')
            ->assertSee('2:00 PM')
            ->assertSee('A day to remember')
            ->assertSee('data:image/svg+xml;base64,',false)
            ->assertSee('sg-book-current')
            ->assertSee('data-photo-index="5"',false);
        $this->assertEmpty($rose->fresh()->media);
        $this->actingAs($owner)->get(route('debut.edit',$rose))->assertOk()->assertSee('Rose Reverie');
        $this->put(route('debut.update',$rose),[
            'answers'=>array_replace($rose->answers,['placeholder_photos'=>'0']),
        ])->assertRedirect();
        $this->get('/i/'.$rose->slug)->assertOk()->assertSee('mb-hero-monogram')
            ->assertDontSee('data:image/svg+xml;base64,',false);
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
                ->assertSee('data-maison-edition="plus-one-v13"',false)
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

    public function test_reusable_debut_editor_saves_independent_event_details_and_optional_sections(): void
    {
        Storage::fake('local');
        $firstOwner=User::factory()->create();
        $secondOwner=User::factory()->create();
        $template=InvitationTemplate::where('slug','maison-bleu-debut')->firstOrFail();
        $first=\App\Support\DebutInvitation::create($firstOwner,$template,array_replace(config('debut.sample'),['debutante_name'=>'First Celebrant']),[],'first-debut');
        $second=\App\Support\DebutInvitation::create($secondOwner,$template,array_replace(config('debut.sample'),['debutante_name'=>'Second Celebrant']),[],'second-debut');
        $answers=array_replace($first->answers,[
            'debutante_name'=>'Updated Celebrant',
            'display_name'=>'The New Name',
            'signature_name'=>'Dearest',
            'monogram'=>'DC',
            'parent_name'=>'The Family',
            'event_title'=>'A beautiful debut',
            'event_date'=>'2027-08-15',
            'call_time'=>'15:30',
            'event_time'=>'16:00',
            'venue_name'=>'New Venue',
            'venue_address'=>'New Street, Philippines',
            'venue_map_query'=>'15.1234, 120.5678',
            'schedule_note'=>"Cocktail hour\nDinner service",
            'dress_code'=>'Formal',
            'color_motif'=>'Custom palette',
            'dress_palette'=>'Dusty rose: #C58D96',
            'motif_palette'=>'Emerald: #24664D',
            'rsvp_deadline'=>'2027-08-01',
            'rsvp_note'=>'Kindly confirm your attendance.',
            'rsvp_copy_email'=>'authorized@example.test',
            'gift_message'=>'Books are welcome.',
            'host_message'=>'A personalized invitation message.',
            'eighteen_roses'=>"First Rose\nSecond Rose",
            'eighteen_gifts'=>'A special participant',
            'gazette_headline'=>'A personal headline',
            'sections'=>['gazette'=>'1','ticket'=>'0','gallery'=>'0','map'=>'0'],
        ]);
        $this->actingAs($firstOwner)->get(route('debut.edit',$first))->assertOk()
            ->assertSee('Photo placements')->assertSee('Optional sections')
            ->assertSee('Additional RSVP notification email')
            ->assertSee('name="manage_gallery"',false);
        $this->put(route('debut.update',$first),['answers'=>$answers,'manage_gallery'=>'1'])->assertRedirect();
        $this->assertSame('Second Celebrant',$second->fresh()->answers['debutante_name']);
        $this->assertSame('Updated Celebrant',$first->fresh()->answers['debutante_name']);
        $this->assertSame('first-debut',$first->fresh()->slug);
        $this->get('/i/first-debut')->assertOk()
            ->assertSee('The New Name')->assertSee('Dearest')->assertSee('The Family')
            ->assertSee('A beautiful debut')->assertSee('August 15, 2027')
            ->assertSee('3:30 PM')->assertSee('4:00 PM')
            ->assertSee('New Venue')->assertSee('New Street, Philippines')
            ->assertSee('15.1234%2C%20120.5678',false)
            ->assertSee('Cocktail hour')->assertSee('Dinner service')
            ->assertSee('Dusty rose')->assertSee('#C58D96')->assertSee('Emerald')
            ->assertSee('Kindly reply by August 1, 2027')
            ->assertSee('Kindly confirm your attendance.')
            ->assertSee('Books are welcome.')->assertSee('A personalized invitation message.')
            ->assertSee('First Rose')->assertSee('A special participant')
            ->assertSee('A personal headline')
            ->assertDontSee('authorized@example.test')
            ->assertDontSee('<section class="sg-ticket-section',false)
            ->assertDontSee('<iframe title="Google Maps:',false);
        $this->get('/i/second-debut')->assertOk()->assertSee('Second Celebrant')->assertDontSee('The New Name')->assertDontSee('New Venue');
        $this->actingAs($secondOwner)->put(route('debut.update',$first),['answers'=>$answers])->assertNotFound();
    }

    public function test_individual_photo_replacement_removal_order_and_role_selection(): void
    {
        Storage::fake('local');
        $owner=User::factory()->create();
        $template=InvitationTemplate::where('slug','maison-bleu-debut')->firstOrFail();
        $site=\App\Support\DebutInvitation::create($owner,$template,config('debut.sample'),[
            UploadedFile::fake()->image('one.jpg',400,600),
            UploadedFile::fake()->image('two.jpg',400,600),
            UploadedFile::fake()->image('three.jpg',600,400),
        ],'editable-debut');
        $original=\App\Support\DebutInvitation::gallery($site);
        [$one,$two,$three]=array_keys($original);
        $answers=array_replace($site->answers,['photo_roles'=>['cover'=>2,'opener'=>1,'letter'=>3,'gazette'=>1]]);
        $this->actingAs($owner)->put(route('debut.update',$site),[
            'answers'=>$answers,'manage_gallery'=>'1','photo_order'=>[$three,$one,$two],
            'photo_remove'=>[$two],
            'photo_replacements'=>[$one=>UploadedFile::fake()->image('replacement.jpg',450,600),$three=>null],
            'photos'=>[UploadedFile::fake()->image('added.jpg',400,600)],
        ])->assertRedirect();
        $site->refresh();
        $current=\App\Support\DebutInvitation::gallery($site);
        $this->assertCount(3,$current);
        $this->assertSame($three,array_key_first($current));
        $this->assertArrayNotHasKey($one,$current);
        $this->assertArrayNotHasKey($two,$current);
        Storage::disk('local')->assertExists($original[$three]['path']);
        Storage::disk('local')->assertMissing($original[$one]['path']);
        Storage::disk('local')->assertMissing($original[$two]['path']);
        $urls=\App\Support\DebutInvitation::photoUrls($site);
        $album=\App\Support\DebutInvitation::photoUrls($site,true);
        $html=$this->get('/i/'.$site->slug)->assertOk();
        $html->assertSee('<img src="'.e($urls[1]).'" alt="Celebrant portrait"',false);
        $html->assertSee('<img src="'.e($album[0]).'" alt="" loading="eager"',false);
        $html->assertSee('src="'.e($urls[2]).'" alt="Celebrant editorial portrait"',false);
        $keys=array_keys($current);
        // Invalid or stale client-supplied IDs cannot replace arbitrary files.
        $this->put(route('debut.update',$site),[
            'answers'=>$answers,'manage_gallery'=>'1','photo_order'=>$keys,
            'photo_replacements'=>['debut_aaaaaaaaaaaaaaaa'=>UploadedFile::fake()->image('foreign.jpg')],
        ])->assertSessionHasErrors('photos');
        $this->assertSame($keys,array_keys(\App\Support\DebutInvitation::gallery($site->fresh())));
        $this->put(route('debut.update',$site),[
            'answers'=>$answers,'manage_gallery'=>'1','photo_order'=>$keys,'photo_remove'=>$keys,
        ])->assertRedirect();
        $this->assertEmpty(\App\Support\DebutInvitation::gallery($site->fresh()));
        $this->get('/i/'.$site->slug)->assertOk()->assertSee('mb-hero-monogram');
    }

    public function test_superadmin_can_manage_debut_for_customer_without_transferring_ownership(): void
    {
        $owner=User::factory()->create();
        $admin=User::factory()->create();
        $admin->assignRole(\Spatie\Permission\Models\Role::findOrCreate('Superadmin','web'));
        $template=InvitationTemplate::where('slug','maison-bleu-debut')->firstOrFail();
        $site=\App\Support\DebutInvitation::create($owner,$template,config('debut.sample'),[],'admin-managed-debut',false);
        $this->actingAs($admin)->get(route('debut.edit',$site))->assertOk()->assertSee('Manage invitations');
        $this->put(route('debut.update',$site),[
            'answers'=>array_replace($site->answers,['debutante_name'=>'Managed Celebrant']),
            'manage_gallery'=>'1',
        ])->assertRedirect();
        $site->refresh();
        $this->assertSame($owner->id,$site->user_id);
        $this->assertSame('draft',$site->status);
        $this->assertSame('Managed Celebrant',$site->answers['debutante_name']);
    }

    public function test_custom_settings_reject_unsafe_color_and_unknown_section(): void
    {
        $owner=User::factory()->create();
        $this->actingAs($owner)->post('/templates/debut/maison-bleu-debut',[
            'answers'=>array_replace(config('debut.sample'),[
                'dress_palette'=>'Invalid: red; background:url(example)',
                'sections'=>['unrecognized'=>'1'],
                'photo_roles'=>['cover'=>99],
            ]),
        ])->assertSessionHasErrors(['answers.dress_palette','answers.sections','answers.photo_roles.cover']);
        $this->assertDatabaseMissing('invitation_websites',['user_id'=>$owner->id]);
    }

    public function test_debut_family_and_tradition_lists_are_ordered_and_editable(): void
    {
        $owner=User::factory()->create();
        $template=InvitationTemplate::where('slug','maison-bleu-debut')->firstOrFail();
        $site=\App\Support\DebutInvitation::create($owner,$template,config('debut.sample'),[],'traditions-test');
        $answers=array_replace($site->answers,[
            'parent_name'=>'Sample Parent',
            'family_members'=>"Sample Family Member\nAnother Family Member",
            'eighteen_gifts'=>"1. Gift Participant One\n2. Gift Participant Two",
            'eighteen_bills'=>"1. Bill Participant One\n2. Bill Participant Two",
            'eighteen_candles'=>"Candle Participant One\nCandle Participant Two",
            'eighteen_roses'=>"Rose Participant One\nRose Participant Two",
        ]);
        $this->actingAs($owner)->put(route('debut.update',$site),['answers'=>$answers])->assertRedirect();
        $this->get(route('debut.edit',$site))->assertOk()->assertSee('Additional family members')->assertSee('18 Bills');
        $page=$this->get('/i/'.$site->slug)->assertOk();
        $page->assertSeeInOrder(['Together with my family','Sample Parent','Sample Family Member','Another Family Member']);
        $page->assertSeeInOrder(['data-tradition="eighteen_gifts"','<li>Gift Participant One</li>','<li>Gift Participant Two</li>','data-tradition="eighteen_bills"','<li>Bill Participant One</li>','<li>Bill Participant Two</li>','data-tradition="eighteen_candles"','data-tradition="eighteen_roses"'],false);
        $page->assertDontSee('<li>1. Gift Participant One</li>',false);
        $page->assertDontSee('data-tradition="eighteen_treasures"',false);
    }

    public function test_private_update_merges_event_details_and_preserves_media_and_rsvps(): void
    {
        Storage::fake('local');
        $owner=User::factory()->create();
        $template=InvitationTemplate::where('slug','maison-bleu-debut')->firstOrFail();
        $site=\App\Support\DebutInvitation::create($owner,$template,array_replace(config('debut.sample'),[
            'photo_roles'=>['cover'=>1],
            'parent_name'=>'Sample Parent',
        ]),[
            UploadedFile::fake()->image('one.jpg',400,600),
            UploadedFile::fake()->image('two.jpg',400,600),
        ],'private-update-test');
        $site->rsvps()->create(['guest_name'=>'Sample Guest','attendance'=>'attending','guest_count'=>1]);
        $media=$site->media;
        $patchFile=tempnam(sys_get_temp_dir(),'wwyt-patch-');
        try {
            $patch=['family_members'=>'Sample Relative','photo_roles'=>['letter'=>2]];
            foreach (['gifts','bills','candles','roses'] as $kind) {
                $patch['eighteen_'.$kind]=implode("\n",array_map(fn($i)=>$i.'. '.ucfirst($kind).' Participant '.$i,range(1,18)));
            }
            file_put_contents($patchFile,json_encode($patch));
            $args=['slug'=>$site->slug,'--owner'=>$owner->email,'--file'=>$patchFile];
            $this->artisan('debut:update',array_replace($args,['--owner'=>'wrong@example.test']))->assertFailed();
            $this->assertArrayNotHasKey('family_members',$site->fresh()->answers);
            $this->artisan('debut:update',$args)->assertSuccessful();
            $site->refresh();
            $this->assertSame('Sample Relative',$site->answers['family_members']);
            $this->assertSame('Sample Parent',$site->answers['parent_name']);
            $this->assertSame(['cover'=>1,'letter'=>2],$site->answers['photo_roles']);
            $this->assertSame($media,$site->media);
            $this->assertSame($owner->id,$site->user_id);
            $this->assertSame('published',$site->status);
            $this->assertSame(1,$site->rsvps()->count());
            $page=$this->get('/i/'.$site->slug)->assertOk();
            $this->assertSame(72,substr_count($page->getContent(), ' Participant '));
            file_put_contents($patchFile,json_encode(['family_members'=>'Do not save','photo_roles'=>['letter'=>9]]));
            $this->artisan('debut:update',$args)->assertFailed();
            $this->assertSame('Sample Relative',$site->fresh()->answers['family_members']);
        } finally {
            @unlink($patchFile);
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
