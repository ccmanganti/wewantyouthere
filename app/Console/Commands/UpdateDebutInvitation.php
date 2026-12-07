<?php

namespace App\Console\Commands;

use App\Models\InvitationWebsite;
use App\Support\DebutInvitation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class UpdateDebutInvitation extends Command
{
    protected $signature = 'debut:update {slug : Existing invitation slug}
        {--owner= : Required existing owner email}
        {--stdin : Read private JSON patch from standard input}
        {--file= : Read a private JSON patch file outside the web root}';
    protected $description = 'Update existing debut event details without replacing photos, ownership, status, or guest responses';

    public function handle(): int
    {
        try {
            $owner=$this->option('owner');
            $file=$this->option('file');
            $stdin=(bool)$this->option('stdin');
            if (!is_string($owner) || !filter_var($owner,FILTER_VALIDATE_EMAIL) || ($stdin === (bool)$file)) {
                throw new \RuntimeException('Supply the existing owner email and exactly one of --stdin or --file.');
            }
            if ($stdin) {
                $raw=stream_get_contents(STDIN,65537);
            } else {
                if (!is_string($file) || !is_file($file) || !is_readable($file) || filesize($file)>65536) throw new \RuntimeException('Private JSON file is unreadable or too large.');
                $raw=file_get_contents($file);
            }
            if (!is_string($raw) || strlen($raw)>65536) throw new \RuntimeException('Invalid or oversized JSON patch.');
            $patch=json_decode($raw,true,512,JSON_THROW_ON_ERROR);
            if (!is_array($patch) || !$patch || array_is_list($patch)) throw new \RuntimeException('Expected a nonempty JSON object.');
            $site=DB::transaction(function () use ($owner,$patch) {
                $site=InvitationWebsite::with('user','template.eventType')->where('slug',$this->argument('slug'))
                    ->lockForUpdate()->firstOrFail();
                if (!DebutInvitation::supports($site->template) || strcasecmp($site->user?->email ?? '',$owner)!==0) {
                    throw new \RuntimeException('Invitation owner or template does not match.');
                }
                $allowed=array_merge(array_keys(config('debut.fields')),['sections','photo_roles']);
                if (array_diff(array_keys($patch),$allowed)) throw new \RuntimeException('Unknown event field in patch.');
                $original=$site->answers ?? [];
                $answers=array_replace(array_intersect_key($original,array_flip($allowed)),$patch);
                foreach (['sections','photo_roles'] as $key) {
                    if (array_key_exists($key,$patch) && is_array($patch[$key])) {
                        $answers[$key]=array_replace(is_array($site->answers[$key]??null)?$site->answers[$key]:[],$patch[$key]);
                    }
                }
                $validated=Validator::make(['answers'=>$answers],DebutInvitation::rules())->validate();
                foreach ($validated['answers']['photo_roles']??[] as $role=>$position) {
                    if (isset($patch['photo_roles'][$role]) && (int)$position>count(DebutInvitation::gallery($site))) {
                        throw new \RuntimeException('Selected photo number is not available: '.$role);
                    }
                }
                $changes=['answers'=>array_replace($original,$validated['answers'])];
                if (array_key_exists('debutante_name',$patch)) $changes['name']=$validated['answers']['debutante_name'].' — Debut';
                $site->update($changes);
                return $site;
            });
            $this->info('Updated invitation #'.$site->id.'. Photos, ownership, publication status and guest responses were preserved.');
            $this->line(route('wedding.show',$site->slug));
            return self::SUCCESS;
        } catch (ValidationException $e) {
            foreach ($e->errors() as $errors) foreach ($errors as $message) $this->error($message);
            return self::FAILURE;
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }
    }
}
