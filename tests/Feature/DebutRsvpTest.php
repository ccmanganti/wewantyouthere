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
        $this->assertStringContainsString('View all RSVPs', $html);
        $this->assertStringContainsString('RSVP overview', $html);
        $this->assertStringContainsString(\App\Support\DebutRsvpMailer::guestListUrl($site), $html);
        $this->assertSame(['responses'=>1,'attending'=>1,'declined'=>0], $mail->details['totals']);
        $this->assertStringContainsString('Taylor Reyes', $html);
        $this->assertStringContainsString('&lt;script&gt;unsafe&lt;/script&gt;', $html);
        $this->assertStringNotContainsString('<script>unsafe</script>', $html);
        $text = view($mail->content()->text, ['details'=>$mail->details, 'test'=>false])->render();
        $this->assertStringContainsString('Taylor Reyes', $text);
        $this->assertStringContainsString('Joyfully accepts', $text);
        $this->assertStringContainsString('View all RSVPs:', $text);
        $privatePage = $this->actingAs($site->user)->get('/app/invitations/'.$site->id.'/rsvps')->assertOk()
            ->assertSee('Taylor Reyes')->assertSee('Accepted by mail server');
        $this->assertStringContainsString('no-store', $privatePage->headers->get('Cache-Control'));
    }

    public function test_guest_list_pagination_uses_working_relative_links_and_stable_order(): void
    {
        $site = $this->site();
        $other = $this->site('other-page-test');
        for ($i=1; $i<=35; $i++) {
            $row = $site->rsvps()->create([
                'guest_name'=>sprintf('Pagination Guest %02d',$i),
                'attendance'=>$i===1?'declined':'attending',
                'guest_count'=>$i===1?0:($i===35?2:1),
                'plus_one_name'=>$i===35?'Sample Companion':null,
            ]);
            // Force equal timestamps so the ID tie-breaker is exercised.
            $row->forceFill(['created_at'=>'2026-01-01 12:00:00'])->save();
        }
        $other->rsvps()->create(['guest_name'=>'Unrelated Guest','attendance'=>'attending','guest_count'=>1]);
        $path=route('wedding.rsvps.manage',$site,false);
        $this->actingAs($site->user);
        $first=$this->get($path)->assertOk()
            ->assertSee('Showing 1–25 of 35 responses')
            ->assertSee('href="'.$path.'?page=2#guest-list"',false)
            ->assertSee('rel="next" aria-label="Next page"',false)
            ->assertSee('aria-disabled="true" aria-label="Previous page"',false)
            ->assertSee('Pagination Guest 35')->assertSee('Pagination Guest 11')
            ->assertDontSee('Pagination Guest 10')->assertDontSee('Unrelated Guest')
            ->assertSee('data-rsvp-pagination="top"',false)->assertSee('data-rsvp-pagination="bottom"',false)
            ->assertViewHas('attending',35)->assertViewHas('declined',1);
        $firstRows=$first->viewData('responses')->pluck('id')->all();
        $second=$this->get($path.'?page=2')->assertOk()
            ->assertSee('Showing 26–35 of 35 responses')
            ->assertSee('href="'.$path.'?page=1#guest-list"',false)
            ->assertSee('rel="prev" aria-label="Previous page"',false)
            ->assertSee('aria-disabled="true" aria-label="Next page"',false)
            ->assertSee('Pagination Guest 10')->assertSee('Pagination Guest 01')
            ->assertDontSee('Pagination Guest 11')->assertDontSee('Unrelated Guest')
            ->assertViewHas('attending',35)->assertViewHas('declined',1);
        $secondRows=$second->viewData('responses')->pluck('id')->all();
        $this->assertCount(25,$firstRows);
        $this->assertCount(10,$secondRows);
        $this->assertCount(35,array_unique(array_merge($firstRows,$secondRows)));

        $this->get($path.'?page=999999999999')->assertOk()->assertSee('Showing 26–35 of 35 responses');
        foreach (['0','-2','abc'] as $badPage) {
            $this->get($path.'?page='.$badPage)->assertOk()->assertSee('Showing 1–25 of 35 responses');
        }
        $this->get($path.'?page%5B%5D=2')->assertOk()->assertSee('Showing 1–25 of 35 responses');
        $this->actingAs($other->user)->get($path.'?page=2')->assertForbidden();
    }

    public function test_guest_list_has_no_navigation_for_empty_or_single_page(): void
    {
        $site=$this->site();
        $path=route('wedding.rsvps.manage',$site,false);
        $this->actingAs($site->user)->get($path.'?page=2')->assertOk()
            ->assertSee('No responses to display.')->assertDontSee('aria-label="Next page"',false);
        $site->rsvps()->create(['guest_name'=>'Single Guest','attendance'=>'attending','guest_count'=>1]);
        $this->get($path.'?page=2')->assertOk()
            ->assertSee('Showing 1–1 of 1 responses')->assertSee('Single Guest')
            ->assertDontSee('aria-label="Next page"',false)->assertDontSee('aria-label="Previous page"',false);
    }

    public function test_owner_can_delete_one_rsvp_and_totals_update_without_sending_mail(): void
    {
        Mail::fake();
        $site=$this->site();
        $attending=$site->rsvps()->create(['guest_name'=>'Remove Guest','attendance'=>'attending','guest_count'=>2,'plus_one_name'=>'Remove Companion','message'=>'Sample message','notification_status'=>'sent']);
        $retained=$site->rsvps()->create(['guest_name'=>'Keep Guest','attendance'=>'attending','guest_count'=>1]);
        $declined=$site->rsvps()->create(['guest_name'=>'Declined Guest','attendance'=>'declined','guest_count'=>0]);
        $path=route('wedding.rsvps.manage',$site,false);
        $confirm=$path.'/'.$attending->id.'/delete';
        $this->actingAs($site->user)->get($path)->assertOk()
            ->assertSee('href="'.$confirm.'?page=1"',false)->assertSee('Delete RSVP for Remove Guest')
            ->assertViewHas('attending',3)->assertViewHas('declined',1);
        $preview=$this->get($confirm.'?page=1')->assertOk()
            ->assertSee('Delete this RSVP?')->assertSee('Remove Guest')->assertSee('Remove Companion')
            ->assertSee('name="_method" value="DELETE"',false)->assertSee('name="_token"',false)
            ->assertSee('href="'.$path.'?page=1#guest-list"',false);
        $this->assertStringContainsString('no-store',$preview->headers->get('Cache-Control'));
        $this->assertDatabaseCount('invitation_rsvps',3); // viewing or cancelling does not delete
        $this->delete($path.'/'.$attending->id,['page'=>1])->assertStatus(303)
            ->assertRedirect($path.'?page=1#guest-list');
        $this->assertModelMissing($attending);
        $this->assertModelExists($retained);
        $this->assertModelExists($declined);
        $this->get($path.'?page=1')->assertOk()->assertSee('RSVP deleted. Your guest totals have been updated.')
            ->assertDontSee('Remove Guest')->assertDontSee('Remove Companion')
            ->assertViewHas('attending',1)->assertViewHas('declined',1)
            ->assertSee('Showing 1–2 of 2 responses');
        $this->delete($path.'/'.$declined->id,['page'=>1])->assertStatus(303);
        $this->get($path)->assertOk()->assertViewHas('attending',1)->assertViewHas('declined',0);
        $this->delete($path.'/'.$attending->id)->assertNotFound();
        Mail::assertNothingSent();
    }

    public function test_rsvp_deletion_is_owner_only_and_scoped_to_the_invitation(): void
    {
        $site=$this->site();
        $other=$this->site('other-delete');
        $row=$site->rsvps()->create(['guest_name'=>'Protected Guest','attendance'=>'attending','guest_count'=>1]);
        $foreign=$other->rsvps()->create(['guest_name'=>'Other Guest','attendance'=>'attending','guest_count'=>1]);
        $path=route('wedding.rsvps.manage',$site,false);
        $this->get($path.'/'.$row->id.'/delete')->assertRedirect(route('login'));
        $this->delete($path.'/'.$row->id)->assertRedirect(route('login'));
        $this->actingAs($other->user)->get($path.'/'.$row->id.'/delete')->assertForbidden();
        $this->delete($path.'/'.$row->id)->assertForbidden();
        $this->actingAs($site->user)->get($path.'/'.$foreign->id.'/delete')->assertNotFound();
        $this->delete($path.'/'.$foreign->id)->assertNotFound();
        $this->get($path.'/'.$row->id)->assertStatus(405);
        $this->assertDatabaseCount('invitation_rsvps',2);
    }

    public function test_delete_last_response_on_second_page_returns_to_first_page(): void
    {
        $site=$this->site();
        $oldest=$site->rsvps()->create(['guest_name'=>'Oldest Guest','attendance'=>'attending','guest_count'=>1]);
        for ($i=1;$i<=25;$i++) {
            $site->rsvps()->create(['guest_name'=>'Recent Guest '.$i,'attendance'=>'attending','guest_count'=>1]);
        }
        $path=route('wedding.rsvps.manage',$site,false);
        $this->actingAs($site->user)->get($path.'?page=2')->assertOk()
            ->assertSee('href="'.$path.'/'.$oldest->id.'/delete?page=2"',false);
        $this->delete($path.'/'.$oldest->id,['page'=>2])->assertStatus(303)->assertRedirect($path.'?page=1#guest-list');
        $this->get($path)->assertOk()->assertSee('Showing 1–25 of 25 responses')->assertViewHas('attending',25)
            ->assertDontSee('aria-label="Next page"',false);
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

    public function test_existing_authenticated_sender_is_reused_even_when_default_mailer_is_log(): void
    {
        config(['mail.default'=>'log','mail.mailers.smtp.url'=>null,
            'mail.mailers.smtp.host'=>'smtp.example.test','mail.mailers.smtp.port'=>465,
            'mail.mailers.smtp.username'=>'rsvp@wewantyouthere.com','mail.mailers.smtp.password'=>'synthetic-password']);
        $this->assertSame('smtp',\App\Support\DebutRsvpMailer::name());
        $this->assertSame('log',config('mail.default'));
        config(['mail.mailers.smtp.username'=>'different@example.test']);
        $this->assertSame('rsvp_local',\App\Support\DebutRsvpMailer::name());
        config(['mail.mailers.smtp.url'=>'smtps://rsvp%40wewantyouthere.com:synthetic-password@smtp.example.test:465']);
        $this->assertSame('smtp',\App\Support\DebutRsvpMailer::name());
    }

    public function test_diagnostics_do_not_send_mail_and_report_retryable_ids(): void
    {
        Mail::fake();
        $site=$this->site();
        $failed=$site->rsvps()->create(['guest_name'=>'Sample Guest','attendance'=>'attending','guest_count'=>1,'notification_status'=>'failed']);
        $site->rsvps()->create(['guest_name'=>'Another Guest','attendance'=>'declined','guest_count'=>0,'notification_status'=>'sent']);
        config(['mail.mailers.smtp.url'=>null,'mail.mailers.smtp.host'=>'smtp.example.test',
            'mail.mailers.smtp.username'=>'rsvp@wewantyouthere.com','mail.mailers.smtp.password'=>'do-not-print-this']);
        $this->artisan('rsvp:diagnose',['slug'=>$site->slug])
            ->expectsOutput('Owner recipient: '.$site->user->email)
            ->expectsOutput('Retryable response IDs (up to 20): '.$failed->id)
            ->expectsOutput('Selected mailer: smtp (smtp)')
            ->expectsOutput('SMTP credentials configured: yes')
            ->doesntExpectOutputToContain('do-not-print-this')
            ->assertSuccessful();
        Mail::assertNothingSent();
    }

    public function test_failure_reasons_are_classified_without_exposing_exception_text(): void
    {
        $this->assertSame('authentication',\App\Support\DebutRsvpMailer::failureReason(new \RuntimeException('535 Authentication failed. Secret information')));
        $this->assertSame('sender_rejected',\App\Support\DebutRsvpMailer::failureReason(new \RuntimeException('550 Relay access denied')));
        $this->assertSame('connection_or_tls',\App\Support\DebutRsvpMailer::failureReason(new \RuntimeException('Connection refused')));
        $this->assertSame('rate_limit_or_quota',\App\Support\DebutRsvpMailer::failureReason(new \RuntimeException('Rate limit exceeded')));
    }

    public function test_test_email_can_include_real_guest_list_link_without_enabling_copy(): void
    {
        Mail::fake();
        $site=$this->site();
        $this->artisan('rsvp:mail-test',['recipient'=>'studio@example.test','--invitation'=>$site->slug])->assertSuccessful();
        Mail::assertSent(DebutRsvpMail::class,fn($mail)=>$mail->test
            && $mail->details['dashboard']===\App\Support\DebutRsvpMailer::guestListUrl($site)
            && str_contains($mail->render(),'View all RSVPs'));
        $this->assertNull(\App\Support\DebutRsvpMailer::testCopy((int)$site->id,$site->slug));
        $this->assertDatabaseCount('invitation_rsvps',0);
        $this->get('/app/invitations/'.$site->id.'/rsvps')->assertRedirect(route('login'));
    }

    public function test_previously_accepted_notification_requires_explicit_resend_option(): void
    {
        Mail::fake();
        $site=$this->site();
        $response=$site->rsvps()->create(['guest_name'=>'Example Guest','attendance'=>'attending','guest_count'=>1,'notification_status'=>'sent']);
        $this->artisan('rsvp:retry',['id'=>$response->id])->assertFailed();
        Mail::assertNothingSent();
        $this->artisan('rsvp:retry',['id'=>$response->id,'--accepted'=>true])
            ->expectsConfirmation('Retry this notification? If the original transport failed after acceptance, a duplicate email is possible.', 'yes')
            ->assertSuccessful();
        Mail::assertSent(DebutRsvpMail::class,1);
        $this->assertDatabaseCount('invitation_rsvps',1);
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
            'guest_name'=>'Sample Invitee','attendance'=>'attending','companion_choice'=>'with_companion','plus_one_name'=>'Sample Companion',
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

    public function test_duplicate_self_named_companions_are_rejected_even_with_case_and_spacing_differences(): void
    {
        Mail::fake();
        $site=$this->site();
        $site->update(['answers'=>array_replace($site->answers,['rsvp_plus_one'=>'1'])]);
        $url='/i/'.$site->slug.'/debut-rsvp';
        foreach (['Sample Invitee','  SAMPLE   INVITEE  '] as $duplicate) {
            $this->postJson($url,[
                'guest_name'=>'Sample Invitee','attendance'=>'attending',
                'companion_choice'=>'with_companion','plus_one_name'=>$duplicate,
            ])->assertUnprocessable()->assertJsonValidationErrors('plus_one_name');
        }
        // Older clients are subject to the same duplicate guard.
        $this->postJson($url,['guest_name'=>'Sample Invitee','attendance'=>'attending','plus_one_name'=>'Sample Invitee'])
            ->assertUnprocessable()->assertJsonValidationErrors('plus_one_name');
        $this->postJson($url,['guest_name'=>'Sample Invitee','attendance'=>'attending','companion_choice'=>'with_companion'])
            ->assertUnprocessable()->assertJsonValidationErrors('plus_one_name');
        $this->assertDatabaseCount('invitation_rsvps',0);
        Mail::assertNothingSent();
    }

    public function test_middle_initial_variations_are_rejected_but_different_names_are_not(): void
    {
        Mail::fake();
        $site=$this->site();
        $site->update(['answers'=>array_replace($site->answers,['rsvp_plus_one'=>'1'])]);
        $url='/i/'.$site->slug.'/debut-rsvp';
        foreach (['SAMPLE BENEDICT GUEST','Sample Benedict A. Guest'] as $duplicate) {
            $this->postJson($url,['guest_name'=>'Sample Benedict A Guest','attendance'=>'attending',
                'companion_choice'=>'with_companion','plus_one_name'=>$duplicate])
                ->assertUnprocessable()->assertJsonValidationErrors('plus_one_name');
        }
        $this->assertDatabaseCount('invitation_rsvps',0);
        Mail::assertNothingSent();
        foreach (['Sample Benedict B Guest','Different Benedict Guest','Sample Benedict A Guest Jr.'] as $different) {
            $this->postJson($url,['guest_name'=>'Sample Benedict A Guest','attendance'=>'attending',
                'companion_choice'=>'with_companion','plus_one_name'=>$different])->assertCreated();
        }
        $this->assertDatabaseCount('invitation_rsvps',3);
        $this->assertSame(6,(int)InvitationRsvp::sum('guest_count'));
        Mail::assertSent(DebutRsvpMail::class,3);
    }

    public function test_attending_alone_ignores_an_autofilled_companion_and_decline_ignores_choice(): void
    {
        Mail::fake();
        $site=$this->site();
        $site->update(['answers'=>array_replace($site->answers,['rsvp_plus_one'=>'1'])]);
        $url='/i/'.$site->slug.'/debut-rsvp';
        $this->postJson($url,[
            'guest_name'=>'Sample Invitee','attendance'=>'attending',
            'companion_choice'=>'alone','plus_one_name'=>'Sample Invitee',
        ])->assertCreated()->assertJsonPath('message','Thank you! Your attendance has been recorded.');
        $this->assertDatabaseHas('invitation_rsvps',['guest_name'=>'Sample Invitee','guest_count'=>1,'plus_one_name'=>null]);
        $this->postJson($url,[
            'guest_name'=>'Declining Invitee','attendance'=>'declined',
            'companion_choice'=>'with_companion','plus_one_name'=>'Declining Invitee',
        ])->assertCreated();
        $this->assertDatabaseHas('invitation_rsvps',['guest_name'=>'Declining Invitee','guest_count'=>0,'plus_one_name'=>null]);
        Mail::assertSent(DebutRsvpMail::class,fn($mail)=>$mail->details['guest']==='Sample Invitee'
            && $mail->details['plus_one_name']===null && $mail->details['guest_count']===1);
    }

    public function test_repair_is_owner_scoped_dry_run_first_and_preserves_valid_companions(): void
    {
        Mail::fake();
        $site=$this->site();
        $other=$this->site('other-debut');
        $duplicate=$site->rsvps()->create(['guest_name'=>'Sample Invitee','plus_one_name'=>'SAMPLE  INVITEE','attendance'=>'attending','guest_count'=>2,'notification_status'=>'sent']);
        $variant=$site->rsvps()->create(['guest_name'=>'Example Benedict A Guest','plus_one_name'=>'EXAMPLE BENEDICT GUEST','attendance'=>'attending','guest_count'=>2,'notification_status'=>'sent']);
        $valid=$site->rsvps()->create(['guest_name'=>'First Guest','plus_one_name'=>'Second Guest','attendance'=>'attending','guest_count'=>2,'notification_status'=>'sent']);
        $untouched=$other->rsvps()->create(['guest_name'=>'Other Guest','plus_one_name'=>'Other Guest','attendance'=>'attending','guest_count'=>2]);
        $args=['slug'=>$site->slug,'--owner'=>$site->user->email];
        $this->artisan('rsvp:repair-companions',array_replace($args,['--owner'=>'wrong@example.test']))->assertFailed();
        $this->artisan('rsvp:repair-companions',$args)->expectsOutput('Matching self-named plus-ones: 2')->assertSuccessful();
        $this->artisan('rsvp:repair-companions',$args+['--id'=>[$variant->id]])->expectsOutput('Matching self-named plus-ones: 1')->assertSuccessful();
        $this->assertSame(2,$duplicate->fresh()->guest_count);
        $this->assertSame(2,$variant->fresh()->guest_count);
        $this->artisan('rsvp:repair-companions',$args+['--apply'=>true])
            ->expectsConfirmation('Clear these duplicated companion names and adjust attendance counts? Genuine same-name companions must be verified first.','yes')->assertSuccessful();
        $this->assertNull($duplicate->fresh()->plus_one_name);
        $this->assertSame(1,$duplicate->fresh()->guest_count);
        $this->assertSame('sent',$duplicate->fresh()->notification_status);
        $this->assertNull($variant->fresh()->plus_one_name);
        $this->assertSame(1,$variant->fresh()->guest_count);
        $this->assertSame('Second Guest',$valid->fresh()->plus_one_name);
        $this->assertSame(2,$valid->fresh()->guest_count);
        $this->assertSame(2,$untouched->fresh()->guest_count);
        $this->assertDatabaseCount('invitation_rsvps',4);
        Mail::assertNothingSent();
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
