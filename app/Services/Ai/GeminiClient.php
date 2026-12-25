<?php

namespace App\Services\Ai;

use App\Contracts\AiClient;
use App\Exceptions\AiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Google Gemini — Interactions API (POST /v1beta/interactions).
 *
 * Javobdagi matn turli shakllarda kelishi mumkin (output_text, steps[].content[],
 * eski generateContent'ning candidates[] formati) — extractText() barchasini o'qiydi.
 */
class GeminiClient implements AiClient
{
    /** Ketma-ket shuncha urinishda aloqa bo'lmasa, qolgan kalit/modellar sinalmaydi. */
    private const MAX_CONNECTION_FAILURES = 3;

    /** Qolgan vaqt shundan kam bo'lsa, yangi urinish boshlanmaydi. */
    private const MIN_ATTEMPT_SECONDS = 5;

    public function isConfigured(): bool
    {
        return $this->apiKeys() !== [];
    }

    public function generateJson(string $systemInstruction, string $prompt, array $schema): array
    {
        if (! $this->isConfigured()) {
            throw new AiException('SI sozlanmagan: .env faylida GEMINI_API_KEY qiymatini kiriting.');
        }

        $response = $this->sendWithRotation($systemInstruction, $prompt, $schema);

        if ($response->failed()) {
            throw new AiException($this->errorMessage($response));
        }

        $text = $this->extractText((array) $response->json());

        if ($text === null) {
            Log::warning('Gemini: javobda matn topilmadi', ['body' => mb_substr($response->body(), 0, 2000)]);

            throw new AiException("SI javobini o'qib bo'lmadi. Qayta urinib ko'ring.");
        }

        $decoded = json_decode($this->stripCodeFence($text), true);

        if (! is_array($decoded)) {
            Log::warning('Gemini: javob JSON emas', ['text' => mb_substr($text, 0, 2000)]);

            throw new AiException("SI noto'g'ri formatda javob qaytardi. Qayta urinib ko'ring.");
        }

        return $decoded;
    }

    /**
     * Har bir kalit uchun avval asosiy, keyin zaxira modellar sinab ko'riladi. Limiti
     * tugagan (429) yoki ishlamaydigan (401/403) kalit-model juftligi bir muddat
     * "dam oladi" va keyingi so'rovlarda chetlab o'tiladi — keyingi kalitga o'tiladi.
     * Hammasi dam olayotgan bo'lsa ham, baribir hammasi sinab ko'riladi. Vaqtida javob
     * bermagan model ham shunday chetlab o'tiladi; umumiy vaqt total_timeout'dan oshmaydi.
     *
     * @param  array<string, mixed>  $schema
     *
     * @throws AiException
     */
    protected function sendWithRotation(string $systemInstruction, string $prompt, array $schema): Response
    {
        $attempts = [];
        foreach ($this->apiKeys() as $keyIndex => $apiKey) {
            foreach ($this->models() as $model) {
                $attempts[] = [$keyIndex, $apiKey, $model];
            }
        }

        $resting = fn (array $attempt): bool => Cache::has($this->cooldownKey($attempt[1], $attempt[2]));
        $ordered = [
            ...array_values(array_filter($attempts, fn (array $attempt): bool => ! $resting($attempt))),
            ...array_values(array_filter($attempts, $resting)),
        ];

        $deadline = microtime(true) + (int) config('services.gemini.total_timeout', 100);
        $response = null;
        $connectionError = null;
        $connectionFailures = 0;

        foreach ($ordered as $position => [$keyIndex, $apiKey, $model]) {
            $secondsLeft = (int) floor($deadline - microtime(true));
            if ($position > 0 && $secondsLeft < self::MIN_ATTEMPT_SECONDS) {
                break;
            }

            try {
                $response = $this->send($apiKey, $model, $systemInstruction, $prompt, $schema, max(self::MIN_ATTEMPT_SECONDS, $secondsLeft));
            } catch (ConnectionException $e) {
                $connectionError = $e;
                Log::warning("Gemini: javob kelmadi yoki ulanib bo'lmadi", ['key' => $keyIndex + 1, 'model' => $model, 'error' => $e->getMessage()]);
                $this->rest($apiKey, $model);

                if (++$connectionFailures >= self::MAX_CONNECTION_FAILURES) {
                    break;
                }

                continue;
            }

            $keyUnusable = in_array($response->status(), [401, 403, 429], true);
            if ($keyUnusable) {
                $this->rest($apiKey, $model);
            }

            $isLast = $position === count($ordered) - 1;
            if (! $isLast && ($keyUnusable || $response->serverError())) {
                Log::info('Gemini: keyingi kalit/modelga o\'tilmoqda', ['key' => $keyIndex + 1, 'model' => $model, 'status' => $response->status()]);

                continue;
            }

            return $response;
        }

        if ($response !== null) {
            return $response;
        }

        $timedOut = str_contains((string) $connectionError?->getMessage(), 'cURL error 28');

        throw new AiException($timedOut
            ? "SI vaqtida javob bermadi (Google serverlari band bo'lishi mumkin). Bir-ikki daqiqadan so'ng qayta urinib ko'ring."
            : "SI xizmati bilan bog'lanib bo'lmadi. Internet aloqasini tekshirib, qayta urinib ko'ring.", 0, $connectionError);
    }

    /**
     * Kalit-model juftligini bir muddat navbat oxiriga o'tkazadi.
     */
    protected function rest(string $apiKey, string $model): void
    {
        Cache::put($this->cooldownKey($apiKey, $model), true, now()->addMinutes(max(1, (int) config('services.gemini.key_cooldown_minutes', 10))));
    }

    /**
     * Asosiy kalit va qo'shimcha kalitlar (takrorlanmasdan).
     *
     * @return list<string>
     */
    protected function apiKeys(): array
    {
        return array_values(array_unique(array_filter(array_map('trim', [
            (string) config('services.gemini.api_key'),
            ...(array) config('services.gemini.extra_api_keys', []),
        ]))));
    }

    /**
     * Kalitning o'zi keshga yozilmaydi — faqat uning xeshi.
     */
    protected function cooldownKey(string $apiKey, string $model): string
    {
        return 'gemini:cooldown:'.substr(hash('sha256', $apiKey), 0, 16).':'.$model;
    }

    /**
     * Asosiy model va undan keyin zaxira modellar (takrorlanmasdan).
     *
     * @return list<string>
     */
    protected function models(): array
    {
        return array_values(array_unique(array_filter(array_map('trim', [
            (string) config('services.gemini.model'),
            ...(array) config('services.gemini.fallback_models', []),
        ]))));
    }

    /**
     * @param  array<string, mixed>  $schema
     *
     * @throws ConnectionException
     */
    protected function send(string $apiKey, string $model, string $systemInstruction, string $prompt, array $schema, int $secondsLeft): Response
    {
        return Http::withHeaders([
            'x-goog-api-key' => $apiKey,
            'Api-Revision' => config('services.gemini.api_revision'),
        ])
            ->acceptJson()
            ->connectTimeout(10)
            ->timeout(min($secondsLeft, (int) config('services.gemini.timeout', 50)))
            ->post(rtrim((string) config('services.gemini.base_url'), '/').'/interactions', [
                'model' => $model,
                'system_instruction' => $systemInstruction,
                'input' => $prompt,
                'response_format' => [
                    'type' => 'text',
                    'mime_type' => 'application/json',
                    'schema' => $schema,
                ],
            ]);
    }

    /**
     * @param  array<string, mixed>  $body
     */
    public function extractText(array $body): ?string
    {
        if (is_string($body['output_text'] ?? null) && $body['output_text'] !== '') {
            return $body['output_text'];
        }

        // Interactions API: steps[] → model_output → content[] (type: text).
        $parts = [];
        foreach ((array) ($body['steps'] ?? $body['outputs'] ?? []) as $step) {
            if (! is_array($step)) {
                continue;
            }
            if (isset($step['type']) && ! in_array($step['type'], ['model_output', 'text'], true)) {
                continue;
            }
            if (($step['type'] ?? null) === 'text' && is_string($step['text'] ?? null)) {
                $parts[] = $step['text'];

                continue;
            }
            foreach ((array) ($step['content'] ?? []) as $block) {
                if (is_array($block) && ($block['type'] ?? 'text') === 'text' && is_string($block['text'] ?? null)) {
                    $parts[] = $block['text'];
                }
            }
        }

        // Eski generateContent formati: candidates[0].content.parts[].text.
        if ($parts === []) {
            foreach ((array) data_get($body, 'candidates.0.content.parts', []) as $part) {
                if (is_array($part) && is_string($part['text'] ?? null) && ! ($part['thought'] ?? false)) {
                    $parts[] = $part['text'];
                }
            }
        }

        $text = trim(implode('', $parts));

        return $text === '' ? null : $text;
    }

    protected function stripCodeFence(string $text): string
    {
        $text = trim($text);

        if (preg_match('/^```(?:json)?\s*(.*?)\s*```$/s', $text, $matches)) {
            return $matches[1];
        }

        return $text;
    }

    protected function errorMessage(Response $response): string
    {
        $code = (string) data_get($response->json(), 'error.code', data_get($response->json(), 'error.status', ''));

        Log::warning('Gemini xatosi', ['status' => $response->status(), 'code' => $code, 'body' => mb_substr($response->body(), 0, 2000)]);

        return match (true) {
            $response->status() === 401, $code === 'authentication' => "GEMINI_API_KEY noto'g'ri yoki muddati o'tgan.",
            $response->status() === 403 => "Bu kalit bilan Gemini'dan foydalanishga ruxsat yo'q.",
            $response->status() === 404 => 'Model topilmadi: '.config('services.gemini.model').'. .env dagi GEMINI_MODEL ni tekshiring.',
            $response->status() === 429 => "Bepul limit vaqtincha tugadi. Bir daqiqadan so'ng (kunlik limit bo'lsa — ertaga) qayta urinib ko'ring.",
            $response->status() >= 500 => "SI hozir juda band (Google serverlari yuklangan). Bir-ikki daqiqadan so'ng qayta urinib ko'ring.",
            default => "SI so'rovi bajarilmadi (xato {$response->status()}).",
        };
    }
}
