<?php

use App\Exceptions\AiException;
use App\Services\Ai\GeminiClient;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config([
        'services.gemini.api_key' => 'kalit',
        'services.gemini.extra_api_keys' => ['kalit-2'],
        'services.gemini.model' => 'sekin-model',
        'services.gemini.fallback_models' => ['tez-model', 'uchinchi-model'],
    ]);
});

test('a model that does not answer in time is replaced by the next one and rested', function () {
    $models = [];
    Http::fake(function (Request $request) use (&$models) {
        $models[] = $request['model'];

        if ($request['model'] === 'sekin-model') {
            throw new ConnectionException('cURL error 28: Operation timed out after 50000 milliseconds');
        }

        return Http::response(['output_text' => '{"ok":true}']);
    });

    $client = app(GeminiClient::class);

    expect($client->generateJson('tizim', 'savol', []))->toBe(['ok' => true])
        ->and($client->generateJson('tizim', 'savol', []))->toBe(['ok' => true])
        ->and($models)->toBe(['sekin-model', 'tez-model', 'tez-model']);
});

test('the message tells a slow service apart from a missing connection', function (string $error, string $message) {
    $attempts = 0;
    Http::fake(function () use (&$attempts, $error) {
        $attempts++;

        throw new ConnectionException($error);
    });

    expect(fn () => app(GeminiClient::class)->generateJson('tizim', 'savol', []))->toThrow(AiException::class, $message)
        ->and($attempts)->toBe(3);
})->with([
    'timeout' => ['cURL error 28: Operation timed out', 'SI vaqtida javob bermadi'],
    'no internet' => ['cURL error 6: Could not resolve host', 'Internet aloqasini tekshirib'],
]);
