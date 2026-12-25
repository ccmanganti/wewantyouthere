<?php

namespace App\Console\Commands;

use App\Models\InvitationWebsite;
use App\Support\DebutInvitation;
use App\Support\DebutPortraits;
use Illuminate\Console\Command;

class OptimizeDebutPortraits extends Command
{
    protected $signature = 'debut:optimize-photos {slug} {--owner= : Existing invitation owner email}';
    protected $description = 'Prepare smaller album and gallery images without changing the original photographs';

    public function handle(): int
    {
        $website = InvitationWebsite::with('template.eventType','user')->where('slug',$this->argument('slug'))->first();
        if (!$website || !DebutInvitation::supports($website->template)
            || !$this->option('owner') || strcasecmp($this->option('owner'),$website->user?->email ?? '') !== 0) {
            $this->error('Invitation and owner do not match.');
            return self::FAILURE;
        }
        $ready = 0;
        $total = 0;
        foreach ($website->media ?? [] as $slot=>$entry) {
            if (!preg_match('/^debut_[a-z0-9]{16}$/D',$slot)
                || !str_starts_with($entry['path'] ?? '', 'wedding-sites/'.$website->id.'/debut/')) continue;
            $total++;
            if (DebutPortraits::optimize($entry['path'], ($website->answers['design_theme'] ?? '') === 'velvet_nocturne')) $ready++;
        }
        $this->info("Album variants ready: {$ready}/{$total}. Remaining photos use their existing originals.");
        if (!$total) $this->warn('No portraits have been imported into this invitation.');
        if (!function_exists('imagewebp')) $this->warn('GD WebP support is unavailable; the browser will use the existing photos.');
        return self::SUCCESS;
    }
}
