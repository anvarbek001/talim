<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Faqat oddiy (dot-atom) email manzillarni qabul qiladi: qo'shtirnoqli lokal
 * qism, burchak qavslar, bo'sh joy va boshqaruv belgilari rad etiladi.
 * symfony/mime (CVE-2026-149607) xatni boshqa domenga yuborib yuborish
 * zaifligidan versiyani o'zgartirmasdan himoya qiladi.
 */
class PlainEmailAddress implements ValidationRule
{
    protected const PATTERN = '/\A[A-Za-z0-9.!#$%&\'*+\/=?^_`{|}~-]+@[A-Za-z0-9](?:[A-Za-z0-9-]*[A-Za-z0-9])?(?:\.[A-Za-z0-9](?:[A-Za-z0-9-]*[A-Za-z0-9])?)+\z/';

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! preg_match(static::PATTERN, $value)) {
            $fail('validation.email')->translate();
        }
    }
}
