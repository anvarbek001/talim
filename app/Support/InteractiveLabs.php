<?php

namespace App\Support;

use App\Enums\InteractiveTopic;
use App\Support\Labs\BiologyLabs;
use App\Support\Labs\ChemistryLabs;
use App\Support\Labs\GeographyLabs;
use App\Support\Labs\MathematicsLabs;
use App\Support\Labs\PhysicsLabs;

/**
 * Interaktiv laboratoriyalar sozlamalari: boshqaruv elementlari, ko'rsatkichlar va izohlar.
 * Hisob-kitob va chizish public/js/interactive/labs ichidagi modullarda.
 *
 * @phpstan-type Lab array{
 *     controls: list<array<string, mixed>>, readouts: array<string, string>,
 *     labels: array<string, mixed>, theory: string, formula: ?string, tasks: list<string>
 * }
 */
class InteractiveLabs
{
    use BiologyLabs, ChemistryLabs, GeographyLabs, MathematicsLabs, PhysicsLabs;

    /**
     * @return Lab
     */
    public static function for(InteractiveTopic $topic): array
    {
        return match ($topic) {
            InteractiveTopic::Pendulum => self::pendulum(),
            InteractiveTopic::Projectile => self::projectile(),
            InteractiveTopic::Circuit => self::circuit(),
            InteractiveTopic::Lens => self::lens(),
            InteractiveTopic::FunctionGraph => self::functionGraph(),
            InteractiveTopic::Solids => self::solids(),
            InteractiveTopic::UnitCircle => self::unitCircle(),
            InteractiveTopic::Cell => self::cell(),
            InteractiveTopic::Dna => self::dna(),
            InteractiveTopic::Heart => self::heart(),
            InteractiveTopic::SolarSystem => self::solarSystem(),
            InteractiveTopic::Seasons => self::seasons(),
            InteractiveTopic::Volcano => self::volcano(),
            InteractiveTopic::ChemicalBond => self::chemicalBond(),
            InteractiveTopic::CrystalLattice => self::crystalLattice(),
            InteractiveTopic::ReactionRate => self::reactionRate(),
            InteractiveTopic::Electrolysis => self::electrolysis(),
            InteractiveTopic::Neutralization => self::neutralization(),
            InteractiveTopic::GasLaws => self::gasLaws(),
            InteractiveTopic::InclinedPlane => self::inclinedPlane(),
            InteractiveTopic::Waves => self::waves(),
            InteractiveTopic::Induction => self::induction(),
            InteractiveTopic::Pythagoras => self::pythagoras(),
            InteractiveTopic::Vectors => self::vectors(),
            InteractiveTopic::Derivative => self::derivative(),
            InteractiveTopic::Probability => self::probability(),
            InteractiveTopic::Photosynthesis => self::photosynthesis(),
            InteractiveTopic::CellDivision => self::cellDivision(),
            InteractiveTopic::Mendel => self::mendel(),
            InteractiveTopic::Digestion => self::digestion(),
            InteractiveTopic::AralSea => self::aralSea(),
            InteractiveTopic::Climate => self::climate(),
            InteractiveTopic::Atmosphere => self::atmosphere(),
            InteractiveTopic::Plates => self::plates(),
            InteractiveTopic::MassConservation => self::massConservation(),
            InteractiveTopic::OrganicMolecules => self::organicMolecules(),
            InteractiveTopic::Buoyancy => self::buoyancy(),
            InteractiveTopic::Refraction => self::refraction(),
            InteractiveTopic::Triangles => self::triangles(),
            InteractiveTopic::Integral => self::integral(),
            InteractiveTopic::Silkworm => self::silkworm(),
            InteractiveTopic::Ecosystem => self::ecosystem(),
            InteractiveTopic::Coordinates => self::coordinates(),
            InteractiveTopic::WaterCycle => self::waterCycle(),
            InteractiveTopic::PeriodicTable => throw new \InvalidArgumentException('Davriy jadvalning o\'z sahifasi bor.'),
        };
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
