<?php

namespace App\Services\Ai;

use App\Contracts\AiClient;
use App\Exceptions\AiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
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
    public function isConfigured(): bool
    {
        return filled(config('services.gemini.api_key'));
    }

    public function generateJson(string $systemInstruction, string $prompt, array $schema): array
    {
        if (! $this->isConfigured()) {
            throw new AiException('SI sozlanmagan: .env faylida GEMINI_API_KEY qiymatini kiriting.');
        }

        foreach ($this->models() as $index => $model) {
            $response = $this->send($model, $systemInstruction, $prompt, $schema);

            // Model band (503) yoki uning limiti tugagan (429) bo'lsa — keyingi zaxira modelga o'tamiz.
            $isLastModel = $index === count($this->models()) - 1;
            if (! $isLastModel && ($response->serverError() || $response->status() === 429)) {
                Log::info('Gemini: model band, zaxira modelga o\'tilmoqda', ['model' => $model, 'status' => $response->status()]);

                continue;
            }

            break;
        }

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
     * @throws AiException
     */
    protected function send(string $model, string $systemInstruction, string $prompt, array $schema): Response
    {
        try {
            return Http::withHeaders([
                'x-goog-api-key' => config('services.gemini.api_key'),
                'Api-Revision' => config('services.gemini.api_revision'),
            ])
                ->acceptJson()
                ->timeout((int) config('services.gemini.timeout', 90))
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
        } catch (ConnectionException $e) {
            throw new AiException("SI xizmati bilan bog'lanib bo'lmadi. Internet aloqasini tekshirib, qayta urinib ko'ring.", 0, $e);
        }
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
