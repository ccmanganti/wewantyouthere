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
        {--stdin : Read private JSON patch from standard input}';
    protected $description = 'Update existing debut event details without replacing photos, ownership, status, or guest responses';

    public function handle(): int
    {
        try {
            $owner=$this->option('owner');
            if (!is_string($owner) || !filter_var($owner,FILTER_VALIDATE_EMAIL) || !$this->option('stdin')) {
                throw new \RuntimeException('Supply the existing owner email and --stdin with a JSON object.');
            }
            $raw=stream_get_contents(STDIN,65537);
            if (!is_string($raw) || strlen($raw)>65536) throw new \RuntimeException('Invalid or oversized JSON patch.');
            $patch=json_decode($raw,true,512,JSON_THROW_ON_ERROR);
            if (!is_array($patch) || !$patch || array_is_list($patch)) throw new \RuntimeException('Expected a nonempty JSON object.');
            $site=DB::transaction(function () use ($owner,$patch) {
                $site=InvitationWebsite::with('user','template.eventType')->where('slug',$this->argument('slug'))
                    ->lockForUpdate()->firstOrFail();
                if (!DebutInvitation::supports($site->template) || strcasecmp($site->user?->email ?? '',$owner)!==0) {
                    throw new \RuntimeException('Invitation owner or template does not match.');
                }
                $answers=array_replace($site->answers ?? [],$patch);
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
                $site->update(['answers'=>$validated['answers'],'name'=>$validated['answers']['debutante_name'].' — Debut']);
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
