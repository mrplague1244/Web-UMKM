<?php

namespace App\Rules;

use App\Support\PhoneNumber;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidPhoneNumber implements ValidationRule
{
    /**
     * Pastikan nomor telepon dapat dinormalisasi ke nomor seluler Indonesia.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $canonical = PhoneNumber::normalize(is_string($value) ? $value : null);

        if (! PhoneNumber::isValid($canonical)) {
            $fail('Nomor WhatsApp tidak valid. Contoh format: 081234567890.');
        }
    }
}
