<?php

namespace App\Enums;

/**
 * Bosh sahifadagi fikr-mulohazaning moderatsiya holati. Faqat Approved
 * holatidagilar saytda ko'rsatiladi.
 */
enum FeedbackStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Tekshiruvda',
            self::Approved => "Ko'rsatiladi",
            self::Rejected => 'Rad etilgan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => '#8A6100',
            self::Approved => 'var(--mint)',
            self::Rejected => 'var(--coral)',
        };
    }
}
