<?php

namespace App\Support;

final class RsvpGuestNames
{
    public static function same(string $first, string $second): bool
    {
        $first = self::normalized($first);
        return $first !== '' && $first === self::normalized($second);
    }

    /**
     * Narrow duplicate detection, not a fuzzy identity lookup. In addition
     * to exact matches, allow for a single omitted interior initial or a
     * period after an initial. Never ignore a full name or a suffix.
     */
    public static function duplicateReason(string $first, string $second): ?string
    {
        if (self::same($first, $second)) return 'Exact name';

        $a = self::tokens($first);
        $b = self::tokens($second);
        if (count($a)<2 || count($b)<2) return null;
        if ($a===$b) return 'Initial punctuation';
        if (count($b)>count($a)) [$a,$b]=[$b,$a];
        if (count($a)!==count($b)+1 || $a[0]!==$b[0] || end($a)!==end($b)) return null;

        for ($i=1; $i<count($a)-1; $i++) {
            if (!preg_match('/^\p{L}$/uD',$a[$i])) continue;
            $without=$a;
            array_splice($without,$i,1);
            if ($without===$b) return 'Omitted middle initial';
        }
        return null;
    }

    public static function possibleDuplicate(string $first, string $second): bool
    {
        return self::duplicateReason($first,$second)!==null;
    }

    private static function tokens(string $value): array
    {
        return array_map(
            fn($token)=>preg_replace('/^(\p{L})\.$/uD','$1',$token) ?? $token,
            explode(' ',self::normalized($value))
        );
    }

    private static function normalized(string $value): string
    {
        if (class_exists(\Normalizer::class)) {
            $value = \Normalizer::normalize($value, \Normalizer::FORM_C) ?: $value;
        }
        $value = preg_replace('/[\p{Z}\s]+/u', ' ', $value) ?? $value;
        return mb_convert_case(trim($value), MB_CASE_FOLD, 'UTF-8');
    }
}
