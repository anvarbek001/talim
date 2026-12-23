<?php

use App\Models\Grade;
use App\Models\Science;
use App\Models\Section;
use App\Models\Topic;
use App\Models\TopicTest;
use App\Models\User;

/**
 * @return array{0: User, 1: Section, 2: Section, 3: Section}
 */
function myTestsSetup(): array
{
    $teacher = User::factory()->teacher()->create();
    $grade = Grade::firstOrCreate(['title' => '7-sinf']);
    $math = Science::firstOrCreate(['title' => 'Matematika'], ['icon' => 'bi-calculator', 'color' => '#000']);
    $physics = Science::firstOrCreate(['title' => 'Fizika'], ['icon' => 'bi-magnet', 'color' => '#000']);

    $section = fn (Science $science, string $title) => Section::create([
        'user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id,
        'title' => $title, 'description' => 'x', 'price' => 0,
    ]);

    return [$teacher, $section($math, 'Algebra bo\'limi'), $section($math, 'Geometriya bo\'limi'), $section($physics, 'Mexanika bo\'limi')];
}

function myTestFor(Section $section, string $title): TopicTest
{
    $topic = Topic::create([
        'user_id' => $section->user_id, 'science_id' => $section->science_id, 'grade_id' => $section->grade_id,
        'section_id' => $section->id, 'title' => $title.' mavzusi', 'description' => 'x',
    ]);

    return TopicTest::create([
        'user_id' => $section->user_id, 'science_id' => $section->science_id, 'grade_id' => $section->grade_id,
        'section_id' => $section->id, 'topic_id' => $topic->id, 'title' => $title, 'duration_minutes' => 20,
    ]);
}

test('my tests are grouped by science and listed section by section in curriculum order', function () {
    [$teacher, $algebra, $geometry, $mechanics] = myTestsSetup();

    myTestFor($geometry, 'Uchburchak testi');
    myTestFor($mechanics, 'Tezlik testi');
    myTestFor($algebra, 'Tenglama testi');

    $this->actingAs($teacher)->get(route('tests.index'))
        ->assertOk()
        ->assertSeeInOrder([
            'tests-group-row', 'Fizika', 'Mexanika bo&#039;limi', 'Tezlik testi',
            'tests-group-row', 'Matematika', 'Algebra bo&#039;limi', 'Tenglama testi', 'Geometriya bo&#039;limi', 'Uchburchak testi',
        ], false);
});

test('my tests can be filtered by science, section and type', function () {
    [$teacher, $algebra, $geometry, $mechanics] = myTestsSetup();

    myTestFor($algebra, 'Tenglama testi');
    myTestFor($geometry, 'Uchburchak testi');
    myTestFor($mechanics, 'Tezlik testi');

    $this->actingAs($teacher)->get(route('tests.index', ['science_id' => $algebra->science_id]))
        ->assertSee('topic-title-cell">Tenglama testi', false)
        ->assertSee('topic-title-cell">Uchburchak testi', false)
        ->assertDontSee('topic-title-cell">Tezlik testi', false);

    $this->actingAs($teacher)->get(route('tests.index', ['section_id' => $geometry->id]))
        ->assertSee('topic-title-cell">Uchburchak testi', false)
        ->assertDontSee('topic-title-cell">Tenglama testi', false);

    $this->actingAs($teacher)->get(route('tests.index', ['type' => 'dtm']))
        ->assertDontSee('topic-title-cell">Tenglama testi', false)
        ->assertSee("Tanlangan filtr bo'yicha test topilmadi");
});
