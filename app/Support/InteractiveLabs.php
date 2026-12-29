<?php

namespace App\Support;

use App\Enums\InteractiveTopic;
use App\Support\Labs\BiologyCourseLabs;
use App\Support\Labs\BiologyLabs;
use App\Support\Labs\ChemistryCourseLabs;
use App\Support\Labs\ChemistryLabs;
use App\Support\Labs\ChemistryReactionLabs;
use App\Support\Labs\EnglishLabs;
use App\Support\Labs\GeographyLabs;
use App\Support\Labs\HistoryLabs;
use App\Support\Labs\MathematicsCourseLabs;
use App\Support\Labs\MathematicsLabs;
use App\Support\Labs\NativeLanguageLabs;
use App\Support\Labs\PhysicsCourseLabs;
use App\Support\Labs\PhysicsLabs;

/**
 * Interaktiv laboratoriyalar sozlamalari: boshqaruv elementlari, ko'rsatkichlar va izohlar.
 * Hisob-kitob va chizish public/js/interactive/labs ichidagi modullarda. O'xshash mavzular bitta umumiy
 * modulda (public/js/interactive/engines) ishlaydi: nomi "engine", tarjima qilinmaydigan sozlamasi "data" kalitida.
 *
 * @phpstan-type Lab array{
 *     controls: list<array<string, mixed>>, readouts: array<string, string>,
 *     labels: array<string, mixed>, theory: string, formula: ?string, tasks: list<string>,
 *     engine?: string, data?: array<string, mixed>
 * }
 */
class InteractiveLabs
{
    use BiologyCourseLabs, BiologyLabs, ChemistryCourseLabs, ChemistryLabs, ChemistryReactionLabs, EnglishLabs, GeographyLabs, HistoryLabs, MathematicsCourseLabs, MathematicsLabs, NativeLanguageLabs, PhysicsCourseLabs, PhysicsLabs;

    /**
     * Sozlamalar mavzu nomi bilan bir xil metodda: masalan, GasLaws => gasLaws().
     *
     * @return Lab
     */
    public static function for(InteractiveTopic $topic): array
    {
        if ($topic === InteractiveTopic::PeriodicTable) {
            throw new \InvalidArgumentException('Davriy jadvalning o\'z sahifasi bor.');
        }

        return self::{lcfirst($topic->name)}();
    }

    /**
     * Laboratoriya boshqa boshlang'ich holatda ochiladi: masalan, ['model' => 'ethyne'].
     *
     * @param  Lab  $lab
     * @param  array<string, string|int>  $start
     * @return Lab
     */
    public static function startingAt(array $lab, array $start): array
    {
        $lab['controls'] = array_map(
            static fn (array $control): array => isset($start[$control['id']]) ? ['value' => $start[$control['id']]] + $control : $control,
            $lab['controls'],
        );

        return $lab;
    }

    /**
     * @param  array<string, list<string>>|null  $showIf
     * @return array<string, mixed>
     */
    private static function range(string $id, string $label, float $min, float $max, float $step, float $value, string $unit = '', ?array $showIf = null): array
    {
        return ['type' => 'range', ...compact('id', 'label', 'min', 'max', 'step', 'value', 'unit', 'showIf')];
    }

    /**
     * @param  array<string, string>  $options
     * @param  array<string, array<string, list<string>>>  $optionsIf
     * @return array<string, mixed>
     */
    private static function choice(string $id, string $label, array $options, string $value, array $optionsIf = []): array
    {
        $options = array_map(
            static fn (string|int $key, string $text): array => ['value' => (string) $key, 'label' => $text, 'showIf' => $optionsIf[$key] ?? null],
            array_keys($options),
            $options,
        );

        return ['type' => 'choice', ...compact('id', 'label', 'options', 'value')];
    }

    /**
     * @return array<string, mixed>
     */
    private static function toggle(string $id, string $label, bool $value): array
    {
        return ['type' => 'toggle', ...compact('id', 'label', 'value')];
    }

    /**
     * @return array<string, mixed>
     */
    private static function button(string $id, string $label): array
    {
        return ['type' => 'button', ...compact('id', 'label')];
    }

    /**
     * @return array<string, mixed>
     */
    private static function gravity(): array
    {
        return self::choice('gravity', __('Qayerda'), ['9.81' => __('Yer'), '1.62' => __('Oy'), '3.71' => __('Mars'), '24.79' => __('Yupiter')], '9.81');
    }
}
