<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\DebutInvitation;
use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;

class ImportDebutInvitation extends Command
{
    protected $signature = 'debut:import {file : Private JSON file outside the web root}
        {--owner= : Existing account email}
        {--slug= : Unique guest URL slug}
        {--photos= : Optional private directory of JPG, PNG or WebP portraits, sorted by filename}
        {--publish : Make the invitation available to anyone with the link}';
    protected $description = 'Import a customer debut invitation from private data, without committing it to source control';

    public function handle(): int
    {
        try {
            $ownerEmail = $this->option('owner') ?: $this->ask('Existing invitation owner email');
            $owner = User::where('email', $ownerEmail)->firstOrFail();
            $slug = $this->option('slug') ?: $this->ask('Guest invitation URL slug');
            if (!is_string($slug) || strlen($slug) < 3 || strlen($slug) > 72
                || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug)) {
                throw new \RuntimeException('Invalid URL slug.');
            }
            $template = DebutInvitation::templates()->where('slug', config('debut.slug'))->firstOrFail();
            $file = $this->argument('file');
            if (!is_file($file) || !is_readable($file)) throw new \RuntimeException('Private JSON file is not readable.');
            $answers = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
            $photos = [];
            if ($directory = $this->option('photos')) {
                if (!is_dir($directory)) throw new \RuntimeException('Portrait directory not found.');
                $paths = glob(rtrim($directory, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.'*') ?: [];
                sort($paths, SORT_NATURAL | SORT_FLAG_CASE);
                foreach ($paths as $path) {
                    if (is_file($path) && preg_match('/\.(jpe?g|png|webp)$/i', $path)) {
                        $photos[] = new UploadedFile($path, basename($path), null, null, true);
                    }
                }
                if (!$photos) throw new \RuntimeException('No supported portrait files found in the supplied directory.');
            }
            $data = Validator::make(['answers' => $answers, 'photos' => $photos],
                DebutInvitation::rules() + DebutInvitation::photoRules())->validate();
            // An explicit server operator import can assign an invitation to an
            // existing owner without consuming a public-builder creation quota.
            $website = DebutInvitation::create($owner, $template, $data['answers'],
                $photos, $slug, (bool) $this->option('publish'), false);
            $this->info('Created invitation #'.$website->id.' ('.$website->status.').');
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
