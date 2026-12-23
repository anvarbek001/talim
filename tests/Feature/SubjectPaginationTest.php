<?php

use App\Http\Controllers\StudentTestController;
use App\Models\DtmTest;
use App\Models\Grade;
use App\Models\Science;
use App\Models\Section;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\TopicTest;
use App\Models\User;
use App\Services\DtmTestService;
use App\Services\MyTestsService;

function paginatedScience(User $teacher, string $title, int $tests): Science
{
    $science = Science::firstOrCreate(['title' => $title], ['icon' => 'bi-book', 'color' => '#000']);
    $shared = [
        'user_id' => $teacher->id,
        'science_id' => $science->id,
        'grade_id' => Grade::firstOrCreate(['title' => '7-sinf'])->id,
    ];
    $section = Section::create($shared + ['title' => $title.' bo\'limi', 'description' => 'x', 'price' => 0]);
    $topic = Topic::create($shared + ['section_id' => $section->id, 'title' => $title.' mavzusi', 'description' => 'x']);

    foreach (range(1, $tests) as $number) {
        TopicTest::create($shared + [
            'section_id' => $section->id, 'topic_id' => $topic->id,
            'title' => sprintf('%s-%02d-test', $title, $number), 'duration_minutes' => 20,
        ]);
    }

    return $science;
}

function subjectDtmAttempt(User $student): TestAttempt
{
    $teacher = User::factory()->teacher()->create();
    [$math, $physics, $history] = collect(['Matematika', 'Fizika', 'Tarix'])
        ->map(fn (string $title) => Science::firstOrCreate(['title' => $title], ['icon' => 'bi-book', 'color' => '#000']))->all();
    $question = fn (int $block, Science $science, string $text) => [
        'block' => $block, 'science_id' => $science->id, 'text' => $text, 'options' => [['text' => 'A'], ['text' => 'B']], 'correct' => 0,
    ];

    $test = app(DtmTestService::class)->create([
        'block1_science_id' => $math->id, 'block2_science_id' => $physics->id, 'title' => 'DTM', 'duration_minutes' => 60,
        'questions' => [
            $question(1, $math, 'Birinchi blok A'), $question(1, $math, 'Birinchi blok B'),
            $question(2, $physics, 'Fizika savoli'),
            $question(3, $math, 'Majburiy matematika'), $question(3, $history, 'Tarix savoli'),
        ],
    ], $teacher->id);

    test()->actingAs($student)->post(route('student-tests.start', ['dtm', $test->id]));

    return TestAttempt::sole();
}

test('every science in my tests has its own pages', function () {
    $teacher = User::factory()->teacher()->create();
    $math = paginatedScience($teacher, 'Matematika', MyTestsService::PER_PAGE + 2);
    $physics = paginatedScience($teacher, 'Fizika', MyTestsService::PER_PAGE + 1);

    $this->actingAs($teacher)->get(route('tests.index'))->assertOk()
        ->assertSee('Matematika-01-test')->assertDontSee('Matematika-11-test')
        ->assertSee('Fizika-01-test')->assertDontSee('Fizika-11-test')
        ->assertSee('fan_'.$math->id.'=2#fan_'.$math->id, false)
        ->assertSee('fan_'.$physics->id.'=2#fan_'.$physics->id, false);

    // Bitta fan varaqlanganda ikkinchi fan o'z sahifasida qoladi.
    $this->actingAs($teacher)->get(route('tests.index', ['fan_'.$math->id => 2]))
        ->assertSee('Matematika-11-test')->assertDontSee('Matematika-01-test')
        ->assertSee('Fizika-01-test')->assertDontSee('Fizika-11-test')
        ->assertSee('fan_'.$math->id.'=2&amp;fan_'.$physics->id.'=2#', false);
});

test('every science in the student catalogue has its own pages', function () {
    $teacher = User::factory()->teacher()->create();
    $math = paginatedScience($teacher, 'Matematika', StudentTestController::TESTS_PER_GROUP + 1);
    paginatedScience($teacher, 'Fizika', 2);
    $student = User::factory()->student()->create();

    $this->actingAs($student)->get(route('student-tests.index'))->assertOk()
        ->assertSeeInOrder(['Fizika-02-test', 'Matematika-01-test', 'Matematika-12-test'])
        ->assertDontSee('Matematika-13-test');

    $this->actingAs($student)->get(route('student-tests.index', ['fan_'.$math->id => 2]))
        ->assertSee('Matematika-13-test')->assertDontSee('Matematika-01-test')
        ->assertSee('Fizika-01-test')->assertSee('Fizika-02-test');

    $this->actingAs($student)->get(route('student-tests.index', ['group' => 'teacher']))
        ->assertSee('ustoz_'.$teacher->id.'=2#', false);
});

test('a dtm test is taken and reviewed subject by subject', function () {
    $student = User::factory()->student()->create();
    $attempt = subjectDtmAttempt($student);

    $page = $this->actingAs($student)->get(route('student-tests.show', $attempt))->assertOk();
    $page->assertSeeInOrder([
        'data-subject-section="0"', 'Birinchi blok A', '2-savol / 2', 'Birinchi blok B',
        'data-subject-section="1"', '1-savol / 1', 'Fizika savoli',
        'data-subject-section="2"', 'Majburiy matematika',
        'data-subject-section="3"', 'Tarix savoli',
    ], false);
    expect(substr_count($page->getContent(), 'data-qnav-group="'))->toBeGreaterThanOrEqual(4)
        ->and(substr_count($page->getContent(), 'class="subject-tab"'))->toBe(4);

    $answers = DtmTest::with('questions.options')->sole()->questions->mapWithKeys(fn ($question) => [$question->id => $question->options->first()->id])->all();
    $this->post(route('student-tests.submit', $attempt), ['answers' => $answers])->assertRedirect();

    $this->get(route('student-tests.result', $attempt))->assertOk()
        ->assertSeeInOrder(['1-blok · Matematika', '2. Birinchi blok B', '2-blok · Fizika', '1. Fizika savoli', '3-blok · Tarix', '1. Tarix savoli']);
});

test('a single subject test has no subject tabs', function () {
    $teacher = User::factory()->teacher()->create();
    paginatedScience($teacher, 'Matematika', 1);
    TopicTest::sole()->questions()->create(['question' => 'Yagona savol', 'order' => 0]);
    $student = User::factory()->student()->create();

    $this->actingAs($student)->post(route('student-tests.start', ['topic', TopicTest::sole()->id]));
    $this->get(route('student-tests.show', TestAttempt::sole()))->assertOk()
        ->assertSee('1-savol / 1')->assertDontSee('class="subject-tab"', false);
});
