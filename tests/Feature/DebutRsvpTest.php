<?php

namespace Tests\Feature;

use App\Mail\DebutRsvpMail;
use App\Models\InvitationRsvp;
use App\Models\InvitationTemplate;
use App\Models\InvitationWebsite;
use App\Models\User;
use App\Support\DebutInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DebutRsvpTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['mail.default'=>'smtp']);
    }

    private function site(string $slug = 'sample-debut'): InvitationWebsite
    {
        $owner = User::factory()->create();
        $template = InvitationTemplate::where('slug', 'maison-bleu-debut')->firstOrFail();
        return DebutInvitation::create($owner, $template, array_replace(config('debut.sample'), [
            'debutante_name' => 'Sample Celebrant',
            'rsvp_contact' => 'different-contact@example.test',
        ]), [], $slug);
    }

    public function test_real_form_stores_response_and_sends_branded_mail_to_account_owner_and_scoped_test_copy(): void
    {
        Mail::fake();
        config(['debut_rsvp.test_bcc'=>'studio@example.test', 'debut_rsvp.test_slug'=>'sample-debut']);
        $site = $this->site();
        $page = $this->get('/i/sample-debut')->assertOk()
            ->assertSee('name="guest_name"', false)
            ->assertSee('name="attendance"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('/i/sample-debut/debut-rsvp', false)
            ->assertDontSee('studio@example.test')
            ->assertDontSee('mailto:');
        $this->assertStringContainsString('no-store', $page->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', $page->headers->get('Cache-Control'));

        $this->postJson('/i/sample-debut/debut-rsvp', [
            'guest_name'=>'Taylor Reyes', 'attendance'=>'attending',
            'message'=>'See you there! <script>unsafe</script>',
            'website'=>'', 'recipient'=>'untrusted@example.test',
        ])->assertCreated()->assertJsonPath('message', 'Thank you! Your attendance has been recorded.');

        $rsvp = InvitationRsvp::firstOrFail();
        $this->assertSame($site->id, $rsvp->invitation_website_id);
        $this->assertSame('Taylor Reyes', $rsvp->guest_name);
        $this->assertSame(1, $rsvp->guest_count);
        $this->assertSame('sent', $rsvp->notification_status);
        $this->assertNotNull($rsvp->notification_sent_at);

        Mail::assertSent(DebutRsvpMail::class, function (DebutRsvpMail $mail) use ($site) {
            $envelope = $mail->envelope();
            return $mail->hasTo($site->user->email)
                && $mail->hasBcc('studio@example.test')
                && !$mail->hasTo('untrusted@example.test')
                && !$mail->hasTo('different-contact@example.test')
                && $envelope->from->address === 'rsvp@wewantyouthere.com'
                && $envelope->from->name === 'We Want You There'
                && $envelope->subject === 'New RSVP: Sample Celebrant - Attending'
                && $mail->content()->text === 'emails.debut-rsvp-text'
                && $mail->details['guest'] === 'Taylor Reyes';
        });
        $mail = Mail::sent(DebutRsvpMail::class)->first();
        $html = $mail->render();
        $this->assertStringContainsString('View guest responses', $html);
        $this->assertStringContainsString('Taylor Reyes', $html);
        $this->assertStringContainsString('&lt;script&gt;unsafe&lt;/script&gt;', $html);
        $this->assertStringNotContainsString('<script>unsafe</script>', $html);
        $text = view($mail->content()->text, ['details'=>$mail->details, 'test'=>false])->render();
        $this->assertStringContainsString('Taylor Reyes', $text);
        $this->assertStringContainsString('Joyfully accepts', $text);
        $this->actingAs($site->user)->get('/app/invitations/'.$site->id.'/rsvps')->assertOk()
            ->assertSee('Taylor Reyes')->assertSee('Accepted by mail server');
    }

    public function test_declined_response_has_no_test_copy_for_other_invitations(): void
    {
        Mail::fake();
        config(['debut_rsvp.test_bcc'=>'studio@example.test', 'debut_rsvp.test_slug'=>'sample-debut']);
        $site = $this->site('other-debut');
        $this->postJson('/i/other-debut/debut-rsvp', [
            'guest_name'=>'Another Invitee', 'attendance'=>'declined',
        ])->assertCreated();
        $this->assertDatabaseHas('invitation_rsvps', [
            'invitation_website_id'=>$site->id, 'attendance'=>'declined', 'guest_count'=>0,
        ]);
        Mail::assertSent(DebutRsvpMail::class, fn ($mail) =>
            $mail->hasTo($site->user->email) && !$mail->hasBcc('studio@example.test')
            && $mail->envelope()->subject === 'New RSVP: Sample Celebrant - Declined');
    }

    public function test_invalid_spam_and_draft_submissions_never_send_email(): void
    {
        Mail::fake();
        $site = $this->site();
        $this->postJson('/i/sample-debut/debut-rsvp', ['guest_name'=>'', 'attendance'=>'maybe'])
            ->assertUnprocessable()->assertJsonValidationErrors(['guest_name','attendance']);
        $this->postJson('/i/sample-debut/debut-rsvp', [
            'guest_name'=>'Spam Bot','attendance'=>'attending','website'=>'spam',
        ])->assertUnprocessable()->assertJsonValidationErrors('website');
        $site->update(['status'=>'draft']);
        $this->postJson('/i/sample-debut/debut-rsvp', [
            'guest_name'=>'Draft Guest','attendance'=>'attending',
        ])->assertNotFound();
        $this->assertDatabaseCount('invitation_rsvps', 0);
        Mail::assertNothingSent();
    }

    public function test_mail_failure_does_not_lose_guest_response_and_can_be_retried(): void
    {
        $site = $this->site();
        $original = Mail::getFacadeRoot();
        Mail::shouldReceive('mailer')->once()->with('smtp')->andThrow(new \RuntimeException('Synthetic mail outage'));
        $this->postJson('/i/sample-debut/debut-rsvp', [
            'guest_name'=>'Saved Guest','attendance'=>'attending',
        ])->assertCreated();
        $rsvp=InvitationRsvp::firstOrFail();
        $this->assertSame('failed',$rsvp->notification_status);
        $this->assertNull($rsvp->notification_sent_at);
        Mail::swap($original);
        Mail::fake();
        $this->artisan('rsvp:retry', ['id'=>$rsvp->id])
            ->expectsConfirmation('Retry this notification? If the original transport failed after acceptance, a duplicate email is possible.', 'yes')
            ->assertSuccessful();
        $this->assertSame('sent',$rsvp->fresh()->notification_status);
        Mail::assertSent(DebutRsvpMail::class, 1);
        $this->assertDatabaseCount('invitation_rsvps', 1);
    }

    public function test_missing_live_mailer_records_failure_without_contacting_mail_server(): void
    {
        Mail::fake();
        config(['mail.default'=>'missing-transport']);
        $this->site();
        $this->postJson('/i/sample-debut/debut-rsvp', ['guest_name'=>'Guest Example','attendance'=>'attending'])->assertCreated();
        $this->assertSame('failed', InvitationRsvp::firstOrFail()->notification_status);
        Mail::assertNothingSent();
    }

    public function test_native_form_redirects_to_confirmation_without_replaying_intro(): void
    {
        Mail::fake();
        $this->site();
        $this->post('/i/sample-debut/debut-rsvp', ['guest_name'=>'Native Guest','attendance'=>'attending'])
            ->assertRedirect(route('wedding.show','sample-debut').'#rsvp')
            ->assertSessionHas('debut_rsvp_return', true);
        $this->get('/i/sample-debut')->assertOk()->assertSee('data-rsvp-return="1"',false)
            ->assertSee('Thank you! Your attendance has been recorded.');
    }

    public function test_invalid_native_form_returns_to_rsvp_and_renders_errors(): void
    {
        Mail::fake();
        $this->site();
        $this->post('/i/sample-debut/debut-rsvp', ['guest_name'=>['invalid'],'attendance'=>'maybe'])
            ->assertRedirect(route('wedding.show','sample-debut').'#rsvp')
            ->assertSessionHasErrors(['guest_name','attendance'], null, 'debutRsvp');
        $this->get('/i/sample-debut')->assertOk()->assertSee('data-rsvp-return="1"',false);
        $this->assertDatabaseCount('invitation_rsvps',0);
        Mail::assertNothingSent();
    }

    public function test_only_owner_can_review_responses_and_preview_cannot_submit(): void
    {
        $site=$this->site();
        $this->get('/templates/debut/maison-bleu-debut/preview')->assertOk()
            ->assertSee('data-rsvp-live="0"',false)->assertSee('Template preview only.')
            ->assertDontSee('action="/i/');
        $this->actingAs(User::factory()->create())->get('/app/invitations/'.$site->id.'/rsvps')->assertForbidden();
    }

    public function test_existing_transport_and_log_fallback_are_selected_without_new_credentials(): void
    {
        $this->assertSame('smtp', \App\Support\DebutRsvpMailer::name());
        config(['mail.default'=>'failover']);
        $this->assertSame('smtp', \App\Support\DebutRsvpMailer::name());
        config(['mail.default'=>'log']);
        $this->assertSame('rsvp_local', \App\Support\DebutRsvpMailer::name());
        $this->assertSame('sendmail', config('mail.mailers.rsvp_local.transport'));
    }

    public function test_temporary_test_copy_is_scoped_and_expires(): void
    {
        Mail::fake();
        $site = $this->site();
        $this->artisan('rsvp:mail-test', ['recipient'=>'studio@example.test','--copy-for'=>$site->slug])->assertSuccessful();
        $this->assertSame('studio@example.test', \App\Support\DebutRsvpMailer::testCopy((int) $site->id, $site->slug));
        $this->assertDatabaseCount('invitation_rsvps',0);
        $this->postJson('/i/sample-debut/debut-rsvp', ['guest_name'=>'Guest Example','attendance'=>'attending'])->assertCreated();
        Mail::assertSent(DebutRsvpMail::class, fn($mail)=>!$mail->test && $mail->hasBcc('studio@example.test'));
        $this->travel(25)->hours();
        $this->assertNull(\App\Support\DebutRsvpMailer::testCopy((int) $site->id, $site->slug));
        $this->travelBack();
    }

    public function test_owner_configured_rsvp_copy_is_private_and_preserves_test_copy(): void
    {
        Mail::fake();
        $site=$this->site();
        $site->update(['answers'=>array_replace($site->answers,['rsvp_copy_email'=>'authorized@example.test'])]);
        config(['debut_rsvp.test_bcc'=>'studio@example.test','debut_rsvp.test_slug'=>$site->slug]);
        $this->get('/i/'.$site->slug)->assertOk()->assertDontSee('authorized@example.test');
        $this->postJson('/i/'.$site->slug.'/debut-rsvp',['guest_name'=>'Sample Guest','attendance'=>'attending'])->assertCreated();
        Mail::assertSent(DebutRsvpMail::class,fn($mail)=>$mail->hasTo($site->user->email)&&$mail->hasBcc('authorized@example.test')&&$mail->hasBcc('studio@example.test'));
    }

    public function test_host_can_enable_one_named_companion_and_receive_both_names(): void
    {
        Mail::fake();
        $site=$this->site();
        $this->get('/i/'.$site->slug)->assertOk()->assertDontSee('name="plus_one_name"',false);
        $this->actingAs($site->user)->get(route('debut.edit',$site))
            ->assertOk()->assertSee('Invitee + one companion');
        $this->put(route('debut.update',$site),['answers'=>array_replace($site->answers,['rsvp_plus_one'=>'1'])])->assertRedirect();
        $this->get('/i/'.$site->slug)->assertOk()->assertSee('name="plus_one_name"',false)
            ->assertSee('Maximum of two guests, including you.');
        $this->postJson('/i/'.$site->slug.'/debut-rsvp',[
            'guest_name'=>'Sample Invitee','attendance'=>'attending','plus_one_name'=>'Sample Companion',
            'party_size'=>20,'guest_count'=>20,
        ])->assertCreated()->assertJsonPath('message','Thank you! Your RSVP for two guests has been recorded.');
        $response=InvitationRsvp::firstOrFail();
        $this->assertSame('Sample Companion',$response->plus_one_name);
        $this->assertSame(2,$response->guest_count);
        Mail::assertSent(DebutRsvpMail::class,fn($mail)=>$mail->hasTo($site->user->email)
            && $mail->details['plus_one_name']==='Sample Companion'
            && $mail->details['guest_count']===2);
        $mail=Mail::sent(DebutRsvpMail::class)->first();
        $this->assertStringContainsString('Sample Companion',$mail->render());
        $this->assertStringContainsString('Plus-one: Sample Companion',view($mail->content()->text,['details'=>$mail->details,'test'=>false])->render());
        $this->get('/app/invitations/'.$site->id.'/rsvps')->assertOk()->assertSee('Sample Companion')->assertSee('Attending guests');
    }

    public function test_companion_is_optional_declines_do_not_count_and_disabled_hosts_reject_companions(): void
    {
        Mail::fake();
        $site=$this->site();
        $url='/i/'.$site->slug.'/debut-rsvp';
        $this->postJson($url,['guest_name'=>'Not Allowed','attendance'=>'attending','plus_one_name'=>'Extra Guest'])
            ->assertUnprocessable()->assertJsonValidationErrors('plus_one_name');
        $this->assertDatabaseCount('invitation_rsvps',0);
        $site->update(['answers'=>array_replace($site->answers,['rsvp_plus_one'=>'1'])]);
        $this->postJson($url,['guest_name'=>'Solo Guest','attendance'=>'attending','plus_one_name'=>''])
            ->assertCreated();
        $this->assertDatabaseHas('invitation_rsvps',['guest_name'=>'Solo Guest','guest_count'=>1,'plus_one_name'=>null]);
        $this->postJson($url,['guest_name'=>'Declining Guest','attendance'=>'declined','plus_one_name'=>'Not Attending'])
            ->assertCreated();
        $this->assertDatabaseHas('invitation_rsvps',['guest_name'=>'Declining Guest','guest_count'=>0,'plus_one_name'=>null]);
        $this->postJson($url,['guest_name'=>'Invalid Guest','attendance'=>'attending','plus_one_name'=>['First','Second']])
            ->assertUnprocessable()->assertJsonValidationErrors('plus_one_name');
        $this->assertDatabaseCount('invitation_rsvps',2);
        $this->post('/i/'.$site->slug.'/rsvp',['guest_name'=>'Alternate Route','attendance'=>'attending','party_size'=>12])
            ->assertNotFound();
        $this->assertDatabaseCount('invitation_rsvps',2);
    }

    public function test_native_rsvp_retains_companion_when_validation_fails(): void
    {
        Mail::fake();
        $site=$this->site();
        $site->update(['answers'=>array_replace($site->answers,['rsvp_plus_one'=>'1'])]);
        $this->post('/i/'.$site->slug.'/debut-rsvp',['guest_name'=>'','attendance'=>'attending','plus_one_name'=>'Sample Companion'])
            ->assertRedirect(route('wedding.show',$site->slug).'#rsvp')
            ->assertSessionHasErrors('guest_name',null,'debutRsvp');
        $this->get('/i/'.$site->slug)->assertOk()->assertSee('value="Sample Companion"',false);
        $this->assertDatabaseCount('invitation_rsvps',0);
        Mail::assertNothingSent();
    }

    public function test_mail_test_command_sends_only_a_synthetic_message(): void
    {
        Mail::fake();
        config(['mail.default'=>'smtp']);
        $this->artisan('rsvp:mail-test', ['recipient'=>'studio@example.test'])->assertSuccessful();
        Mail::assertSent(DebutRsvpMail::class, fn ($mail) =>
            $mail->test && $mail->hasTo('studio@example.test')
            && $mail->envelope()->subject === 'Test RSVP: Sample Celebrant - Attending'
            && $mail->details['plus_one_name'] === 'Sample Companion' && $mail->details['guest_count'] === 2);
        $this->assertDatabaseCount('invitation_rsvps',0);
    }
}
