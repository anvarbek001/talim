<?php

use App\Models\Grade;
use App\Models\Science;
use App\Models\Section;
use App\Models\Topic;
use App\Models\TopicTest;
use App\Models\User;
use App\Services\Ai\GeminiClient;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    config([
        'features.ai_enabled' => true,
        'services.gemini.api_key' => 'test-key',
        'services.gemini.model' => 'gemini-4-hydrogen',
    ]);
});

function aiGeneratorTeacher(): User
{
    $teacher = User::factory()->teacher()->create();
    $teacher->assignRole('teacher');

    return grantAiAccess($teacher);
}

function geminiQuestionsJson(int $count = 2): string
{
    $questions = [];
    for ($i = 0; $i < $count; $i++) {
        $questions[] = [
            'question' => 'Fotosintez qaysi organoidda boradi? '.$i,
            'options' => ['Mitoxondriya', 'Xloroplast', 'Yadro', 'Ribosoma'],
            'correct_index' => 1,
            'explanation' => 'Fotosintez xloroplastda boradi.',
        ];
    }

    return json_encode(['questions' => $questions], JSON_UNESCAPED_UNICODE);
}

function topicPayload(array $overrides = []): array
{
    return [
        'subject' => 'Biologiya',
        'topic_text' => str_repeat("Fotosintez — yashil o'simliklarda yorug'lik energiyasi hisobiga organik modda hosil bo'lishi. ", 3),
        'count' => 3,
        'difficulty' => 'medium',
        ...$overrides,
    ];
}

test('a teacher can generate test questions with gemini', function () {
    Http::fake(['generativelanguage.googleapis.com/*' => Http::response([
        'id' => 'int_1',
        'status' => 'completed',
        'steps' => [['type' => 'model_output', 'content' => [['type' => 'text', 'text' => geminiQuestionsJson(3)]]]],
    ])]);

    $teacher = aiGeneratorTeacher();

    $this->actingAs($teacher)
        ->from(route('teacher-ai.tests.create'))
        ->post(route('teacher-ai.tests.generate'), topicPayload())
        ->assertRedirect(route('teacher-ai.tests.create'))
        ->assertSessionHas('ai_questions', fn (array $questions) => count($questions) === 3 && $questions[0]['correct_index'] === 1);

    $this->actingAs($teacher)->get(route('teacher-ai.tests.create'))
        ->assertOk()
        ->assertSee('Xloroplast')
        ->assertSee('Fotosintez xloroplastda boradi.');

    Http::assertSent(fn (Request $request) => $request->url() === 'https://generativelanguage.googleapis.com/v1beta/interactions'
        && $request->hasHeader('x-goog-api-key', 'test-key')
        && $request['model'] === 'gemini-4-hydrogen'
        && $request['response_format']['mime_type'] === 'application/json'
        && str_contains($request['input'], 'Fotosintez'));
});

test('a busy model falls back to the next configured model', function () {
    config(['services.gemini.fallback_models' => ['gemini-3.5-flash-lite']]);

    Http::fakeSequence('generativelanguage.googleapis.com/*')
        ->push(['error' => ['code' => 'service_unavailable', 'message' => 'high demand']], 503)
        ->push(['output_text' => geminiQuestionsJson(3)]);

    $this->actingAs(aiGeneratorTeacher())
        ->post(route('teacher-ai.tests.generate'), topicPayload(['topic_text' => "5-sinf uchun Ildizpoyali o'simliklar mavzusida savollar"]))
        ->assertSessionHas('ai_questions', fn (array $questions) => count($questions) === 3);

    $models = Http::recorded()->map(fn (array $pair) => $pair[0]['model'])->all();
    expect($models)->toBe(['gemini-4-hydrogen', 'gemini-3.5-flash-lite']);
});

test('invalid questions from the model are dropped', function () {
    $json = json_encode(['questions' => [
        ['question' => 'Yaxshi savol?', 'options' => ['A', 'B', 'C', 'D'], 'correct_index' => 2, 'explanation' => ''],
        ['question' => 'Uch variantli savol', 'options' => ['A', 'B', 'C'], 'correct_index' => 0, 'explanation' => ''],
        ['question' => 'Indeks xato', 'options' => ['A', 'B', 'C', 'D'], 'correct_index' => 7, 'explanation' => ''],
    ]]);
    Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['output_text' => $json])]);

    $this->actingAs(aiGeneratorTeacher())
        ->post(route('teacher-ai.tests.generate'), topicPayload(['count' => 3]))
        ->assertSessionHas('ai_questions', fn (array $questions) => count($questions) === 1 && $questions[0]['question'] === 'Yaxshi savol?');
});

test('gemini errors are shown as friendly messages', function () {
    Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['error' => ['code' => 'quota_exceeded', 'message' => 'quota']], 429)]);

    $this->actingAs(aiGeneratorTeacher())
        ->post(route('teacher-ai.tests.generate'), topicPayload())
        ->assertSessionHas('error', fn (string $message) => str_contains($message, 'limit'))
        ->assertSessionMissing('ai_questions');
});

test('the generator explains when the api key is missing', function () {
    config(['services.gemini.api_key' => null, 'services.gemini.extra_api_keys' => []]);
    Http::fake();

    $this->actingAs(aiGeneratorTeacher())->get(route('teacher-ai.tests.create'))
        ->assertOk()
        ->assertSee('GEMINI_API_KEY');

    $this->actingAs(aiGeneratorTeacher())
        ->post(route('teacher-ai.tests.generate'), topicPayload())
        ->assertSessionHas('error', fn (string $message) => str_contains($message, 'GEMINI_API_KEY'));

    Http::assertNothingSent();
});

test('the topic text is validated', function () {
    Http::fake();

    $this->actingAs(aiGeneratorTeacher())
        ->post(route('teacher-ai.tests.generate'), topicPayload(['topic_text' => 'qisqa', 'count' => 50]))
        ->assertSessionHasErrors(['topic_text', 'count']);

    Http::assertNothingSent();
});

test('the ai section is hidden when the feature flag is off', function () {
    config(['features.ai_enabled' => false]);

    $this->actingAs(aiGeneratorTeacher())->get('/teacher/ai/test-generator')->assertNotFound();
    $this->actingAs(aiGeneratorTeacher())->get(route('tests.index'))->assertOk()->assertDontSee("Sinab ko'rish (beta)");
});

test('the tests page links to the generator when ai is enabled', function () {
    $this->actingAs(aiGeneratorTeacher())->get(route('tests.index'))
        ->assertOk()
        ->assertSee(route('teacher-ai.tests.create'), false);
});

test('students cannot use the generator', function () {
    $student = User::factory()->student()->create();
    $student->assignRole('student');
    grantAiAccess($student);

    $this->actingAs($student)->get(route('teacher-ai.tests.create'))->assertRedirect(route('student_dashboard'));
});

test('the gemini client reads text from every known response shape', function (array $body) {
    expect(app(GeminiClient::class)->extractText($body))->toBe('{"ok":true}');
})->with([
    'output_text' => [['output_text' => '{"ok":true}']],
    'steps' => [['steps' => [['type' => 'thought', 'content' => []], ['type' => 'model_output', 'content' => [['type' => 'text', 'text' => '{"ok":true}']]]]]],
    'candidates' => [['candidates' => [['content' => ['parts' => [['text' => 'fikr', 'thought' => true], ['text' => '{"ok":true}']]]]]]],
]);

function aiTopicFor(User $teacher): Topic
{
    $science = new Science(['title' => 'Biologiya', 'icon' => 'bi-flower1']);
    $science->color = '#22aa55';
    $science->save();
    $grade = Grade::create(['title' => '5-sinf']);
    $section = Section::create([
        'user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id,
        'title' => "O'simliklar", 'description' => null, 'price' => 0,
    ]);

    return Topic::create([
        'user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id,
        'section_id' => $section->id, 'title' => 'Ildizpoyali o\'simliklar', 'description' => null,
    ]);
}

/**
 * @return array<string, mixed>
 */
function aiSavePayload(Topic $topic, array $overrides = []): array
{
    return [
        'topic_id' => $topic->id,
        'title' => 'Ildizpoya testi',
        'duration_minutes' => 10,
        'questions' => [
            0 => ['text' => 'Ildizpoya nima?', 'correct' => 1, 'options' => [['text' => 'Ildiz'], ['text' => "O'zgargan novda"], ['text' => 'Barg'], ['text' => 'Gul']]],
            // Brauzerda bitta savol o'chirilgan — indekslar uzilgan holda keladi.
            2 => ['text' => 'Qaysi biri ildizpoyali?', 'correct' => 0, 'options' => [['text' => 'Qirqquloq'], ['text' => 'Olma'], ['text' => "O'rik"], ['text' => 'Bodom']]],
        ],
        ...$overrides,
    ];
}

test('generated questions stay on the page as an editable save form', function () {
    $teacher = aiGeneratorTeacher();
    aiTopicFor($teacher);

    $this->actingAs($teacher)
        ->withSession(['ai_questions' => [[
            'question' => 'Ildizpoya nima?', 'options' => ['A1', 'B1', 'C1', 'D1'], 'correct_index' => 1, 'explanation' => 'Izoh',
        ]]])
        ->get(route('teacher-ai.tests.create'))
        ->assertOk()
        ->assertSee(route('teacher-ai.tests.save'), false)
        ->assertSee('name="questions[0][options][1][text]"', false)
        ->assertSee('Testni saqlash')
        ->assertSee("Ildizpoyali o'simliklar");
});

test('a teacher can save the reviewed questions as a topic test', function () {
    $teacher = aiGeneratorTeacher();
    $topic = aiTopicFor($teacher);

    $this->actingAs($teacher)
        ->withSession(['ai_questions' => [['question' => 'x', 'options' => ['a', 'b', 'c', 'd'], 'correct_index' => 0, 'explanation' => '']]])
        ->post(route('teacher-ai.tests.save'), aiSavePayload($topic))
        ->assertRedirect(route('tests.index'))
        ->assertSessionHas('success')
        ->assertSessionMissing('ai_questions');

    $test = TopicTest::with('questions.options')->sole();

    expect($test->user_id)->toBe($teacher->id)
        ->and($test->topic_id)->toBe($topic->id)
        ->and($test->section_id)->toBe($topic->section_id)
        ->and($test->science_id)->toBe($topic->science_id)
        ->and($test->questions)->toHaveCount(2)
        ->and($test->questions[0]->options->firstWhere('is_correct', true)->option_text)->toBe("O'zgargan novda")
        ->and($test->questions[1]->question)->toBe('Qaysi biri ildizpoyali?')
        ->and($test->questions[1]->options->firstWhere('is_correct', true)->option_text)->toBe('Qirqquloq');
});

test('a teacher cannot save into another teachers topic', function () {
    $teacher = aiGeneratorTeacher();
    $foreignTopic = aiTopicFor(aiGeneratorTeacher());

    $this->actingAs($teacher)
        ->post(route('teacher-ai.tests.save'), aiSavePayload($foreignTopic))
        ->assertSessionHasErrors('topic_id');

    expect(TopicTest::count())->toBe(0);
});

test('an invalid save keeps the teachers edits on the page', function () {
    $teacher = aiGeneratorTeacher();
    $topic = aiTopicFor($teacher);

    $this->actingAs($teacher)
        ->from(route('teacher-ai.tests.create'))
        ->post(route('teacher-ai.tests.save'), aiSavePayload($topic, ['title' => '']))
        ->assertRedirect(route('teacher-ai.tests.create'))
        ->assertSessionHasErrors('title');

    $this->actingAs($teacher)->get(route('teacher-ai.tests.create'))
        ->assertSee('Qaysi biri ildizpoyali?')
        ->assertSee('Qirqquloq');

    expect(TopicTest::count())->toBe(0);
});

test('when one api key runs out of quota the next extra key is used', function () {
    config([
        'services.gemini.api_key' => 'key-one',
        'services.gemini.extra_api_keys' => ['key-two', 'key-three'],
        'services.gemini.fallback_models' => [],
    ]);

    Http::fakeSequence('generativelanguage.googleapis.com/*')
        ->push(['error' => ['code' => 429, 'message' => 'quota']], 429)
        ->push(['output_text' => geminiQuestionsJson(3)])
        ->push(['output_text' => geminiQuestionsJson(3)]);

    $teacher = aiGeneratorTeacher();
    $payload = topicPayload(['topic_text' => "5-sinf uchun Ildizpoyali o'simliklar mavzusida savollar"]);

    $this->actingAs($teacher)->post(route('teacher-ai.tests.generate'), $payload)
        ->assertSessionHas('ai_questions', fn (array $questions) => count($questions) === 3);

    // Limiti tugagan birinchi kalit keyingi so'rovda chetlab o'tiladi.
    $this->actingAs($teacher)->post(route('teacher-ai.tests.generate'), $payload)
        ->assertSessionHas('ai_questions');

    $keys = Http::recorded()->map(fn (array $pair) => $pair[0]->header('x-goog-api-key')[0])->all();
    expect($keys)->toBe(['key-one', 'key-two', 'key-two']);
});

test('extra keys also go through the fallback models before giving up', function () {
    config([
        'services.gemini.api_key' => 'key-one',
        'services.gemini.extra_api_keys' => ['key-two'],
        'services.gemini.fallback_models' => ['gemini-3.5-flash-lite'],
    ]);

    Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['error' => ['code' => 429]], 429)]);

    $this->actingAs(aiGeneratorTeacher())
        ->post(route('teacher-ai.tests.generate'), topicPayload(['topic_text' => "5-sinf uchun Ildizpoyali o'simliklar mavzusida savollar"]))
        ->assertSessionHas('error');

    $attempts = Http::recorded()->map(fn (array $pair) => $pair[0]->header('x-goog-api-key')[0].'/'.$pair[0]['model'])->all();
    expect($attempts)->toBe([
        'key-one/gemini-4-hydrogen', 'key-one/gemini-3.5-flash-lite',
        'key-two/gemini-4-hydrogen', 'key-two/gemini-3.5-flash-lite',
    ]);
});
