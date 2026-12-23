<?php

namespace App\Enums;

/**
 * "Interaktiv mavzular" bo'limidagi fanlar.
 */
enum InteractiveScience: string
{
    case Chemistry = 'kimyo';
    case Physics = 'fizika';
    case Mathematics = 'matematika';
    case Biology = 'biologiya';
    case Geography = 'geografiya';

    public function label(): string
    {
        return match ($this) {
            self::Chemistry => __('Kimyo'),
            self::Physics => __('Fizika'),
            self::Mathematics => __('Matematika'),
            self::Biology => __('Biologiya'),
            self::Geography => __('Geografiya'),
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Chemistry => 'bi-droplet-half',
            self::Physics => 'bi-lightning-charge',
            self::Mathematics => 'bi-calculator',
            self::Biology => 'bi-flower1',
            self::Geography => 'bi-globe-americas',
        };
    }

    /**
     * Fan mavzulari, quyi sinfdan yuqori sinfga qarab.
     *
     * @return list<InteractiveTopic>
     */
    public function topics(): array
    {
        return collect(InteractiveTopic::cases())
            ->filter(fn (InteractiveTopic $topic): bool => $topic->science() === $this)
            ->sortBy(fn (InteractiveTopic $topic): int => min($topic->grades()))
            ->values()
            ->all();
    }
}
