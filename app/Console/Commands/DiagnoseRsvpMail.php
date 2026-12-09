<?php

namespace App\Console\Commands;

use App\Models\InvitationWebsite;
use App\Support\DebutRsvpMailer;
use Illuminate\Console\Command;

class DiagnoseRsvpMail extends Command
{
    protected $signature = 'rsvp:diagnose {slug : Existing invitation slug}';
    protected $description = 'Inspect saved RSVP counts and delivery configuration without sending mail or exposing credentials';

    public function handle(): int
    {
        $website = InvitationWebsite::with('user')->where('slug',$this->argument('slug'))->first();
        if (!$website) {
            $this->error('Invitation not found.');
            return self::FAILURE;
        }

        $this->line('Owner recipient: '.($website->user?->email ?? '(missing)'));
        $this->line('Guest list: '.DebutRsvpMailer::guestListUrl($website));
        $this->line('Sender: '.DebutRsvpMailer::SENDER);
        $this->line('Default application mailer: '.config('mail.default'));
        $this->table(['Notification status','Saved responses'], collect([
            'All'=>$website->rsvps()->count(),
            'Accepted by transport (not inbox confirmed)'=>$website->rsvps()->where('notification_status','sent')->count(),
            'Failed'=>$website->rsvps()->where('notification_status','failed')->count(),
            'Pending'=>$website->rsvps()->where('notification_status','pending')->count(),
            'Untracked'=>$website->rsvps()->whereNull('notification_status')->count(),
        ])->map(fn($count,$label)=>[$label,$count])->values()->all());
        $ids = $website->rsvps()->where(function($query) {
            $query->where('notification_status','failed')
                ->orWhere(fn($q)=>$q->where('notification_status','pending')->where('updated_at','<',now()->subMinutes(15)));
        })->latest()->limit(20)->pluck('id');
        if ($ids->isNotEmpty()) $this->line('Retryable response IDs (up to 20): '.$ids->implode(', '));
        $lastAccepted = $website->rsvps()->where('notification_status','sent')->latest('notification_sent_at')->first(['id','notification_sent_at']);
        if ($lastAccepted) $this->line('Most recent accepted response ID: '.$lastAccepted->id);
        try {
            $name=DebutRsvpMailer::name();
            $transport=config('mail.mailers.'.$name.'.transport');
            $this->info('Selected mailer: '.$name.' ('.$transport.')');
            if ($transport === 'smtp') {
                $smtp=config('mail.mailers.'.$name,[]);
                $url=is_string($smtp['url']??null)?parse_url($smtp['url']):[];
                $host=is_array($url)&&isset($url['host'])?$url['host']:($smtp['host']??'');
                $port=is_array($url)&&isset($url['port'])?$url['port']:($smtp['port']??'');
                $username=is_array($url)&&isset($url['user'])?rawurldecode($url['user']):($smtp['username']??'');
                $password=is_array($url)&&isset($url['pass'])?rawurldecode($url['pass']):($smtp['password']??null);
                $this->line('SMTP host: '.(preg_match('/^[a-zA-Z0-9.:\[\]-]+$/D',(string)$host)?$host:'(not shown)'));
                $this->line('SMTP port: '.(int)$port);
                $this->line('SMTP credentials configured: '.(filled($username)&&filled($password)?'yes':'no'));
                if (filled($username)&&strcasecmp((string)$username,DebutRsvpMailer::SENDER)!==0) $this->warn('SMTP account differs from RSVP sender. The provider must authorize this From address.');
                if (in_array($host,['127.0.0.1','localhost'],true) && (int)$port===2525) $this->warn('SMTP points at the usual local development port. Verify that a real relay is listening.');
            } elseif ($transport==='sendmail') {
                $this->warn('Using local hosting mail, not an authenticated mailbox connection. Mail may be limited or rejected after acceptance.');
            }
        } catch (\Throwable $error) {
            $this->error('No usable mail transport: '.DebutRsvpMailer::failureReason($error));
            return self::FAILURE;
        }
        if (!str_starts_with((string)config('app.url'),'https://') && app()->environment('production')) $this->warn('APP_URL should use the public HTTPS website URL for email links.');
        $this->line('No emails were sent. Use rsvp:mail-test to test actual delivery.');
        return self::SUCCESS;
    }
}
