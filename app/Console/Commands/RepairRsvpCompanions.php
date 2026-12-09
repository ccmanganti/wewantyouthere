<?php

namespace App\Console\Commands;

use App\Models\InvitationWebsite;
use App\Support\DebutInvitation;
use App\Support\RsvpGuestNames;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RepairRsvpCompanions extends Command
{
    protected $signature = 'rsvp:repair-companions {slug : Existing debut invitation slug}
        {--owner= : Required invitation owner email}
        {--apply : Clear matching companion names and correct counts after confirmation}';

    protected $description = 'Review and correct duplicate self-named plus-ones without deleting responses or resending mail';

    public function handle(): int
    {
        $website = InvitationWebsite::with('user','template.eventType')->where('slug',$this->argument('slug'))->first();
        $owner = $this->option('owner');
        if (!$website || !is_string($owner) || strcasecmp($website->user?->email ?? '',$owner)!==0
            || !DebutInvitation::supports($website->template)) {
            $this->error('Invitation, owner or template does not match.');
            return self::FAILURE;
        }

        $matches = fn($response) => is_string($response->plus_one_name)
            && RsvpGuestNames::same($response->guest_name,$response->plus_one_name);
        $candidates = $website->rsvps()->whereNotNull('plus_one_name')->orderBy('id')->get()
            ->filter($matches);
        $this->line('Matching self-named plus-ones: '.$candidates->count());
        if ($candidates->isEmpty()) return self::SUCCESS;

        $this->table(['Response ID','Attendance','Current count','Corrected count'],
            $candidates->map(fn($response)=>[$response->id,$response->attendance,$response->guest_count,$response->attendance==='attending'?1:0])->values()->all());
        if (!$this->option('apply')) {
            $this->info('Preview only. No responses changed. Use --apply to review and confirm the repair.');
            return self::SUCCESS;
        }
        if (!$this->confirm('Clear these duplicated companion names and adjust attendance counts? Genuine same-name companions must be verified first.')) {
            return self::FAILURE;
        }

        $changed = DB::transaction(function () use ($website,$candidates,$matches) {
            $changed=0;
            foreach ($website->rsvps()->whereIn('id',$candidates->pluck('id'))->lockForUpdate()->get() as $response) {
                if (!$matches($response)) continue;
                $original=$candidates->firstWhere('id',$response->id);
                // Avoid editing a response that changed after the preview.
                if ($response->guest_name!==$original->guest_name || $response->plus_one_name!==$original->plus_one_name
                    || $response->attendance!==$original->attendance || $response->guest_count!==$original->guest_count) continue;
                $response->update(['plus_one_name'=>null,'guest_count'=>$response->attendance==='attending'?1:0]);
                $changed++;
            }
            return $changed;
        });
        $this->info('Corrected '.$changed.' response(s). No responses deleted or notifications resent.');
        return self::SUCCESS;
    }
}
