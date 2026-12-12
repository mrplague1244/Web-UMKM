<?php

namespace App\Support;

final class PhoneNumber
{
    /**
     * Kode negara Indonesia tanpa tanda plus.
     */
    public const COUNTRY_CODE = '62';

    /**
     * Ubah nomor telepon apa pun menjadi format kanonik 62xxxxxxxxx.
     *
     * Menerima input seperti "0812-3456-7890", "+62 812 3456 7890",
     * "0062 812 3456 7890", maupun "81234567890".
     */
    public static function normalize(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $value) ?? '';

        if ($digits === '') {
            return null;
        }

        // Awalan internasional 0062 diperlakukan sama dengan 62.
        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0')) {
            $digits = self::COUNTRY_CODE.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            // Nomor tanpa awalan 0, misalnya "81234567890".
            $digits = self::COUNTRY_CODE.$digits;
        }

        return $digits;
    }

    /**
     * Periksa apakah nomor sudah berbentuk kanonik dan merupakan nomor seluler Indonesia.
     */
    public static function isValid(?string $canonical): bool
    {
        if ($canonical === null) {
            return false;
        }

        return preg_match('/^628\d{7,12}$/', $canonical) === 1;
    }

    /**
     * Tampilkan nomor kanonik dalam format lokal yang familiar: 08xxxxxxxxx.
     */
    public static function toLocal(?string $value): ?string
    {
        $canonical = self::normalize($value);

        if ($canonical === null) {
            return null;
        }

        if (str_starts_with($canonical, self::COUNTRY_CODE)) {
            return '0'.substr($canonical, strlen(self::COUNTRY_CODE));
        }

        return $canonical;
    }

    /**
     * Nomor siap pakai untuk tautan wa.me (hanya digit, tanpa tanda plus).
     */
    public static function waDigits(?string $value): ?string
    {
        return self::normalize($value);
    }
}
