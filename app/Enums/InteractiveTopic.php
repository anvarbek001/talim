<?php

namespace App\Enums;

/**
 * "Interaktiv mavzular" bo'limidagi animatsiyalar. Yangi animatsiya qo'shish uchun
 * shu yerga case va resources/views/interactive/topics ichiga sahifa qo'shiladi.
 */
enum InteractiveTopic: string
{
    case PeriodicTable = 'davriy-jadval';

    public function label(): string
    {
        return match ($this) {
            self::PeriodicTable => __('Davriy jadval'),
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::PeriodicTable => __('118 ta element: atomning 3D modeli, xossalari va animatsiyali reaksiyalari.'),
        };
    }

    public function science(): string
    {
        return match ($this) {
            self::PeriodicTable => __('Kimyo'),
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::PeriodicTable => 'bi-grid-3x3-gap-fill',
        };
    }

    public function view(): string
    {
        return match ($this) {
            self::PeriodicTable => 'interactive.topics.periodic-table',
        };
    }
}
