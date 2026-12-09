<?php

namespace App\Support;

final class RsvpGuestNames
{
    public static function same(string $first, string $second): bool
    {
        $first = self::normalized($first);
        return $first !== '' && $first === self::normalized($second);
    }

    private static function normalized(string $value): string
    {
        if (class_exists(\Normalizer::class)) {
            $value = \Normalizer::normalize($value, \Normalizer::FORM_C) ?: $value;
        }

        // Match case and spacing variations without treating different names,
        // suffixes or accents as interchangeable.
        $value = preg_replace('/[\p{Z}\s]+/u', ' ', $value) ?? $value;
        return mb_convert_case(trim($value), MB_CASE_FOLD, 'UTF-8');
    }
}
