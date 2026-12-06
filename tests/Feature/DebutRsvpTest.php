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
        config(['mail.mailers.rsvp_smtp.password'=>'synthetic-test-password']);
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
        Mail::shouldReceive('mailer')->once()->with('rsvp_smtp')->andThrow(new \RuntimeException('Synthetic SMTP outage'));
        $this->postJson('/i/sample-debut/debut-rsvp', [
            'guest_name'=>'Saved Guest','attendance'=>'attending',
        ])->assertCreated();
        $rsvp=InvitationRsvp::firstOrFail();
        $this->assertSame('failed',$rsvp->notification_status);
        $this->assertNull($rsvp->notification_sent_at);
        Mail::fake();
        $this->artisan('rsvp:retry', ['id'=>$rsvp->id])
            ->expectsConfirmation('Retry this notification? If the original transport failed after acceptance, a duplicate email is possible.', 'yes')
            ->assertSuccessful();
        $this->assertSame('sent',$rsvp->fresh()->notification_status);
        Mail::assertSent(DebutRsvpMail::class, 1);
        $this->assertDatabaseCount('invitation_rsvps', 1);
    }

    public function test_missing_smtp_password_records_failure_without_contacting_mail_server(): void
    {
        Mail::fake();
        config(['mail.mailers.rsvp_smtp.password'=>null]);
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

    public function test_mail_test_command_sends_only_a_synthetic_message(): void
    {
        Mail::fake();
        config(['mail.mailers.rsvp_smtp.password'=>'synthetic-test-password']);
        $this->artisan('rsvp:mail-test', ['recipient'=>'studio@example.test'])->assertSuccessful();
        Mail::assertSent(DebutRsvpMail::class, fn ($mail) =>
            $mail->test && $mail->hasTo('studio@example.test')
            && $mail->envelope()->subject === 'Test RSVP: Sample Celebrant - Attending');
        $this->assertDatabaseCount('invitation_rsvps',0);
    }
}
