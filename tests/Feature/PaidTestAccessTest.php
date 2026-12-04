<?php

use App\Models\DtmTest;
use App\Models\Grade;
use App\Models\Purchase;
use App\Models\Science;
use App\Models\Section;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\TopicTest;
use App\Models\User;
use App\Services\TopicTestService;

function makePaidDtmTest(User $teacher, int $price): DtmTest
{
    $science = Science::firstOrCreate(['title' => 'Matematika'], ['icon' => 'bi-calculator', 'color' => '#000']);
    $grade = Grade::firstOrCreate(['title' => '11-sinf']);

    return DtmTest::create([
        'user_id' => $teacher->id, 'block1_science_id' => $science->id, 'block2_science_id' => $science->id,
        'grade_id' => $grade->id, 'title' => 'Pullik DTM', 'duration_minutes' => 60, 'price' => $price,
    ]);
}

function makePaidTopicTest(User $teacher, int $sectionPrice): TopicTest
{
    $science = Science::firstOrCreate(['title' => 'Fizika'], ['icon' => 'bi-lightning', 'color' => '#000']);
    $grade = Grade::firstOrCreate(['title' => '9-sinf']);
    $section = Section::create([
        'user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id,
        'title' => 'Mexanika', 'description' => 'Tavsif', 'price' => $sectionPrice,
    ]);
    $topic = Topic::create([
        'user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id,
        'section_id' => $section->id, 'title' => 'Tezlik', 'description' => 'Tavsif',
    ]);

    return app(TopicTestService::class)->create([
        'science_id' => $science->id, 'grade_id' => $grade->id, 'section_id' => $section->id,
        'topic_id' => $topic->id, 'title' => 'Tezlik testi', 'duration_minutes' => 20,
        'questions' => [['text' => '2 + 2?', 'options' => [['text' => '3'], ['text' => '4']], 'correct' => 1]],
    ], $teacher->id);
}

function grantPurchase(User $student, string $class, int $id, ?DateTimeInterface $expiresAt = null): Purchase
{
    return Purchase::create([
        'user_id' => $student->id, 'purchasable_type' => $class, 'purchasable_id' => $id,
        'price' => 10000, 'expires_at' => $expiresAt,
    ]);
}

test('a paid test cannot be started through its link without buying it', function () {
    $test = makePaidDtmTest(User::factory()->create(), 20000);
    $student = User::factory()->create();

    $this->actingAs($student)
        ->post(route('student-tests.start', ['dtm', $test->id]))
        ->assertOk()
        ->assertSee('Sotib olish')
        ->assertSee(route('student-purchases.store', ['dtm', $test->id]), false);

    expect(TestAttempt::count())->toBe(0);
});

test('a paid test can be started after it is bought', function () {
    $test = makePaidDtmTest(User::factory()->create(), 20000);
    $student = User::factory()->create();
    grantPurchase($student, DtmTest::class, $test->id);

    $this->actingAs($student)
        ->post(route('student-tests.start', ['dtm', $test->id]))
        ->assertRedirect(route('student-tests.show', TestAttempt::first()));
});

test('free tests start without buying', function () {
    $test = makePaidDtmTest(User::factory()->create(), 0);

    $this->actingAs(User::factory()->create())
        ->post(route('student-tests.start', ['dtm', $test->id]))
        ->assertRedirect();

    expect(TestAttempt::count())->toBe(1);
});

test('a topic test of a paid section needs the section or the teacher subscription', function () {
    $teacher = User::factory()->create();
    $test = makePaidTopicTest($teacher, 30000);
    $student = User::factory()->create();

    $this->actingAs($student)
        ->post(route('student-tests.start', ['topic', $test->id]))
        ->assertOk()
        ->assertSee(route('student-purchases.store', ['section', $test->section_id]), false);

    grantPurchase($student, User::class, $teacher->id, now()->addMonth());

    $this->actingAs($student)
        ->post(route('student-tests.start', ['topic', $test->id]))
        ->assertRedirect();

    expect(TestAttempt::count())->toBe(1);
});

test('an expired purchase does not open a paid test', function () {
    $test = makePaidDtmTest(User::factory()->create(), 20000);
    $student = User::factory()->create();
    grantPurchase($student, DtmTest::class, $test->id, now()->subDay());

    $this->actingAs($student)
        ->post(route('student-tests.start', ['dtm', $test->id]))
        ->assertOk()
        ->assertSee('Sotib olish');

    expect(TestAttempt::count())->toBe(0);
});

test('the teacher who created a paid test can open it', function () {
    $teacher = User::factory()->create();
    $test = makePaidDtmTest($teacher, 20000);

    $this->actingAs($teacher)
        ->post(route('student-tests.start', ['dtm', $test->id]))
        ->assertRedirect();
});

test('an in-progress attempt on a paid test without access cannot be continued', function () {
    $test = makePaidDtmTest(User::factory()->create(), 20000);
    $student = User::factory()->create();
    $attempt = TestAttempt::create([
        'user_id' => $student->id, 'testable_type' => DtmTest::class, 'testable_id' => $test->id,
        'status' => 'in_progress', 'started_at' => now(), 'score' => 0, 'max_score' => 0,
    ]);

    $this->actingAs($student)
        ->get(route('student-tests.show', $attempt))
        ->assertOk()
        ->assertSee('Sotib olish')
        ->assertDontSee('id="takeTestForm"', false);
});
