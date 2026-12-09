<?php

namespace App\Enums;

/**
 * Admin uchun taklif/kamchilikni ko'rib chiqish holati.
 */
enum SuggestionStatus: string
{
    case New = 'new';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Yangi',
            self::InProgress => "Ko'rib chiqilmoqda",
            self::Resolved => 'Hal qilindi',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::New => 'var(--coral)',
            self::InProgress => '#8A6100',
            self::Resolved => 'var(--mint)',
        };
    }
}
