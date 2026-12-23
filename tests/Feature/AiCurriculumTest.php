<?php

use App\Enums\GameType;
use App\Models\Grade;
use App\Models\Science;
use App\Models\Section;
use App\Models\Topic;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    config([
        'features.ai_enabled' => true,
        'services.gemini.api_key' => 'test-key',
        'services.gemini.fallback_models' => [],
    ]);
});

function curriculumTeacher(): User
{
    $teacher = User::factory()->teacher()->create();
    $teacher->assignRole('teacher');

    return grantAiAccess($teacher);
}

/**
 * @return array{0: Science, 1: Grade}
 */
function curriculumReference(): array
{
    $science = new Science(['title' => 'Fizika', 'icon' => 'bi-lightning']);
    $science->color = '#000000';
    $science->save();

    return [$science, Grade::create(['title' => '7-sinf'])];
}

function fakeCurriculum(array $sections): void
{
    Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['output_text' => json_encode(['sections' => $sections], JSON_UNESCAPED_UNICODE)])]);
}

test('a teacher can generate a plan of sections and topics and save it', function () {
    fakeCurriculum([
        ['title' => 'Mexanika', 'description' => 'Harakat qonunlari', 'topics' => [
            ['title' => 'Tezlik', 'description' => 'Tekis harakat'],
            ['title' => 'Tezlanish', 'description' => ''],
            ['title' => 'Tezlik', 'description' => 'takror — tashlanadi'],
            ['title' => 'X', 'description' => 'juda qisqa — tashlanadi'],
        ]],
        ['title' => 'Issiqlik', 'description' => '', 'topics' => [['title' => 'Harorat', 'description' => '']]],
    ]);
    $teacher = curriculumTeacher();
    [$science, $grade] = curriculumReference();

    $this->actingAs($teacher)->from(route('teacher-ai.curriculum.create'))
        ->post(route('teacher-ai.curriculum.generate'), [
            'mode' => 'new', 'science_id' => $science->id, 'grade_id' => $grade->id,
            'sections_count' => 2, 'topics_count' => 5, 'note' => '1-chorak uchun',
        ])
        ->assertRedirect(route('teacher-ai.curriculum.create'))
        ->assertSessionHas('ai_curriculum', fn (array $plan) => count($plan['sections']) === 2 && count($plan['sections'][0]['topics']) === 2);

    Http::assertSent(fn (Request $request) => str_contains($request['input'], 'Fan: Fizika')
        && str_contains($request['input'], 'Sinf: 7-sinf')
        && str_contains($request['input'], '1-chorak uchun'));

    $this->actingAs($teacher)->get(route('teacher-ai.curriculum.create'))
        ->assertOk()
        ->assertSee('value="Mexanika"', false)
        ->assertSee('Hammasini saqlash');

    $this->actingAs($teacher)->post(route('teacher-ai.curriculum.save'), ['sections' => [
        0 => ['title' => 'Mexanika (tahrir)', 'description' => 'Harakat', 'topics' => [
            ['title' => 'Tezlik', 'description' => 'Tekis harakat'],
            1005 => ['title' => "Qo'lda qo'shilgan mavzu", 'description' => ''],
        ]],
    ]])
        ->assertRedirect(route('topics.index'))
        ->assertSessionHas('success')
        ->assertSessionMissing('ai_curriculum');

    $section = Section::sole();
    expect($section->title)->toBe('Mexanika (tahrir)')
        ->and($section->user_id)->toBe($teacher->id)
        ->and($section->science_id)->toBe($science->id)
        ->and($section->price)->toBe(0)
        ->and(Topic::where('section_id', $section->id)->pluck('title')->all())->toBe(['Tezlik', "Qo'lda qo'shilgan mavzu"]);
});

test('ai can suggest new topics for an existing section without repeating old ones', function () {
    fakeCurriculum([['title' => 'Mexanika', 'description' => '', 'topics' => [
        ['title' => 'Tezlik', 'description' => 'bor — tashlanadi'],
        ['title' => 'Impuls', 'description' => 'Yangi'],
    ]]]);
    $teacher = curriculumTeacher();
    [$science, $grade] = curriculumReference();
    $section = Section::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => 'Mexanika', 'description' => null, 'price' => 5000]);
    Topic::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'section_id' => $section->id, 'title' => 'Tezlik', 'description' => null]);

    $this->actingAs($teacher)->post(route('teacher-ai.curriculum.generate'), ['mode' => 'existing', 'section_id' => $section->id, 'topics_count' => 4])
        ->assertSessionHas('ai_curriculum', fn (array $plan) => $plan['section_id'] === $section->id && array_column($plan['sections'][0]['topics'], 'title') === ['Impuls']);

    Http::assertSent(fn (Request $request) => str_contains($request['input'], "Bo'lim: Mexanika") && str_contains($request['input'], 'Tezlik'));

    $this->actingAs($teacher)->post(route('teacher-ai.curriculum.save'), ['sections' => [['topics' => [['title' => 'Impuls', 'description' => 'Yangi']]]]])
        ->assertRedirect(route('topics.index'));

    expect(Section::count())->toBe(1)
        ->and($section->fresh()->price)->toBe(5000)
        ->and($section->topics()->pluck('title')->all())->toBe(['Tezlik', 'Impuls']);
});

test('a teacher cannot plan topics for another teachers section', function () {
    Http::fake();
    [$science, $grade] = curriculumReference();
    $foreign = Section::create(['user_id' => curriculumTeacher()->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => 'Begona', 'description' => null, 'price' => 0]);

    $this->actingAs(curriculumTeacher())
        ->post(route('teacher-ai.curriculum.generate'), ['mode' => 'existing', 'section_id' => $foreign->id, 'topics_count' => 4])
        ->assertSessionHasErrors('section_id');

    Http::assertNothingSent();
});

test('saving without a generated plan redirects back to the generator', function () {
    $this->actingAs(curriculumTeacher())
        ->post(route('teacher-ai.curriculum.save'), ['sections' => [['title' => 'Abc', 'topics' => [['title' => 'Abc']]]]])
        ->assertRedirect(route('teacher-ai.curriculum.create'));

    expect(Section::count())->toBe(0);
});

test('the topics page links to the curriculum generator only when ai is enabled', function () {
    $teacher = curriculumTeacher();

    $this->actingAs($teacher)->get(route('topics.index'))->assertOk()->assertSee(route('teacher-ai.curriculum.create'), false);

    config(['features.ai_enabled' => false]);

    $this->actingAs($teacher)->get(route('topics.index'))->assertOk()->assertDontSee(route('teacher-ai.curriculum.create'), false);
    $this->actingAs($teacher)->get('/teacher/ai/curriculum')->assertNotFound();
});

test('students cannot open the curriculum generator', function () {
    $student = User::factory()->student()->create();
    $student->assignRole('student');
    grantAiAccess($student);

    $this->actingAs($student)->get(route('teacher-ai.curriculum.create'))->assertRedirect(route('student_dashboard'));
});

test('premium games open without a subscription while the testing flag is on', function () {
    $teacher = User::factory()->teacher()->create();
    $teacher->assignRole('teacher');

    expect($teacher->canUsePremiumGames())->toBeFalse();
    $this->actingAs($teacher)->get(route('games.index', GameType::Quiz))->assertRedirect();

    config(['features.games_free_for_testing' => true]);

    expect($teacher->canUsePremiumGames())->toBeTrue();
    $this->actingAs($teacher)->get(route('games.index', GameType::Quiz))->assertOk();
    $this->actingAs($teacher)->get(route('interesting.index'))->assertOk()->assertSee(route('games.index', GameType::Quiz), false);
});

test('the topics list is grouped by science with filters', function () {
    $teacher = curriculumTeacher();
    [$physics, $grade] = curriculumReference();
    $math = new Science(['title' => 'Matematika', 'icon' => 'bi-calculator']);
    $math->color = '#000000';
    $math->save();

    foreach ([[$physics, 'Mexanika', 'Tezlik'], [$math, 'Algebra', 'Kasrlar']] as [$science, $sectionTitle, $topicTitle]) {
        $section = Section::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => $sectionTitle, 'description' => null, 'price' => 0]);
        Topic::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'section_id' => $section->id, 'title' => $topicTitle, 'description' => null]);
    }

    $this->actingAs($teacher)->get(route('topics.index'))
        ->assertOk()
        ->assertSee('data-filter-science="'.$physics->id.'"', false)
        ->assertSee('data-filter-science="'.$math->id.'"', false)
        ->assertSee('data-science-group="'.$math->id.'"', false)
        ->assertSee('Barcha sinflar')
        ->assertSee('data-section-toggle', false)
        ->assertSee('aria-expanded="false"', false)
        ->assertSee('Hammasini ochish')
        ->assertSeeInOrder(['data-science-group="'.$physics->id.'"', 'Mexanika', 'Tezlik', 'data-science-group="'.$math->id.'"', 'Algebra', 'Kasrlar'], false);
});

test('editing a topic updates that topic and not the first one', function () {
    $teacher = curriculumTeacher();
    [$science, $grade] = curriculumReference();
    $section = Section::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => 'Mexanika', 'description' => null, 'price' => 0]);
    $first = Topic::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'section_id' => $section->id, 'title' => 'Birinchi', 'description' => null]);
    $second = Topic::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'section_id' => $section->id, 'title' => 'Ikkinchi', 'description' => null]);

    $this->actingAs($teacher)->get(route('topics.index'))
        ->assertSee('data-update-url="'.route('topic.update', $second->id).'"', false)
        ->assertSee('id="editTopicForm"', false);

    expect(substr_count($this->actingAs($teacher)->get(route('topics.index'))->getContent(), 'id="editTopicModal"'))->toBe(1);
});

test('topics and video lessons live on separate pages', function () {
    $teacher = curriculumTeacher();
    [$science, $grade] = curriculumReference();
    $section = Section::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => 'Mexanika', 'description' => null, 'price' => 0]);
    Topic::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'section_id' => $section->id, 'title' => 'Tezlik', 'description' => null]);

    $this->actingAs($teacher)->get(route('topics.index'))
        ->assertOk()
        ->assertSee('<h1>Bo&#039;lim va mavzular</h1>', false)
        ->assertSee('id="sectionTopicForm"', false)
        ->assertDontSee('id="lessonForm"', false);

    $this->actingAs($teacher)->get(route('lesson'))
        ->assertOk()
        ->assertSee('id="lessonForm"', false)
        ->assertSee('<optgroup label="Mexanika — Fizika · 7-sinf">', false)
        ->assertSee(route('topics.index'), false)
        ->assertDontSee('id="sectionTopicForm"', false);
});

test('creating a section and topic returns to the topics page', function () {
    $teacher = curriculumTeacher();
    [$science, $grade] = curriculumReference();

    $this->actingAs($teacher)->post(route('sections.store'), [
        'science_id' => $science->id, 'grade_id' => $grade->id,
        'section_title' => 'Optika', 'topic_title' => "Yorug'lik", 'price' => 0,
    ])->assertRedirect(route('topics.index'));

    expect(Topic::where('title', "Yorug'lik")->exists())->toBeTrue();
});

test('the topics page stays available when video lessons are switched off', function () {
    config(['features.lessons_enabled' => false]);

    $this->actingAs(curriculumTeacher())->get(route('topics.index'))
        ->assertOk()
        ->assertDontSee(route('lesson'), false);
});
