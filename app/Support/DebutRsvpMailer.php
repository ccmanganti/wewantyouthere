<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

final class DebutRsvpMailer
{
    /**
     * Use the existing application delivery transport. A log or array mailer
     * is not delivery; never report a log-only failover as a successful send.
     * Do not change global mail settings or ask for another mailbox password.
     */
    public static function name(): string
    {
        $name = (string) config('mail.default');
        $resolved = self::liveMailer($name);
        if ($resolved !== null) return $resolved;

        // Hostinger's server mail is a fallback only when no delivery mailer
        // exists. It may rewrite the sender or have weaker authentication.
        // Do not retry through this path after an authenticated send fails.
        if (in_array(config('mail.mailers.'.$name.'.transport'), ['log', 'array'], true)) {
            $path = trim((string) ini_get('sendmail_path'));
            if ($path === '') $path = (string) config('mail.mailers.sendmail.path', '/usr/sbin/sendmail -t -i');
            config(['mail.mailers.rsvp_local' => ['transport' => 'sendmail', 'path' => $path]]);
            return 'rsvp_local';
        }

        throw new \RuntimeException('No existing live mail transport is configured.');
    }

    private static function liveMailer(string $name, array $visited = []): ?string
    {
        if (in_array($name, $visited, true)) return null;
        $visited[] = $name;
        $config = config('mail.mailers.'.$name);
        if (!is_array($config)) return null;
        $transport = $config['transport'] ?? null;
        if (in_array($transport, ['failover', 'roundrobin'], true)) {
            // Resolve a real member rather than accepting a silent log fallback.
            foreach ($config['mailers'] ?? [] as $member) {
                if (is_string($member) && ($live = self::liveMailer($member, $visited)) !== null) return $live;
            }
            return null;
        }
        return in_array($transport, ['smtp','sendmail','ses','ses-v2','postmark','resend','mailgun'], true) ? $name : null;
    }

    public static function testCopyKey(int $websiteId): string
    {
        return 'debut-rsvp-test-copy:'.$websiteId;
    }

    public static function testCopy(int $websiteId, string $slug): ?string
    {
        $cached = Cache::get(self::testCopyKey($websiteId));
        if (is_string($cached) && filter_var($cached, FILTER_VALIDATE_EMAIL)) return $cached;
        // Retain compatibility with any previously configured scoped test copy.
        $legacy = config('debut_rsvp.test_bcc');
        return config('debut_rsvp.test_slug') === $slug && is_string($legacy) && filter_var($legacy, FILTER_VALIDATE_EMAIL)
            ? $legacy : null;
    }
}
