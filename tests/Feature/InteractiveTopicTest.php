<?php

use App\Enums\InteractiveScience;
use App\Enums\InteractiveTopic;
use App\Models\User;
use App\Support\InteractiveLabs;
use App\Support\PeriodicTable;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

test('teachers and students can open the interactive topics', function (string $role) {
    $user = User::factory()->{$role}()->create();

    $this->actingAs($user)->get(route('interactive.index'))
        ->assertSuccessful()
        ->assertSee(route('interactive.science', InteractiveScience::Chemistry), false)
        ->assertDontSee(route('interactive.show', InteractiveTopic::PeriodicTable), false);

    $this->actingAs($user)->get(route('interactive.show', InteractiveTopic::PeriodicTable))
        ->assertSuccessful()
        ->assertSee('data-z="118"', false)
        ->assertSee('id="ptData"', false);
})->with(['teacher', 'student']);

test('a science page lists only its own topics and each topic links back to it', function (InteractiveScience $science) {
    $student = User::factory()->student()->create();
    $response = $this->actingAs($student)->get(route('interactive.science', $science))->assertSuccessful();

    expect($science->topics())->not->toBeEmpty();
    foreach (InteractiveTopic::cases() as $topic) {
        $link = '"'.route('interactive.show', $topic).'"';
        $topic->science() === $science ? $response->assertSee($link, false) : $response->assertDontSee($link, false);
    }

    $this->actingAs($student)->get(route('interactive.show', $science->topics()[0]))
        ->assertSee(route('interactive.science', $science), false);
})->with(InteractiveScience::cases());

test('leaving a topic returns to its own card in the list', function (InteractiveTopic $topic) {
    $student = User::factory()->student()->create();

    $this->actingAs($student)->get(route('interactive.show', $topic))
        ->assertSuccessful()
        ->assertSee('href="'.route('interactive.science', $topic->science()).'#'.$topic->value.'"', false);

    $this->actingAs($student)->get(route('interactive.science', $topic->science()))
        ->assertSuccessful()
        ->assertSee('id="'.$topic->value.'"', false);
})->with([InteractiveTopic::PeriodicTable, InteractiveTopic::Earthquake]);

test('the periodic table opens the chemistry page above every other topic and only once', function () {
    $page = $this->actingAs(User::factory()->student()->create())
        ->get(route('interactive.science', InteractiveScience::Chemistry))
        ->assertSuccessful()
        ->assertSeeInOrder(['class="im-featured" id="davriy-jadval"', 'class="im-filter"', 'class="card im-card"'], false)
        ->getContent();

    expect(substr_count($page, '"'.route('interactive.show', InteractiveTopic::PeriodicTable).'"'))->toBe(1);

    $this->get(route('interactive.science', InteractiveScience::Physics))
        ->assertSuccessful()
        ->assertDontSee('class="im-featured"', false);
});

test('older science topics do not load the model kit they never use', function () {
    expect(InteractiveTopic::Heart->usesModelKit())->toBeFalse()
        ->and(InteractiveTopic::Pendulum->usesModelKit())->toBeFalse()
        ->and(InteractiveTopic::Skeleton->usesModelKit())->toBeTrue();
});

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

    $this->get('/interaktiv-mavzular/fan/mavjud-emas')->assertNotFound();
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

test('every lab opens for teachers and students with its script module', function (InteractiveTopic $topic) {
    foreach (['teacher', 'student'] as $role) {
        $this->actingAs(User::factory()->{$role}()->create())
            ->get(route('interactive.show', $topic))
            ->assertSuccessful()
            ->assertSee('id="labData"', false)
            ->assertSee($topic->label());
    }

    expect(public_path('js/interactive/labs/'.$topic->value.'.js'))->toBeFile();
})->with(labTopics(...));

test('lab controls start from a valid value', function (InteractiveTopic $topic) {
    foreach (InteractiveLabs::for($topic)['controls'] as $control) {
        match ($control['type']) {
            'range' => expect($control['value'])->toBeGreaterThanOrEqual($control['min'])->toBeLessThanOrEqual($control['max']),
            'choice' => expect(array_column($control['options'], 'value'))->toContain($control['value']),
            default => expect($control['label'])->not->toBeEmpty(),
        };
    }
})->with(labTopics(...));

test('labs are fully translated into russian', function (InteractiveTopic $topic) {
    app()->setLocale('ru');
    $lab = InteractiveLabs::for($topic);
    $texts = [$topic->label(), $topic->description(), $topic->science()->label(), $lab['theory'], ...$lab['tasks'], ...array_values($lab['readouts']), ...array_column($lab['controls'], 'label'), ...array_column($lab['controls'], 'unit')];

    /* Til fanlarida so'z va gap namunalari ikkala tilda bir xil: ular “…” ichida yoki tanlov tugmasida turadi. */
    $teachesLanguage = in_array($topic->science(), [InteractiveScience::NativeLanguage, InteractiveScience::English], true);
    unset($lab['labels']['verses']);
    foreach ($teachesLanguage ? [] : $lab['controls'] as $control) {
        array_push($texts, ...array_column($control['options'] ?? [], 'label'));
    }
    array_walk_recursive($lab['labels'], function (string $text) use (&$texts) {
        $texts[] = $text;
    });

    foreach ($texts as $text) {
        $text = $teachesLanguage ? preg_replace('/“[^”]*”/u', '', $text) : $text;
        /* Ingliz tilida qoida formulalari (“will + V1”, “am → was”) va atamalar ruscha matnda ham inglizcha qoladi. */
        $isEnglishRule = $topic->science() === InteractiveScience::English && preg_match('/\p{Cyrillic}|[+→]/u', $text) === 1;
        expect(looksUzbek($text) && ! $isEnglishRule)->toBeFalse($text);
    }
})->with(labTopics(...));

test('the periodic table is fully translated into russian', function () {
    $uzbek = PeriodicTable::elements();
    app()->setLocale('ru');
    $russian = PeriodicTable::elements();

    foreach ($russian as $index => $element) {
        expect($element['name'])->toMatch('/^\p{Cyrillic}+$/u')
            ->and($element['uses'])->toMatch('/\p{Cyrillic}/u')
            ->and(looksUzbek($element['uses']))->toBeFalse($element['uses'])
            ->and($element['reactions'])->toHaveCount(count($uzbek[$index]['reactions']))
            ->and(trans('elements.reactions', [], 'ru')[$element['symbol']] ?? [])->toHaveCount(count($element['reactions']));

        foreach ($element['reactions'] as $reaction) {
            expect($reaction['note'])->toMatch('/\p{Cyrillic}/u')
                ->and(looksUzbek($reaction['note']))->toBeFalse($reaction['note']);
        }
    }
});

test('every topic is for grade seven or above and the list can be filtered by grade', function () {
    foreach (InteractiveTopic::cases() as $topic) {
        expect($topic->grades())->not->toBeEmpty()
            ->and(min($topic->grades()))->toBeGreaterThanOrEqual(7)
            ->and(max($topic->grades()))->toBeLessThanOrEqual(11);
    }

    $this->actingAs(User::factory()->student()->create())->get(route('interactive.science', InteractiveScience::Mathematics))
        ->assertSuccessful()
        ->assertSee('data-grade="11"', false)
        ->assertSee('data-grades="'.implode(' ', InteractiveTopic::Integral->grades()).'"', false);
});

/** Matnda tarjima qilinmagan (lotin harfli, uzun) so'z bormi: formula, birlik va manba muallifi (Micklin) bundan mustasno. */
function looksUzbek(string $text): bool
{
    return preg_match("/(?<![A-Za-z':])[A-Z]?[a-z'‘’]{4,}/u", str_replace('Micklin', '', $text)) === 1;
}

/**
 * @return list<InteractiveTopic>
 */
function labTopics(): array
{
    return array_values(array_filter(InteractiveTopic::cases(), fn (InteractiveTopic $topic) => $topic !== InteractiveTopic::PeriodicTable));
}

test('labs built from the model kit are three dimensional and load the model kit', function (InteractiveTopic $topic) {
    expect($topic->is3d())->toBeTrue();

    $this->actingAs(User::factory()->student()->create())
        ->get(route('interactive.show', $topic))
        ->assertOk()
        ->assertSee('kit3d.js?v=', false);
})->with(fn (): array => collect(InteractiveTopic::cases())
    ->filter(fn (InteractiveTopic $topic): bool => $topic->usesModelKit())
    ->mapWithKeys(fn (InteractiveTopic $topic): array => [$topic->value => [$topic]])->all());

test('lab scripts are preloaded together so the scene opens without waiting in turn', function () {
    $this->actingAs(User::factory()->student()->create());
    $preloads = function (InteractiveTopic $topic): array {
        preg_match_all('/<link rel="modulepreload" href="[^"]*\/([\w.-]+\.js)/', $this->get(route('interactive.show', $topic))->assertOk()->getContent(), $found);

        return $found[1];
    };

    expect($preloads(InteractiveTopic::Microscope))->toBe(['mikroskop.js'])
        ->and($preloads(InteractiveTopic::Heart))->toBe(['yurak.js', 'three.module.min.js', 'three.core.min.js', 'realism.js'])
        ->and($preloads(InteractiveTopic::from('registon')))->toBe(['registon.js', 'three.module.min.js', 'three.core.min.js', 'realism.js', 'kit3d.js']);
});

test('no lab blurs its shapes one by one', function () {
    foreach (glob(public_path('js/interactive/labs/*.js')) as $file) {
        expect(preg_match('/ctx\.filter\s*=[^;]*\$\{/', file_get_contents($file)))->toBe(0, basename($file));
    }
});

test('three dimensional labs load the realistic rendering layer', function (InteractiveTopic $topic) {
    $this->actingAs(User::factory()->student()->create())
        ->get(route('interactive.show', $topic))
        ->assertOk()
        ->assertSee('"is3d":true', false)
        ->assertSee('realism.js?v=', false);
})->with([
    'yurak' => InteractiveTopic::Heart,
    'yer-tuzilishi' => InteractiveTopic::EarthInside,
    'quyosh-sistemasi' => InteractiveTopic::SolarSystem,
]);

test('topics with real photos preload only their own files and credit the author', function (InteractiveTopic $topic, string $author, string $license) {
    $page = $this->actingAs(User::factory()->student()->create())
        ->get(route('interactive.show', $topic))
        ->assertOk()
        ->assertSee($author)
        ->assertSee($license)
        ->assertSee($topic->photoCredit()['licenseUrl'], false);

    preg_match_all('/<link rel="preload" as="image"[^>]*href="[^"]*\/media\/([\w-]+)\.webp/', $page->getContent(), $found);

    expect($found[1])->toBe($topic->photos());
})->with([
    'quyosh-sistemasi' => [InteractiveTopic::SolarSystem, 'Solar System Scope', 'CC BY 4.0'],
    'yer-tuzilishi' => [InteractiveTopic::EarthInside, 'Solar System Scope', 'CC BY 4.0'],
    'registon' => [InteractiveTopic::Registan, 'Poly Haven', 'CC0'],
]);

test('topics without photos load none and show no credit', function () {
    $this->actingAs(User::factory()->student()->create())
        ->get(route('interactive.show', InteractiveTopic::Heart))
        ->assertOk()
        ->assertSee('"photos":{}', false)
        ->assertDontSee('as="image" type="image/webp"', false)
        ->assertDontSee('lab-credit', false);
});

test('photo files exist, stay light and always have a credit', function () {
    $used = [];
    foreach (InteractiveTopic::cases() as $topic) {
        $files = array_map(fn (string $name): string => public_path("js/interactive/media/{$name}.webp"), $topic->photos());
        foreach ($files as $file) {
            expect($file)->toBeFile();
        }

        expect(array_sum(array_map('filesize', $files)))->toBeLessThan(1_500_000, $topic->value)
            ->and($topic->photoCredit() !== null)->toBe($files !== [], $topic->value);
        $used = [...$used, ...$files];
    }

    expect(array_diff(array_map('basename', glob(public_path('js/interactive/media/*'))), array_map('basename', $used)))->toBe([]);
});
