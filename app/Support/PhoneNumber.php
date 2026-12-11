<?php

namespace App\Support;

class PhoneNumber
{
    public static function normalize(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);

        // Convert Indian country-code format to 10 digits.
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2);
        }

        return $digits;
    }

    public static function isValidIndianMobile(string $phone): bool
    {
        $normalized = self::normalize($phone);

        return (bool) preg_match('/^[6-9][0-9]{9}$/', $normalized);
    }
}