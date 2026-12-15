<?php

use App\Enums\GameType;
use App\Models\AnagrammaGroup;
use App\Models\GamePlan;
use App\Models\GameSet;
use App\Models\Grade;
use App\Models\Purchase;
use App\Models\Science;
use App\Models\Section;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\TopicTest;
use App\Models\User;
use App\Models\YesNoGroup;
use App\Services\SertifikatTestService;
use App\Services\TopicTestService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    config([
        'features.ai_enabled' => true,
        'services.gemini.api_key' => 'test-key',
        'services.gemini.model' => 'gemini-4-hydrogen',
        'services.gemini.fallback_models' => [],
    ]);
});

function aiUser(string $role): User
{
    $user = User::factory()->create();
    $user->assignRole($role);

    return grantAiAccess($user);
}

function fakeGemini(array $payload): void
{
    Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['output_text' => json_encode($payload, JSON_UNESCAPED_UNICODE)])]);
}

function aiSubscribedTeacher(): User
{
    $teacher = aiUser('teacher');
    Purchase::create([
        'user_id' => $teacher->id,
        'purchasable_type' => GamePlan::class,
        'purchasable_id' => GamePlan::current()->id,
        'price' => 45000,
        'expires_at' => now()->addMonth(),
    ]);

    return $teacher;
}

function aiTopicTest(User $teacher): TopicTest
{
    $science = new Science(['title' => 'Matematika', 'icon' => 'bi-calculator']);
    $science->color = '#000000';
    $science->save();
    $grade = Grade::create(['title' => '5-sinf']);
    $section = Section::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => 'Algebra', 'description' => null]);
    $topic = Topic::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'section_id' => $section->id, 'title' => 'Qo\'shish', 'description' => null]);

    return app(TopicTestService::class)->create([
        'science_id' => $science->id, 'grade_id' => $grade->id, 'section_id' => $section->id, 'topic_id' => $topic->id,
        'title' => 'Qo\'shish testi', 'duration_minutes' => 20,
        'questions' => [
            ['text' => '2 + 2 nechchiga teng?', 'options' => [['text' => '3'], ['text' => '4']], 'correct' => 1],
            ['text' => '3 + 3 nechchiga teng?', 'options' => [['text' => '6'], ['text' => '7']], 'correct' => 0],
        ],
    ], $teacher->id);
}

/**
 * O'quvchi testni ishlaydi: 1-savolga to'g'ri, 2-savolga xato javob beradi.
 */
function aiSubmittedAttempt(User $student, TopicTest $test): TestAttempt
{
    test()->actingAs($student)->post(route('student-tests.start', ['topic', $test->id]));
    $attempt = TestAttempt::where('user_id', $student->id)->latest('id')->first();
    $questions = $test->questions()->with('options')->get();

    test()->actingAs($student)->post(route('student-tests.submit', $attempt), ['answers' => [
        $questions[0]->id => $questions[0]->options->firstWhere('is_correct', true)->id,
        $questions[1]->id => $questions[1]->options->firstWhere('is_correct', false)->id,
    ]]);

    return $attempt->refresh();
}

function analysisPayload(): array
{
    return ['summary' => "Qo'shishda xatolar bor.", 'weak_topics' => ["Ikki xonali qo'shish"], 'strengths' => ['Tez ishlaydi'], 'recommendations' => ['Har kuni 10 ta misol']];
}

// ─── O'yinlar ───────────────────────────────────────────────────────────

test('a teacher can fill a quiz set with ai generated questions', function () {
    fakeGemini(['items' => [
        ['question' => 'Fotosintez qayerda boradi?', 'correct' => 'Xloroplast', 'wrong1' => 'Yadro', 'wrong2' => 'Ribosoma', 'wrong3' => 'Mitoxondriya'],
        ['question' => 'Javobsiz savol', 'correct' => '', 'wrong1' => 'A'],
    ]]);
    $teacher = aiSubscribedTeacher();
    $set = GameSet::factory()->create(['user_id' => $teacher->id, 'game' => GameType::Quiz]);

    $this->actingAs($teacher)->from(route('games.sets.show', $set))
        ->post(route('games.sets.ai-fill', $set), ['ai_topic' => '7-sinf biologiya, fotosintez', 'ai_count' => 5])
        ->assertRedirect(route('games.sets.show', $set))
        ->assertSessionHas('ai_success');

    expect($set->items()->count())->toBe(1)
        ->and($set->items()->first()->data['correct'])->toBe('Xloroplast');

    Http::assertSent(fn (Request $request) => str_contains($request['system_instruction'], 'Viktorina') && str_contains($request['input'], 'fotosintez'));
});

test('the sort game never gets more than four groups from ai', function () {
    fakeGemini(['items' => collect(range(1, 6))->map(fn (int $i) => ['item' => "Element {$i}", 'category' => "Guruh {$i}"])->all()]);
    $teacher = aiSubscribedTeacher();
    $set = GameSet::factory()->create(['user_id' => $teacher->id, 'game' => GameType::Sort]);

    $this->actingAs($teacher)->post(route('games.sets.ai-fill', $set), ['ai_topic' => 'Hayvonlar', 'ai_count' => 6]);

    expect($set->items()->count())->toBe(4);
});

test('anagram and yes-no groups can be filled with ai', function () {
    $teacher = aiUser('teacher');
    $anagramGroup = AnagrammaGroup::create(['user_id' => $teacher->id, 'name' => 'Biologiya', 'token' => Str::random(32)]);
    $yesNoGroup = YesNoGroup::create(['user_id' => $teacher->id, 'name' => 'Tarix', 'token' => Str::random(32)]);

    Http::fakeSequence('generativelanguage.googleapis.com/*')
        ->push(['output_text' => json_encode(['items' => [['word' => 'xlorofill', 'hint' => 'Yashil pigment'], ['word' => 'ikki so\'z', 'hint' => 'yaroqsiz']]])])
        ->push(['output_text' => json_encode(['items' => [['statement' => 'Amir Temur 1336-yilda tug\'ilgan.', 'answer' => true, 'explanation' => 'Ha, 1336-yil.']]])]);

    $this->actingAs($teacher)->post(route('anagramma.ai-fill', $anagramGroup), ['ai_topic' => 'Biologiya atamalari', 'ai_count' => 5])
        ->assertSessionHas('ai_success');
    expect($anagramGroup->anagrams()->pluck('word')->all())->toBe(['XLOROFILL']);

    $this->actingAs($teacher)->post(route('yesno.ai-fill', $yesNoGroup), ['ai_topic' => 'Temuriylar', 'ai_count' => 5]);
    expect($yesNoGroup->questions()->first())->answer->toBeTrue()->user_id->toBe($teacher->id);
});

test('a teacher cannot fill someone elses game set', function () {
    Http::fake();
    $set = GameSet::factory()->create(['user_id' => aiSubscribedTeacher()->id, 'game' => GameType::Quiz]);

    $this->actingAs(aiSubscribedTeacher())
        ->post(route('games.sets.ai-fill', $set), ['ai_topic' => 'Mavzu', 'ai_count' => 5])
        ->assertForbidden();

    Http::assertNothingSent();
});

test('game pages show the ai fill form only when ai is enabled', function () {
    $teacher = aiSubscribedTeacher();
    $set = GameSet::factory()->create(['user_id' => $teacher->id, 'game' => GameType::Quiz]);

    $this->actingAs($teacher)->get(route('games.sets.show', $set))->assertOk()->assertSee(route('games.sets.ai-fill', $set), false);
    $this->actingAs($teacher)->get(route('games.index', GameType::Quiz))->assertOk()->assertSee('Beta · Ishlayapti');

    config(['features.ai_enabled' => false]);

    $this->actingAs($teacher)->get(route('games.sets.show', $set))->assertOk()->assertDontSee(route('games.sets.ai-fill', $set), false);
    $this->actingAs($teacher)->get(route('games.index', GameType::Quiz))->assertSee('Tez orada')->assertDontSee('Beta · Ishlayapti');
    $this->actingAs($teacher)->post("/game-sets/{$set->id}/ai-fill", ['ai_topic' => 'x', 'ai_count' => 5])->assertNotFound();
});

// ─── O'quvchi ───────────────────────────────────────────────────────────

test('a student gets a personal analysis of their results and it is cached', function () {
    fakeGemini(analysisPayload());
    $student = aiUser('student');
    aiSubmittedAttempt($student, aiTopicTest(aiUser('teacher')));

    $this->actingAs($student)->postJson(route('student-ai.analysis'))
        ->assertOk()
        ->assertJsonPath('summary', "Qo'shishda xatolar bor.")
        ->assertJsonPath('sections.2.title', 'Shaxsiy tayyorlanish rejasi');

    $this->actingAs($student)->postJson(route('student-ai.analysis'))->assertOk()->assertJsonPath('cached', true);

    Http::assertSentCount(1);
    Http::assertSent(fn (Request $request) => str_contains($request['input'], '3 + 3 nechchiga teng?')
        && str_contains($request['input'], 'tanlangan: 7')
        && ! str_contains($request['input'], $student->name));
});

test('a student without results gets a friendly message', function () {
    Http::fake();

    $this->actingAs(aiUser('student'))->postJson(route('student-ai.analysis'))
        ->assertStatus(422)
        ->assertJsonPath('message', "Tahlil uchun hali natija yo'q. Avval testlar ishlanishi kerak.");

    Http::assertNothingSent();
});

test('a student can ask why an answer was wrong', function () {
    fakeGemini(['explanation' => '3 + 3 = 6, chunki uchga uchni qo\'shamiz.', 'tip' => "Qo'shish jadvalini takrorlang."]);
    $student = aiUser('student');
    $attempt = aiSubmittedAttempt($student, aiTopicTest(aiUser('teacher')));
    $wrongAnswer = $attempt->answers()->where('score', 0)->first();

    $this->actingAs($student)->get(route('student-tests.result', $attempt))
        ->assertOk()
        ->assertSee(route('student-ai.explain', [$attempt, $wrongAnswer]), false)
        ->assertSee('Nega xato?');

    $this->actingAs($student)->postJson(route('student-ai.explain', [$attempt, $wrongAnswer]))
        ->assertOk()
        ->assertJsonPath('summary', '3 + 3 = 6, chunki uchga uchni qo\'shamiz.')
        ->assertJsonPath('sections.0.items.0', "Qo'shish jadvalini takrorlang.");

    $this->actingAs(aiUser('student'))->postJson(route('student-ai.explain', [$attempt, $wrongAnswer]))->assertForbidden();
});

test('the student statistics page offers the ai analysis button', function () {
    $this->actingAs(aiUser('student'))->get(route('student-statistics.index'))
        ->assertOk()
        ->assertSee(route('student-ai.analysis'), false)
        ->assertSee('Natijalarimni tahlil qilish');
});

// ─── O'qituvchi ─────────────────────────────────────────────────────────

test('a teacher can analyse one student and the whole group', function () {
    fakeGemini(analysisPayload());
    $teacher = aiUser('teacher');
    $test = aiTopicTest($teacher);
    $student = aiUser('student');
    aiSubmittedAttempt($student, $test);

    $this->actingAs($teacher)->get(route('teacher-students.index'))
        ->assertOk()
        ->assertSee("Guruh bo'yicha umumiy tahlil")
        ->assertSee("SI: shu o'quvchini tahlil qilish");

    $this->actingAs($teacher)->postJson(route('teacher-ai.analysis'), ['student_id' => $student->id])
        ->assertOk()->assertJsonPath('sections.2.title', 'Tavsiyalar');

    $this->actingAs($teacher)->postJson(route('teacher-ai.analysis'))->assertOk();

    // Boshqa o'qituvchining o'quvchisi emas.
    $this->actingAs($teacher)->postJson(route('teacher-ai.analysis'), ['student_id' => aiUser('student')->id])->assertNotFound();

    Http::assertSentCount(2);
});

test('a teacher gets an ai score suggestion for a written answer', function () {
    fakeGemini(['score' => 99, 'reason' => 'Javob to\'liq.', 'issues' => []]);
    $teacher = aiUser('teacher');
    $student = aiUser('student');

    $sertifikatTest = app(SertifikatTestService::class)->create([
        'science_id' => tap(new Science(['title' => 'Ona tili', 'icon' => 'bi-book']), function (Science $science) {
            $science->color = '#000000';
            $science->save();
        })->id,
        'level' => 'B1',
        'title' => 'Sertifikat', 'duration_minutes' => 30,
        'questions' => [['text' => 'Savol?', 'options' => [['text' => 'A'], ['text' => 'B']], 'correct' => 0]],
        'written_questions' => [['text' => 'Insho yozing', 'max_score' => 10]],
    ], $teacher->id);

    $this->actingAs($student)->post(route('student-tests.start', ['sertifikat', $sertifikatTest->id]));
    $attempt = TestAttempt::first();
    $written = $sertifikatTest->writtenQuestions()->first();
    $this->actingAs($student)->post(route('student-tests.submit', $attempt), ['written_answers' => [$written->id => 'Mening inshom.']]);
    $answer = $attempt->answers()->where('questionable_type', $written::class)->first();

    $this->actingAs($teacher)->get(route('teacher-students.result', $attempt))
        ->assertOk()->assertSee('SI ball taklifi');

    $this->actingAs($teacher)->postJson(route('teacher-ai.score', [$attempt, $answer]))
        ->assertOk()
        ->assertJsonPath('score', 10);

    $this->actingAs(aiUser('teacher'))->postJson(route('teacher-ai.score', [$attempt, $answer]))->assertForbidden();
});
