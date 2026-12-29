<?php

namespace App\Enums;

use App\Support\BiologyCurriculum;
use App\Support\ChemistryCurriculum;
use App\Support\Curriculum;
use App\Support\MathematicsCurriculum;
use App\Support\PhysicsCurriculum;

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
    case History = 'tarix';
    case NativeLanguage = 'ona-tili';
    case English = 'ingliz-tili';

    public function label(): string
    {
        return match ($this) {
            self::Chemistry => __('Kimyo'),
            self::Physics => __('Fizika'),
            self::Mathematics => __('Matematika'),
            self::Biology => __('Biologiya'),
            self::Geography => __('Geografiya'),
            self::History => __('Tarix'),
            self::NativeLanguage => __('Ona tili va adabiyot'),
            self::English => __('Ingliz tili'),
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
            self::History => 'bi-bank',
            self::NativeLanguage => 'bi-book',
            self::English => 'bi-translate',
        };
    }

    /**
     * Fanning hamma mavzulari 3D bo'lib, tayyor qismlar to'plamidan (kit3d.js) yig'iladimi.
     */
    public function usesModelKit(): bool
    {
        return in_array($this, [self::History, self::NativeLanguage, self::English], true);
    }

    /**
     * Fan sahifasining eng tepasida, sinflardan oldin ko'rinadigan asosiy mavzu.
     */
    public function featuredTopic(): ?InteractiveTopic
    {
        return match ($this) {
            self::Chemistry => InteractiveTopic::PeriodicTable,
            default => null,
        };
    }

    /**
     * Fanning o'quv dasturi; paragraflari hali kiritilmagan fanda bo'sh.
     *
     * @return class-string<Curriculum>
     */
    public function curriculum(): string
    {
        return match ($this) {
            self::Biology => BiologyCurriculum::class,
            self::Chemistry => ChemistryCurriculum::class,
            self::Mathematics => MathematicsCurriculum::class,
            self::Physics => PhysicsCurriculum::class,
            default => Curriculum::class,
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

    /**
     * Fan mavzulari bor sinflar.
     *
     * @return list<int>
     */
    public function grades(): array
    {
        return collect($this->topics())
            ->flatMap(fn (InteractiveTopic $topic): array => $topic->grades())
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    /**
     * @return list<InteractiveTopic>
     */
    public function topicsForGrade(int $grade): array
    {
        return array_values(array_filter($this->topics(), fn (InteractiveTopic $topic): bool => in_array($grade, $topic->grades(), true)));
    }
}
