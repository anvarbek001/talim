<?php

use App\Models\Grade;
use App\Models\Science;
use App\Models\Section;
use App\Models\Topic;
use App\Models\TopicTest;
use App\Models\User;
use App\Services\TopicTestService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

function bankTopic(User $teacher): Topic
{
    $science = Science::firstOrCreate(['title' => 'Biologiya'], ['icon' => 'bi-flower1', 'color' => '#000']);
    $grade = Grade::firstOrCreate(['title' => '6-sinf']);
    $section = Section::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => 'Hujayra', 'description' => null]);

    return Topic::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'section_id' => $section->id, 'title' => 'Hujayra tuzilishi', 'description' => null]);
}

function bankTest(User $teacher, bool $shared = true, array $extraQuestion = []): TopicTest
{
    $topic = bankTopic($teacher);

    $test = app(TopicTestService::class)->create([
        'science_id' => $topic->science_id, 'grade_id' => $topic->grade_id, 'section_id' => $topic->section_id, 'topic_id' => $topic->id,
        'title' => 'Hujayra testi', 'duration_minutes' => 15,
        'questions' => [
            ['text' => 'Hujayraning energiya markazi?', 'options' => [['text' => 'Mitoxondriya'], ['text' => 'Yadro']], 'correct' => 0] + $extraQuestion,
        ],
    ], $teacher->id);

    $test->update(['is_shared' => $shared]);

    return $test;
}

test('teachers share their own topic test and others see it in the question bank', function () {
    $author = User::factory()->teacher()->create(['name' => 'Muallif Olim']);
    $test = bankTest($author, shared: false);
    $colleague = User::factory()->teacher()->create();

    $this->actingAs($colleague)->get(route('question-bank.index'))->assertOk()->assertDontSee('Hujayra testi');

    $this->actingAs($author)->patch(route('topic-tests.share', $test))->assertRedirect();
    expect($test->refresh()->is_shared)->toBeTrue();

    $this->actingAs($colleague)->get(route('question-bank.index'))->assertOk()->assertSee('Hujayra testi')->assertSee('Muallif Olim');
    $this->actingAs($colleague)->get(route('question-bank.show', $test))->assertOk()->assertSee('Mitoxondriya');
    $this->actingAs($author)->get(route('question-bank.index'))->assertDontSee('Hujayra testi');
});

test('only the author can toggle sharing and unshared tests stay private', function () {
    $test = bankTest(User::factory()->teacher()->create(), shared: false);
    $other = User::factory()->teacher()->create();

    $this->actingAs($other)->patch(route('topic-tests.share', $test))->assertForbidden();
    $this->actingAs($other)->get(route('question-bank.show', $test))->assertNotFound();
    $this->actingAs($other)->post(route('question-bank.copy', $test), ['topic_id' => bankTopic($other)->id])->assertForbidden();

    expect($test->refresh()->is_shared)->toBeFalse()->and(TopicTest::count())->toBe(1);
});

test('copying a shared test creates an independent copy in the teacher\'s own topic', function () {
    Storage::fake('public');
    $image = UploadedFile::fake()->image('hujayra.png')->store('test-questions', 'public');
    $source = bankTest(User::factory()->teacher()->create());
    $source->questions()->first()->update(['image' => $image]);
    $teacher = User::factory()->teacher()->create();
    $topic = bankTopic($teacher);

    $this->actingAs($teacher)->post(route('question-bank.copy', $source), ['topic_id' => $topic->id])
        ->assertRedirect(route('tests.index'))
        ->assertSessionHas('success');

    $copy = TopicTest::where('user_id', $teacher->id)->with('questions.options')->firstOrFail();

    expect($copy->topic_id)->toBe($topic->id)
        ->and($copy->copied_from_id)->toBe($source->id)
        ->and($copy->is_shared)->toBeFalse()
        ->and($copy->questions)->toHaveCount(1)
        ->and($copy->questions[0]->options->firstWhere('is_correct', true)->option_text)->toBe('Mitoxondriya')
        ->and($copy->questions[0]->image)->not->toBe($image);
    Storage::disk('public')->assertExists($copy->questions[0]->image);

    $source->questions()->first()->options()->update(['option_text' => "O'zgargan"]);
    expect($copy->questions[0]->options()->pluck('option_text')->all())->toContain('Mitoxondriya');
});

test('a test cannot be copied into another teacher\'s topic', function () {
    $source = bankTest(User::factory()->teacher()->create());
    $foreignTopic = bankTopic(User::factory()->teacher()->create());

    $this->actingAs(User::factory()->teacher()->create())
        ->post(route('question-bank.copy', $source), ['topic_id' => $foreignTopic->id])
        ->assertNotFound();

    expect(TopicTest::count())->toBe(1);
});

test('students cannot open the question bank', function () {
    $this->actingAs(User::factory()->student()->create())
        ->get(route('question-bank.index'))
        ->assertRedirect(route('student_dashboard'));
});

test('the my tests page shows the share toggle for topic tests', function () {
    $teacher = User::factory()->teacher()->create();
    $test = bankTest($teacher, shared: false);

    $this->actingAs($teacher)->get(route('tests.index'))
        ->assertOk()
        ->assertSee(route('topic-tests.share', $test), false);
});
