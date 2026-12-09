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
    public const SENDER = 'rsvp@wewantyouthere.com';

    // A configured SMTP account may already exist even when MAIL_MAILER is
    // still Laravel's default "log". Reuse it only when it matches this sender.
    private static function matchingSmtp(): bool
    {
        $smtp = config('mail.mailers.smtp', []);
        $url = is_string($smtp['url'] ?? null) ? parse_url($smtp['url']) : [];
        $username = is_array($url) && isset($url['user']) ? rawurldecode($url['user']) : ($smtp['username'] ?? '');
        $password = is_array($url) && isset($url['pass']) ? rawurldecode($url['pass']) : ($smtp['password'] ?? null);
        return is_string($username) && strcasecmp($username, self::SENDER) === 0
            && filled($password);
    }

    public static function name(): string
    {
        $name = (string) config('mail.default');
        $resolved = self::liveMailer($name);
        if ($resolved !== null) return $resolved;

        // Hostinger's server mail is a fallback only when no delivery mailer
        // exists. It may rewrite the sender or have weaker authentication.
        // Do not retry through this path after an authenticated send fails.
        if (in_array(config('mail.mailers.'.$name.'.transport'), ['log', 'array'], true)) {
            if (self::matchingSmtp()) return 'smtp';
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

    /**
     * Classify a failure without returning raw exception text, credentials,
     * SMTP transcripts, guest details or arbitrary remote-server content.
     */
    public static function failureReason(\Throwable $error): string
    {
        $message = strtolower($error->getMessage());
        if (preg_match('/\b(535|534|530|454)\b|authenticat|invalid credentials|incorrect password/', $message)) return 'authentication';
        if (preg_match('/relay access denied|sender address rejected|sender not allowed|not owned by user|not authorized|not authorised|sender mismatch/', $message)) return 'sender_rejected';
        if (preg_match('/rate.?limit|too many messages|sending limit|quota exceeded|\b(421|452)\b/', $message)) return 'rate_limit_or_quota';
        if (preg_match('/recipient address rejected|mailbox unavailable|user unknown|recipient rejected/', $message)) return 'recipient_rejected';
        if (preg_match('/timed? out|timeout|connection refused|could not connect|could not be established|network is unreachable|name or service not known|getaddrinfo|certificate|tls/', $message)) return 'connection_or_tls';
        if (preg_match('/sendmail|process.*(exit|failed)|broken pipe/', $message)) return 'local_mail_failure';
        if (str_contains($message, 'no existing live mail transport')) return 'no_live_transport';
        return 'other_transport_or_application_error';
    }

    public static function guestListUrl(\App\Models\InvitationWebsite $website): string
    {
        // Do not use a guest-supplied host or a public invitation custom
        // domain to construct a private owner-dashboard link.
        return rtrim((string) config('app.url'), '/').route('wedding.rsvps.manage', $website, false);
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
