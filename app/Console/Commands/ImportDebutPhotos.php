<?php

namespace App\Console\Commands;

use App\Models\InvitationWebsite;
use App\Support\DebutInvitation;
use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;

class ImportDebutPhotos extends Command
{
    protected $signature = 'debut:photos {slug : Existing debut website slug}
        {directory : Private directory of JPG, PNG or WebP portraits}
        {--owner= : Existing invitation owner email (required)}';
    protected $description = 'Replace the portrait gallery on an existing debut invitation without changing its answers, owner or publication status';

    public function handle(): int
    {
        try {
            $owner = $this->option('owner');
            if (!$owner) throw new \RuntimeException('Specify the existing invitation owner with --owner.');
            $website = InvitationWebsite::with('template.eventType','user')->where('slug', $this->argument('slug'))->firstOrFail();
            if (!DebutInvitation::supports($website->template) || strcasecmp($owner, $website->user?->email ?? '') !== 0) {
                throw new \RuntimeException('The specified invitation and owner do not match.');
            }
            $directory = $this->argument('directory');
            if (!is_dir($directory) || !is_readable($directory)) throw new \RuntimeException('Portrait directory not readable.');
            $paths = glob(rtrim($directory, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.'*') ?: [];
            sort($paths, SORT_NATURAL | SORT_FLAG_CASE);
            $photos = [];
            foreach ($paths as $path) {
                if (is_file($path) && !is_link($path) && preg_match('/\.(jpe?g|png|webp)$/i', $path)) {
                    $photos[] = new UploadedFile($path, basename($path), null, null, true);
                }
            }
            if (!$photos) throw new \RuntimeException('No supported portrait files found.');
            Validator::make(['photos'=>$photos], DebutInvitation::photoRules())->validate();
            DebutInvitation::replacePhotos($website, $photos);
            $this->info('Imported '.count($photos).' portraits for '.$website->slug.'.');
            $this->line(route('wedding.show', $website->slug));
            return self::SUCCESS;
        } catch (\Illuminate\Validation\ValidationException $e) {
            foreach ($e->errors() as $errors) foreach ($errors as $message) $this->error($message);
            return self::FAILURE;
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }
    }
}
