<?php

use App\Mcp\Servers\DarsQilServer;
use App\Mcp\Tools\CreateSectionWithTopicsTool;
use App\Mcp\Tools\CreateTopicTestTool;
use App\Mcp\Tools\ListMyCurriculumTool;
use App\Mcp\Tools\ListMyTestsTool;
use App\Mcp\Tools\ListSubjectsTool;
use App\Mcp\Tools\MyResultsTool;
use App\Mcp\Tools\StudentResultsTool;
use App\Models\AllAccessPlan;
use App\Models\Grade;
use App\Models\Purchase;
use App\Models\Science;
use App\Models\Section;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\TopicTest;
use App\Models\User;
use App\Services\TopicTestService;
use Database\Seeders\RolePermissionSeeder;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\Passport;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

/**
 * Claude konnektori faqat obunachilarga ochiq: o'qituvchiga Premium, o'quvchiga o'qituvchi obunasi beriladi.
 */
function mcpUser(string $role, bool $subscribed = true): User
{
    $user = User::factory()->create();
    $user->assignRole($role);

    if ($subscribed) {
        $teacherSubscription = $role === 'student' ? User::factory()->create() : null;

        Purchase::create([
            'user_id' => $user->id,
            'purchasable_type' => $teacherSubscription ? User::class : AllAccessPlan::class,
            'purchasable_id' => $teacherSubscription?->id ?? AllAccessPlan::current()->id,
            'price' => 50000,
            'expires_at' => now()->addMonth(),
        ]);
    }

    return $user;
}

function mcpTopicTest(User $teacher): TopicTest
{
    $science = Science::firstOrNew(['title' => 'Matematika'], ['icon' => 'bi-calculator']);
    $science->color = '#000000';
    $science->save();
    $grade = Grade::firstOrCreate(['title' => '5-sinf']);
    $section = Section::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => 'Algebra', 'description' => null]);
    $topic = Topic::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'section_id' => $section->id, 'title' => "Qo'shish", 'description' => null]);

    return app(TopicTestService::class)->create([
        'science_id' => $science->id, 'grade_id' => $grade->id, 'section_id' => $section->id, 'topic_id' => $topic->id,
        'title' => "Qo'shish testi", 'duration_minutes' => 20,
        'questions' => [
            ['text' => '2 + 2 nechchiga teng?', 'options' => [['text' => '3'], ['text' => '4']], 'correct' => 1],
            ['text' => '3 + 3 nechchiga teng?', 'options' => [['text' => '6'], ['text' => '7']], 'correct' => 0],
        ],
    ], $teacher->id);
}

/**
 * O'quvchi testni ishlaydi: 1-savolga to'g'ri, 2-savolga xato javob beradi.
 */
function mcpSubmittedAttempt(User $student, TopicTest $test): TestAttempt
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

function mcpToolNames(): array
{
    $response = test()->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list', 'params' => []]);
    $response->assertOk();

    return collect($response->json('result.tools'))->pluck('name')->sort()->values()->all();
}

test('the mcp endpoint requires an oauth token', function () {
    $this->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list'])->assertUnauthorized();
});

test('claude cannot be connected without a subscription', function () {
    $teacher = mcpUser('teacher', subscribed: false);
    $student = mcpUser('student', subscribed: false);

    foreach ([$teacher, $student] as $user) {
        Passport::actingAs($user, ['mcp:use']);
        $this->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 7, 'method' => 'tools/list', 'params' => []])
            ->assertForbidden()
            ->assertJsonPath('id', 7)
            ->assertJsonPath('error.code', -32001);
    }
});

test('the authorization screen offers premium instead of approval to non subscribers', function () {
    $user = mcpUser('teacher', subscribed: false);
    $client = app(ClientRepository::class)->createAuthorizationCodeGrantClient('Claude', ['https://claude.ai/api/mcp/auth_callback']);

    $this->actingAs($user)->get(route('passport.authorizations.authorize', [
        'client_id' => $client->id,
        'redirect_uri' => 'https://claude.ai/api/mcp/auth_callback',
        'response_type' => 'code',
        'scope' => 'mcp:use',
        'state' => 'xyz',
        'code_challenge' => rtrim(strtr(base64_encode(hash('sha256', str_repeat('a', 64), true)), '+/', '-_'), '='),
        'code_challenge_method' => 'S256',
    ]))->assertOk()
        ->assertSee('Claude konnektori Premium obunachilar uchun')
        ->assertSee(route('teacher-plans.index'), false)
        ->assertDontSee('id="authorizeForm"', false);
});

test('oauth discovery metadata is published for claude', function () {
    $this->getJson('/.well-known/oauth-authorization-server')
        ->assertOk()
        ->assertJsonPath('authorization_endpoint', route('passport.authorizations.authorize'))
        ->assertJsonPath('token_endpoint', route('passport.token'));

    $this->getJson('/.well-known/oauth-protected-resource/mcp')->assertOk();
});

test('teachers and students see only the tools meant for them', function () {
    $teacher = mcpUser('teacher');
    $student = mcpUser('student');

    Passport::actingAs($teacher, ['mcp:use']);
    expect(mcpToolNames())->toBe([
        'create-section-with-topics-tool', 'create-topic-test-tool', 'list-my-curriculum-tool',
        'list-my-tests-tool', 'list-subjects-tool', 'student-results-tool',
    ]);

    Passport::actingAs($student, ['mcp:use']);
    expect(mcpToolNames())->toBe(['list-subjects-tool', 'my-results-tool']);
});

test('a teacher can create a section with topics and see it in the curriculum', function () {
    $teacher = mcpUser('teacher');
    $test = mcpTopicTest($teacher);

    DarsQilServer::actingAs($teacher)->tool(CreateSectionWithTopicsTool::class, [
        'science_id' => $test->science_id,
        'grade_id' => $test->grade_id,
        'section_title' => 'Geometriya',
        'topics' => [['title' => 'Uchburchaklar'], ['title' => "To'rtburchaklar", 'description' => 'Turlari']],
    ])->assertOk()->assertSee("\\\"Geometriya\\\" bo'limi 2 ta mavzu bilan yaratildi.");

    $section = Section::where('title', 'Geometriya')->firstOrFail();
    expect($section->user_id)->toBe($teacher->id)
        ->and((int) $section->price)->toBe(0)
        ->and($section->topics()->pluck('title')->all())->toBe(['Uchburchaklar', "To'rtburchaklar"]);

    DarsQilServer::actingAs($teacher)->tool(ListMyCurriculumTool::class, ['search' => 'uchburchak'])
        ->assertOk()
        ->assertSee('Geometriya')
        ->assertDontSee('Algebra');
});

test('a teacher cannot add topics to another teachers section', function () {
    $other = mcpUser('teacher');
    $foreignSection = mcpTopicTest($other)->section;

    DarsQilServer::actingAs(mcpUser('teacher'))->tool(CreateSectionWithTopicsTool::class, [
        'section_id' => $foreignSection->id,
        'topics' => [['title' => 'Begona mavzu']],
    ])->assertHasErrors();

    expect(Topic::where('title', 'Begona mavzu')->exists())->toBeFalse();
});

test('a teacher can create a topic test through claude and read it back', function () {
    $teacher = mcpUser('teacher');
    $topic = mcpTopicTest($teacher)->topic;

    DarsQilServer::actingAs($teacher)->tool(CreateTopicTestTool::class, [
        'topic_id' => $topic->id,
        'title' => 'Claude testi',
        'duration_minutes' => 15,
        'questions' => [
            ['question' => '5 + 5 nechchiga teng?', 'options' => ['9', '10', '11'], 'correct_index' => 1],
            ['question' => '2 x 3 nechchiga teng?', 'options' => ['6', '5'], 'correct_index' => 0],
        ],
    ])->assertOk()->assertSee('2 ta savol');

    $created = TopicTest::where('title', 'Claude testi')->with('questions.options')->firstOrFail();
    expect($created->user_id)->toBe($teacher->id)
        ->and($created->section_id)->toBe($topic->section_id)
        ->and($created->questions)->toHaveCount(2)
        ->and($created->questions->first()->options->firstWhere('is_correct', true)->option_text)->toBe('10');

    DarsQilServer::actingAs($teacher)->tool(ListMyTestsTool::class, ['test_id' => $created->id])
        ->assertOk()
        ->assertSee('5 + 5 nechchiga teng?')
        ->assertSee('"correct_index":1', false);
});

test('a test with an invalid correct answer or a foreign topic is rejected', function () {
    $teacher = mcpUser('teacher');
    $topic = mcpTopicTest($teacher)->topic;
    $foreignTopic = mcpTopicTest(mcpUser('teacher'))->topic;
    $question = ['question' => 'Savol?', 'options' => ['A', 'B'], 'correct_index' => 0];

    DarsQilServer::actingAs($teacher)->tool(CreateTopicTestTool::class, [
        'topic_id' => $topic->id, 'title' => 'Xato test', 'duration_minutes' => 10,
        'questions' => [['question' => 'Savol?', 'options' => ['A', 'B'], 'correct_index' => 5]],
    ])->assertHasErrors();

    DarsQilServer::actingAs($teacher)->tool(CreateTopicTestTool::class, [
        'topic_id' => $foreignTopic->id, 'title' => 'Begona test', 'duration_minutes' => 10, 'questions' => [$question],
    ])->assertHasErrors();

    expect(TopicTest::whereIn('title', ['Xato test', 'Begona test'])->exists())->toBeFalse();
});

test('a student cannot use teacher tools', function () {
    DarsQilServer::actingAs(mcpUser('student'))->tool(CreateTopicTestTool::class, [
        'topic_id' => 1, 'title' => 'Test', 'duration_minutes' => 10, 'questions' => [],
    ])->assertHasErrors();
});

test('a teacher sees their students results with mistakes', function () {
    $teacher = mcpUser('teacher');
    $student = mcpUser('student');
    mcpSubmittedAttempt($student, mcpTopicTest($teacher));

    DarsQilServer::actingAs($teacher)->tool(StudentResultsTool::class)
        ->assertOk()
        ->assertSee($student->name)
        ->assertSee('"average_percent":50', false);

    DarsQilServer::actingAs($teacher)->tool(StudentResultsTool::class, ['student_id' => $student->id])
        ->assertOk()
        ->assertSee('3 + 3 nechchiga teng?')
        ->assertDontSee($student->email);

    DarsQilServer::actingAs(mcpUser('teacher'))->tool(StudentResultsTool::class, ['student_id' => $student->id])
        ->assertHasErrors();
});

test('a student sees only their own results and mistakes', function () {
    $student = mcpUser('student');
    $attempt = mcpSubmittedAttempt($student, mcpTopicTest(mcpUser('teacher')));

    DarsQilServer::actingAs($student)->tool(MyResultsTool::class)
        ->assertOk()
        ->assertSee('"attempts_submitted":1', false)
        ->assertSee("Qo'shish testi");

    DarsQilServer::actingAs($student)->tool(MyResultsTool::class, ['attempt_id' => $attempt->id])
        ->assertOk()
        ->assertSee('3 + 3 nechchiga teng?')
        ->assertSee('"correct":"6"', false);

    DarsQilServer::actingAs(mcpUser('student'))->tool(MyResultsTool::class, ['attempt_id' => $attempt->id])
        ->assertHasErrors();
});

test('subjects are listed for any platform user', function () {
    $teacher = mcpUser('teacher');
    mcpTopicTest($teacher);

    DarsQilServer::actingAs($teacher)->tool(ListSubjectsTool::class)
        ->assertOk()
        ->assertSee('Matematika')
        ->assertSee('5-sinf');
});

test('the authorization screen is shown in uzbek', function () {
    $user = mcpUser('teacher');
    $client = app(ClientRepository::class)->createAuthorizationCodeGrantClient('Claude', ['https://claude.ai/api/mcp/auth_callback']);

    $this->actingAs($user)->get(route('passport.authorizations.authorize', [
        'client_id' => $client->id,
        'redirect_uri' => 'https://claude.ai/api/mcp/auth_callback',
        'response_type' => 'code',
        'scope' => 'mcp:use',
        'state' => 'xyz',
        'code_challenge' => rtrim(strtr(base64_encode(hash('sha256', str_repeat('a', 64), true)), '+/', '-_'), '='),
        'code_challenge_method' => 'S256',
    ]))->assertOk()
        ->assertSee('Claude DarsQil hisobingizga ulanmoqchi')
        ->assertSee('Ruxsat berish');
});

test('the full oauth flow claude uses ends with a working mcp token', function () {
    $teacher = mcpUser('teacher');
    $redirectUri = 'https://claude.ai/api/mcp/auth_callback';
    $verifier = str_repeat('v', 64);
    $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');

    $clientId = $this->postJson('/oauth/register', ['client_name' => 'Claude', 'redirect_uris' => [$redirectUri]])
        ->assertCreated()
        ->json('client_id');

    $authorize = $this->actingAs($teacher)->get(route('passport.authorizations.authorize', [
        'client_id' => $clientId,
        'redirect_uri' => $redirectUri,
        'response_type' => 'code',
        'scope' => 'mcp:use',
        'state' => 'abc',
        'code_challenge' => $challenge,
        'code_challenge_method' => 'S256',
    ]))->assertOk();

    $approve = $this->actingAs($teacher)->post(route('passport.authorizations.approve'), [
        'state' => 'abc',
        'client_id' => $clientId,
        'auth_token' => $authorize->viewData('authToken'),
    ]);

    parse_str((string) parse_url($approve->headers->get('Location'), PHP_URL_QUERY), $query);
    expect($query)->toHaveKey('code');

    $token = $this->postJson(route('passport.token'), [
        'grant_type' => 'authorization_code',
        'client_id' => $clientId,
        'redirect_uri' => $redirectUri,
        'code_verifier' => $verifier,
        'code' => $query['code'],
    ])->assertOk()->json('access_token');

    $this->app['auth']->forgetGuards();

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list', 'params' => []])
        ->assertOk()
        ->assertJsonFragment(['name' => 'create-topic-test-tool']);
});
