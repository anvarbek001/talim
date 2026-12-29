<?php

namespace App\Support;

use App\Enums\InteractiveTopic;

/**
 * Fanning o'quv dasturi: boblar va paragraflar darslikdagi tartibda.
 * Bitta animatsiya bir nechta paragrafda uchrashi mumkin: "start" uni shu paragrafga mos holatda ochadi.
 * Darslik qismlarga bo'lingan bo'lsa (Algebra, Geometriya), "part" har bir bobda yoziladi.
 *
 * @phpstan-type Lesson array{topic: InteractiveTopic, title: string, start?: array<string, string|int>}
 * @phpstan-type Chapter array{part?: string, title: string, lessons: non-empty-array<int, Lesson>}
 */
abstract class Curriculum
{
    /**
     * Sinf => boblar; paragraf raqami — lessons kaliti. Sarlavhalar ko'rsatishda tarjima qilinadi.
     *
     * @var array<int, list<Chapter>>
     */
    protected const CHAPTERS = [];

    /**
     * @return list<int>
     */
    public static function grades(): array
    {
        return array_keys(static::CHAPTERS);
    }

    /**
     * @return list<Chapter>
     */
    public static function chapters(int $grade): array
    {
        return static::CHAPTERS[$grade] ?? [];
    }

    /**
     * Sinfdagi hamma paragraflar, raqami bilan.
     *
     * @return array<int, Lesson>
     */
    public static function lessons(int $grade): array
    {
        return array_replace([], ...array_column(static::chapters($grade), 'lessons'));
    }

    /**
     * Mavzu dasturning qaysi sinflarida o'tiladi.
     *
     * @return list<int>
     */
    public static function gradesFor(InteractiveTopic $topic): array
    {
        static $grades = [];

        if (! isset($grades[static::class])) {
            $grades[static::class] = [];
            foreach (static::grades() as $grade) {
                foreach (static::lessons($grade) as $lesson) {
                    $grades[static::class][$lesson['topic']->value][$grade] = $grade;
                }
            }
        }

        return array_values($grades[static::class][$topic->value] ?? []);
    }
}
