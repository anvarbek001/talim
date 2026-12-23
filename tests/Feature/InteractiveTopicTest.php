<?php

use App\Enums\InteractiveTopic;
use App\Models\User;
use App\Support\PeriodicTable;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

test('teachers and students can open the interactive topics', function (string $role) {
    $user = User::factory()->{$role}()->create();

    $this->actingAs($user)->get(route('interactive.index'))
        ->assertSuccessful()
        ->assertSee(route('interactive.show', InteractiveTopic::PeriodicTable), false);

    $this->actingAs($user)->get(route('interactive.show', InteractiveTopic::PeriodicTable))
        ->assertSuccessful()
        ->assertSee('data-z="118"', false)
        ->assertSee('id="ptData"', false);
})->with(['teacher', 'student']);

test('the navbar links to the interactive topics in both cabinets', function () {
    $this->actingAs(User::factory()->student()->create())->get(route('student_dashboard'))
        ->assertSuccessful()
        ->assertSee('id="interactiveBtn"', false);

    $this->actingAs(User::factory()->teacher()->create())->get(route('dashboard'))
        ->assertSuccessful()
        ->assertSee('id="interactiveBtn"', false);
});

test('the interactive topics are translated for russian users', function () {
    $this->actingAs(User::factory()->student()->create(['locale' => 'ru']))
        ->get(route('interactive.show', InteractiveTopic::PeriodicTable))
        ->assertSuccessful()
        ->assertSee('Таблица Менделеева')
        ->assertSee('Щелочные металлы');
});

test('guests are redirected and unknown topics are not found', function () {
    $this->get(route('interactive.index'))->assertRedirect();

    $this->actingAs(User::factory()->student()->create())
        ->get('/interaktiv-mavzular/mavjud-emas')
        ->assertNotFound();
});

test('the periodic table holds all 118 elements in unique positions', function () {
    $elements = collect(PeriodicTable::elements());

    expect($elements->pluck('z')->all())->toBe(range(1, 118))
        ->and($elements->pluck('symbol')->unique())->toHaveCount(118)
        ->and($elements->unique(fn (array $element) => $element['row'].'-'.$element['column']))->toHaveCount(118)
        ->and($elements->pluck('category')->unique()->diff(array_keys(PeriodicTable::categories())))->toBeEmpty();

    $bySymbol = $elements->keyBy('symbol');
    expect($bySymbol['Na'])->toMatchArray(['period' => 3, 'group' => 1, 'shells' => [2, 8, 1], 'phase' => 'solid'])
        ->and($bySymbol['Fe'])->toMatchArray(['period' => 4, 'group' => 8, 'shells' => [2, 8, 14, 2]])
        ->and($bySymbol['Hg'])->toMatchArray(['period' => 6, 'group' => 12, 'phase' => 'liquid'])
        ->and($bySymbol['Og'])->toMatchArray(['period' => 7, 'group' => 18, 'shells' => [2, 8, 18, 32, 32, 18, 8]]);
});

test('every element has as many electrons as protons', function () {
    foreach (PeriodicTable::elements() as $element) {
        expect(array_sum($element['shells']))->toBe($element['z'], $element['symbol']);
    }
});

test('every reaction is balanced and involves its element', function () {
    $countAtoms = function (array $side): array {
        $totals = [];
        foreach ($side as $term) {
            foreach ($term['atoms'] as $symbol => $count) {
                $totals[$symbol] = ($totals[$symbol] ?? 0) + $count * $term['count'];
            }
        }
        ksort($totals);

        return $totals;
    };
    $symbols = array_column(PeriodicTable::elements(), 'symbol');
    $withReactions = 0;

    foreach (PeriodicTable::elements() as $element) {
        $withReactions += $element['reactions'] === [] ? 0 : 1;

        foreach ($element['reactions'] as $reaction) {
            $reactants = $countAtoms($reaction['reactants']);
            $equation = implode(' + ', array_column($reaction['reactants'], 'formula'));

            expect($reactants)->toBe($countAtoms($reaction['products']), $equation)
                ->and($reactants)->toHaveKey($element['symbol'])
                ->and(array_diff(array_keys($reactants), $symbols))->toBeEmpty();
        }
    }

    expect($withReactions)->toBeGreaterThanOrEqual(30);
});
