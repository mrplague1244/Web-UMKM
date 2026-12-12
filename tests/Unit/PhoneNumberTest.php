<?php

namespace Tests\Unit;

use App\Support\PhoneNumber;
use PHPUnit\Framework\TestCase;

class PhoneNumberTest extends TestCase
{
    public function test_normalize_accepts_various_indonesian_formats(): void
    {
        $this->assertSame('6281234567890', PhoneNumber::normalize('0812-3456-7890'));
        $this->assertSame('6281234567890', PhoneNumber::normalize('+62 812 3456 7890'));
        $this->assertSame('6281234567890', PhoneNumber::normalize('6281234567890'));
        $this->assertSame('6281234567890', PhoneNumber::normalize('81234567890'));
        $this->assertSame('6281234567890', PhoneNumber::normalize('0062 812 3456 7890'));
    }

    public function test_normalize_returns_null_when_there_are_no_digits(): void
    {
        $this->assertNull(PhoneNumber::normalize(null));
        $this->assertNull(PhoneNumber::normalize(''));
        $this->assertNull(PhoneNumber::normalize('---'));
    }

    public function test_to_local_converts_canonical_number_back(): void
    {
        $this->assertSame('081234567890', PhoneNumber::toLocal('6281234567890'));
        $this->assertSame('081234567890', PhoneNumber::toLocal('081234567890'));
        $this->assertNull(PhoneNumber::toLocal(null));
    }

    public function test_wa_digits_are_canonical_without_symbols(): void
    {
        $this->assertSame('6281234567890', PhoneNumber::waDigits('+62 812-3456-7890'));
    }

    public function test_validity_checks_indonesian_mobile_numbers(): void
    {
        $this->assertTrue(PhoneNumber::isValid('6281234567890'));
        $this->assertTrue(PhoneNumber::isValid('62812345678'));

        $this->assertFalse(PhoneNumber::isValid(null));
        $this->assertFalse(PhoneNumber::isValid('081234567890')); // belum kanonik
        $this->assertFalse(PhoneNumber::isValid('62812')); // terlalu pendek
        $this->assertFalse(PhoneNumber::isValid('6271234567890')); // bukan nomor seluler
    }
}
