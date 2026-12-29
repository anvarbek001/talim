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

test('a science opens its grades and a grade opens only the topics of that science', function (InteractiveScience $science) {
    $this->actingAs(User::factory()->student()->create());
    $sciencePage = $this->get(route('interactive.science', $science))->assertSuccessful()->assertDontSee('class="card im-card"', false);

    expect($science->topics())->not->toBeEmpty()->and($science->grades())->not->toBeEmpty();
    $shown = [];
    foreach ($science->grades() as $grade) {
        $sciencePage->assertSee('"'.route('interactive.grade', [$science, $grade]).'"', false);
        preg_match_all('/<a href="([^"]+)" class="card im-card" id="([^"]+)"/', $this->get(route('interactive.grade', [$science, $grade]))->assertSuccessful()->getContent(), $cards);
        $lessons = $science->curriculum()::lessons($grade);
        $inGrade = [];
        foreach ($cards[2] as $index => $card) {
            $topic = str_starts_with($card, 'mavzu-') ? $lessons[(int) substr($card, 6)]['topic'] : InteractiveTopic::from($card);
            $inGrade[] = $topic->value;
            expect($cards[1][$index])->toBe(str_starts_with($card, 'mavzu-')
                ? route('interactive.lesson', [$science, $grade, substr($card, 6)])
                : route('interactive.show', ['topic' => $topic, 'sinf' => $grade]));
        }
        $own = array_map(fn (InteractiveTopic $topic): string => $topic->value, $science->topicsForGrade($grade));
        expect(array_diff($own, $inGrade))->toBe([]);
        if ($lessons === []) {
            expect($inGrade)->toEqualCanonicalizing($own);
        }
        $shown = [...$shown, ...$inGrade];
    }

    foreach ($science->topics() as $topic) {
        expect($shown)->toContain($topic->value);
    }
})->with(InteractiveScience::cases());

test('leaving a topic returns to its own card in the list', function (InteractiveTopic $topic, array $query, string $list) {
    $this->actingAs(User::factory()->student()->create());

    $this->get(route('interactive.show', ['topic' => $topic, ...$query]))
        ->assertSuccessful()
        ->assertSee('href="'.url($list).'"', false);

    [$page, $card] = explode('#', $list);
    $this->get(url($page))->assertSuccessful()->assertSee('id="'.$card.'"', false);
})->with([
    'asosiy mavzu' => [InteractiveTopic::PeriodicTable, [], '/interaktiv-mavzular/fan/kimyo#davriy-jadval'],
    'tanlangan sinf' => [InteractiveTopic::Cell, ['sinf' => 9], '/interaktiv-mavzular/fan/biologiya/9#mavzu-6'],
    'dastursiz fan' => [InteractiveTopic::NaturalZones, ['sinf' => 7], '/interaktiv-mavzular/fan/geografiya/7#'.InteractiveTopic::NaturalZones->value],
    'sinfsiz havola' => [InteractiveTopic::Pendulum, [], '/interaktiv-mavzular/fan/fizika/9#mavzu-12'],
    'begona sinf' => [InteractiveTopic::Pendulum, ['sinf' => 7], '/interaktiv-mavzular/fan/fizika/9#mavzu-12'],
    'dasturdagi mavzu' => [InteractiveTopic::Corrosion, [], '/interaktiv-mavzular/fan/kimyo/9#mavzu-13'],
]);

test('the periodic table opens the chemistry page above the grades and only once', function () {
    $page = $this->actingAs(User::factory()->student()->create())
        ->get(route('interactive.science', InteractiveScience::Chemistry))
        ->assertSuccessful()
        ->assertSeeInOrder(['class="im-featured" id="davriy-jadval"', 'class="card im-grade"'], false)
        ->getContent();

    expect(substr_count($page, '"'.route('interactive.show', InteractiveTopic::PeriodicTable).'"'))->toBe(1);

    $this->get(route('interactive.science', InteractiveScience::Physics))
        ->assertSuccessful()
        ->assertDontSee('class="im-featured"', false);
});

test('a curriculum keeps every paragraph of the textbook in order', function (InteractiveScience $science, array $counts) {
    expect($science->curriculum()::grades())->toBe(array_keys($counts));
    foreach ($counts as $grade => $count) {
        expect(array_keys($science->curriculum()::lessons($grade)))->toBe(range(1, $count));
    }
})->with([
    'kimyo' => [InteractiveScience::Chemistry, [7 => 46, 8 => 52, 9 => 38, 10 => 49, 11 => 33]],
    'biologiya' => [InteractiveScience::Biology, [5 => 12, 6 => 26, 7 => 22, 8 => 36, 9 => 25, 10 => 19, 11 => 49]],
    'matematika' => [InteractiveScience::Mathematics, [5 => 38, 6 => 30, 7 => 37, 8 => 33, 9 => 25, 10 => 28, 11 => 29]],
    'fizika' => [InteractiveScience::Physics, [7 => 33, 8 => 29, 9 => 26, 10 => 35, 11 => 37]],
]);

test('every paragraph opens its own animation with a valid start and its neighbours', function (InteractiveScience $science, int $grade) {
    $this->actingAs(User::factory()->student()->create());
    $lessons = $science->curriculum()::lessons($grade);

    foreach ($lessons as $number => $lesson) {
        $page = $this->get(route('interactive.lesson', [$science, $grade, $number]))
            ->assertSuccessful()
            ->assertSee($lesson['title'])
            ->assertSee(route('interactive.grade', [$science, $grade]).'#mavzu-'.$number, false);

        foreach ([$number - 1, $number + 1] as $neighbour) {
            $link = '"'.route('interactive.lesson', [$science, $grade, $neighbour]).'"';
            isset($lessons[$neighbour]) ? $page->assertSee($link, false) : $page->assertDontSee($link, false);
        }

        if (! isset($lesson['start'])) {
            continue;
        }
        $controls = collect(InteractiveLabs::startingAt(InteractiveLabs::for($lesson['topic']), $lesson['start'])['controls'])->keyBy('id');
        foreach ($lesson['start'] as $id => $value) {
            expect($controls)->toHaveKey($id)->and($controls[$id]['value'])->toBe($value);
            $controls[$id]['type'] === 'choice'
                ? expect(array_column($controls[$id]['options'], 'value'))->toContain($value)
                : expect($value)->toBeGreaterThanOrEqual($controls[$id]['min'])->toBeLessThanOrEqual($controls[$id]['max']);
        }
    }
})->with(function (): Generator {
    foreach (InteractiveScience::cases() as $science) {
        foreach ($science->curriculum()::grades() as $grade) {
            yield $science->value.' '.$grade => [$science, $grade];
        }
    }
});

test('algebra and geometry are separate parts that count their own chapters and paragraphs', function () {
    $page = $this->actingAs(User::factory()->student()->create())
        ->get(route('interactive.grade', [InteractiveScience::Mathematics, 7]))
        ->assertSuccessful()
        ->assertSeeInOrder(['class="im-part">Algebra<', '1-bob', 'id="mavzu-23"', '<span class="im-card-icon">23<', 'class="im-part">Geometriya<', '1-bob', 'id="mavzu-24"', '<span class="im-card-icon">1<'], false);

    expect(substr_count($page->getContent(), 'class="im-part"'))->toBe(2);

    $this->get(route('interactive.grade', [InteractiveScience::Mathematics, 5]))->assertSuccessful()->assertDontSee('class="im-part"', false);
});

test('chapter and paragraph titles are translated into russian', function (InteractiveScience $science) {
    app()->setLocale('ru');
    foreach ($science->curriculum()::grades() as $grade) {
        foreach ([...$science->curriculum()::chapters($grade), ...$science->curriculum()::lessons($grade)] as $entry) {
            expect(__($entry['part'] ?? $entry['title']))->toMatch('/\p{Cyrillic}/u')
                ->and(__($entry['title']))->toMatch('/\p{Cyrillic}/u')->and(looksUzbek(__($entry['title'])))->toBeFalse($entry['title']);
        }
    }
})->with(array_filter(InteractiveScience::cases(), fn (InteractiveScience $science): bool => $science->curriculum()::grades() !== []));

test('grades and paragraphs that do not exist are not found', function (string $path) {
    $this->actingAs(User::factory()->student()->create())->get('/interaktiv-mavzular/fan/'.$path)->assertNotFound();
})->with(['kimyo/6', 'kimyo/12', 'kimyo/7/0', 'kimyo/7/47', 'kimyo/12/1', 'fizika/7/34', 'geografiya/7/1', 'kimyo/abc']);

test('every equation in the reaction labs is balanced', function () {
    $count = function (string $side): array {
        $totals = [];
        foreach (explode(' + ', $side) as $term) {
            preg_match('/^(\d*)(.+)$/u', trim($term), $parts);
            foreach (atomsIn($parts[2]) as $symbol => $atoms) {
                $totals[$symbol] = ($totals[$symbol] ?? 0) + $atoms * (int) ($parts[1] ?: 1);
            }
        }
        ksort($totals);

        return $totals;
    };

    $checked = 0;
    foreach (labTopics() as $topic) {
        foreach (InteractiveLabs::for($topic)['data']['experiments'] ?? [] as $experiment) {
            [$before, $after] = preg_split('/→|⇄/u', $experiment['equation']);
            expect($count($before))->toBe($count($after), $experiment['equation']);
            $checked++;
        }
    }

    expect($checked)->toBeGreaterThan(200);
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

    $engine = InteractiveLabs::for($topic)['engine'] ?? null;
    expect(public_path('js/interactive/'.($engine ? 'engines/'.$engine : 'labs/'.$topic->value).'.js'))->toBeFile();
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

test('every topic is for grades five to eleven', function () {
    foreach (InteractiveTopic::cases() as $topic) {
        expect($topic->grades())->not->toBeEmpty()
            ->and(min($topic->grades()))->toBeGreaterThanOrEqual(5)
            ->and(max($topic->grades()))->toBeLessThanOrEqual(11);
    }
});

/** Matnda tarjima qilinmagan (lotin harfli, uzun) so'z bormi: formula, birlik, manba muallifi (Micklin) va turlarning lotincha ilmiy nomi bundan mustasno. */
function looksUzbek(string $text): bool
{
    return preg_match("/(?<![A-Za-z':])[A-Z]?[a-z'‘’]{4,}/u", str_replace(['Micklin', 'Felis catus', 'Canis lupus', 'Triticum aestivum'], '', $text)) === 1;
}

/**
 * Formuladagi atomlar: Ca(OH)2, CuSO4·5H2O, [Ag(NH3)2]OH.
 *
 * @return array<string, int>
 */
function atomsIn(string $formula): array
{
    $totals = [];
    foreach (explode('·', $formula) as $part) {
        preg_match('/^(\d*)(.+)$/u', $part, $match);
        $stack = [[]];
        preg_match_all('/([A-Z][a-z]?|[(\[]|[)\]])(\d*)/', $match[2], $tokens, PREG_SET_ORDER);
        foreach ($tokens as [, $token, $number]) {
            $number = (int) ($number ?: 1);
            if (in_array($token, ['(', '['], true)) {
                $stack[] = [];

                continue;
            }
            $atoms = in_array($token, [')', ']'], true) ? array_pop($stack) : [$token => 1];
            foreach ($atoms as $symbol => $amount) {
                $stack[count($stack) - 1][$symbol] = ($stack[count($stack) - 1][$symbol] ?? 0) + $amount * $number;
            }
        }
        foreach ($stack[0] as $symbol => $amount) {
            $totals[$symbol] = ($totals[$symbol] ?? 0) + $amount * (int) ($match[1] ?: 1);
        }
    }

    return $totals;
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
    foreach (glob(public_path('js/interactive/{labs,engines}/*.js'), GLOB_BRACE) as $file) {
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
