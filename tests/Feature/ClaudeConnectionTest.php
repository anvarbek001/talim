<?php

use App\Contracts\AiClient;
use App\Exceptions\AiException;
use App\Models\User;
use App\Services\Ai\AiUsageLimiter;
use App\Services\Ai\ClaudeClient;
use App\Services\Ai\ClaudeClientFactory;
use App\Services\Ai\GeminiClient;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Mockery\MockInterface;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    config(['features.ai_enabled' => false, 'features.claude_connect_enabled' => true, 'services.gemini.api_key' => '']);
});

function claudeTeacher(?string $apiKey = null): User
{
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');

    if ($apiKey !== null) {
        $teacher->forceFill(['claude_api_key' => $apiKey, 'claude_connected_at' => now()])->save();
    }

    return $teacher;
}

/**
 * Factory'ni almashtiradi: haqiqiy Claude API'ga so'rov yuborilmaydi.
 */
function fakeClaude(callable $configure): MockInterface
{
    $client = Mockery::mock(ClaudeClient::class);
    $configure($client);

    test()->mock(ClaudeClientFactory::class, fn ($factory) => $factory->shouldReceive('make')->andReturn($client));

    return $client;
}

test('a user can connect a working claude api key and it is stored encrypted', function () {
    $teacher = claudeTeacher();
    fakeClaude(fn ($client) => $client->shouldReceive('verify')->once());

    $this->actingAs($teacher)
        ->put(route('ai-connection.update'), ['claude_api_key' => 'sk-ant-api03-test-key-1234'])
        ->assertRedirect(route('ai-connection.edit'))
        ->assertSessionHas('success');

    $teacher->refresh();
    $raw = DB::table('users')->where('id', $teacher->id)->value('claude_api_key');

    expect($teacher->hasOwnClaudeKey())->toBeTrue()
        ->and($teacher->claude_api_key)->toBe('sk-ant-api03-test-key-1234')
        ->and($raw)->not->toContain('sk-ant-')
        ->and($teacher->claude_connected_at)->not->toBeNull()
        ->and($teacher->toArray())->not->toHaveKey('claude_api_key');
});

test('a key that claude rejects is not saved', function () {
    $teacher = claudeTeacher();
    fakeClaude(fn ($client) => $client->shouldReceive('verify')->andThrow(new AiException("Claude API kaliti noto'g'ri yoki o'chirilgan.")));

    $this->actingAs($teacher)
        ->put(route('ai-connection.update'), ['claude_api_key' => 'sk-ant-api03-bad'])
        ->assertSessionHasErrors(['claude_api_key' => "Claude API kaliti noto'g'ri yoki o'chirilgan."]);

    expect($teacher->refresh()->hasOwnClaudeKey())->toBeFalse();
});

test('a value that is not a claude api key is rejected before calling claude', function () {
    $teacher = claudeTeacher();
    $this->mock(ClaudeClientFactory::class, fn ($factory) => $factory->shouldNotReceive('make'));

    $this->actingAs($teacher)
        ->put(route('ai-connection.update'), ['claude_api_key' => 'AIzaSy-not-a-claude-key'])
        ->assertSessionHasErrors('claude_api_key');
});

test('a user can disconnect their claude key', function () {
    $teacher = claudeTeacher('sk-ant-api03-test');

    $this->actingAs($teacher)->delete(route('ai-connection.destroy'))->assertRedirect(route('ai-connection.edit'));

    expect($teacher->refresh()->hasOwnClaudeKey())->toBeFalse();
});

test('the connection page shows a masked key, never the full key', function () {
    $teacher = claudeTeacher('sk-ant-api03-secretsecret-WXYZ');

    $this->actingAs($teacher)->get(route('ai-connection.edit'))
        ->assertOk()
        ->assertSee('Claude ulangan')
        ->assertSee('WXYZ')
        ->assertDontSee('secretsecret');

    $student = User::factory()->create();
    $student->assignRole('student');
    $this->actingAs($student)->get(route('ai-connection.edit'))->assertOk()->assertSee('Claude ulanmagan');
});

test('the ai client resolves to the users own claude when a key is connected', function () {
    $this->actingAs(claudeTeacher('sk-ant-api03-test'));
    expect(app(AiClient::class))->toBeInstanceOf(ClaudeClient::class);

    $this->actingAs(claudeTeacher());
    expect(app(AiClient::class))->toBeInstanceOf(GeminiClient::class);
});

test('ai features open with an own claude key even when the platform ai is off', function () {
    $this->actingAs(claudeTeacher())->get(route('teacher-ai.tests.create'))->assertNotFound();

    $this->actingAs(claudeTeacher('sk-ant-api03-test'))->get(route('teacher-ai.tests.create'))->assertOk();
});

test('test generation runs through the users claude and skips gemini', function () {
    Http::fake();
    fakeClaude(fn ($client) => $client->shouldReceive('generateJson')->once()->andReturn([
        'questions' => collect(range(1, 3))->map(fn ($i) => [
            'question' => "Claude savoli {$i}?",
            'options' => ['A', 'B', 'C', 'D'],
            'correct_index' => 2,
            'explanation' => 'Izoh',
        ])->all(),
    ]));

    $this->actingAs(claudeTeacher('sk-ant-api03-test'))
        ->post(route('teacher-ai.tests.generate'), [
            'subject' => 'Biologiya',
            'topic_text' => str_repeat("Fotosintez — yashil o'simliklarda organik modda hosil bo'lishi. ", 3),
            'count' => 3,
            'difficulty' => 'medium',
        ])
        ->assertSessionHas('ai_questions', fn (array $questions) => count($questions) === 3 && $questions[0]['question'] === 'Claude savoli 1?');

    Http::assertNothingSent();
});

test('users with their own claude key are not limited by the platform hourly limit', function () {
    $limiter = app(AiUsageLimiter::class);
    $ownKeyUser = claudeTeacher('sk-ant-api03-test');

    foreach (range(1, 5) as $attempt) {
        $limiter->hit('games', $ownKeyUser, 2);
    }

    $platformUser = claudeTeacher();
    $limiter->hit('games', $platformUser, 1);

    expect(fn () => $limiter->hit('games', $platformUser, 1))->toThrow(AiException::class);
});

test('gemini style schemas are adapted to claude structured outputs', function () {
    $schema = (new ClaudeClient('sk-ant-test'))->sanitizeSchema([
        'type' => 'object',
        'properties' => [
            'questions' => [
                'type' => 'array',
                'minItems' => 1,
                'items' => [
                    'type' => 'object',
                    'properties' => [
                        'question' => ['type' => 'string', 'maxLength' => 500],
                        'correct_index' => ['type' => 'integer', 'minimum' => 0],
                    ],
                ],
            ],
        ],
        'required' => ['questions'],
    ]);

    $item = $schema['properties']['questions']['items'];

    expect($schema['additionalProperties'])->toBeFalse()
        ->and($schema['properties']['questions'])->not->toHaveKey('minItems')
        ->and($item['additionalProperties'])->toBeFalse()
        ->and($item['required'])->toBe(['question', 'correct_index'])
        ->and($item['properties']['question'])->toBe(['type' => 'string'])
        ->and($item['properties']['correct_index'])->toBe(['type' => 'integer']);
});

test('when claude connect is closed the page is unreachable by link and stored keys are ignored', function () {
    config(['features.claude_connect_enabled' => false]);
    $teacher = claudeTeacher('sk-ant-api03-test');

    $this->actingAs($teacher)->get(route('ai-connection.edit'))->assertNotFound();
    $this->actingAs($teacher)->put(route('ai-connection.update'), ['claude_api_key' => 'sk-ant-api03-new'])->assertNotFound();
    $this->actingAs($teacher)->delete(route('ai-connection.destroy'))->assertNotFound();

    expect($teacher->hasOwnClaudeKey())->toBeFalse()
        ->and(app(AiClient::class))->toBeInstanceOf(GeminiClient::class);

    $this->actingAs($teacher)->get(route('teacher-ai.tests.create'))->assertNotFound();
    $this->actingAs($teacher)->get(route('tests.index'))
        ->assertOk()
        ->assertDontSee(route('ai-connection.edit'), false);
});
