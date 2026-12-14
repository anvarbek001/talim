<?php

namespace App\Services\Ai;

use Anthropic\Client;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Exceptions\APIStatusException;
use Anthropic\Core\Exceptions\AuthenticationException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Exceptions\NotFoundException;
use Anthropic\Core\Exceptions\OverloadedException;
use Anthropic\Core\Exceptions\PermissionDeniedException;
use Anthropic\Core\Exceptions\RateLimitException;
use App\Contracts\AiClient;
use App\Exceptions\AiException;
use GuzzleHttp\Client as GuzzleClient;
use Illuminate\Support\Facades\Log;

/**
 * Foydalanuvchining o'z Claude API kaliti orqali ishlaydigan SI provayderi.
 * Kalit foydalanuvchi profilida shifrlangan holda saqlanadi; xarajat uning hisobidan.
 */
class ClaudeClient implements AiClient
{
    /** JSON Schema'ning Claude structured outputs qo'llamaydigan cheklovlari. */
    protected const UNSUPPORTED_SCHEMA_KEYS = [
        'minimum', 'maximum', 'exclusiveMinimum', 'exclusiveMaximum', 'multipleOf',
        'minLength', 'maxLength', 'pattern', 'minItems', 'maxItems', 'uniqueItems',
    ];

    protected ?Client $sdk = null;

    public function __construct(#[\SensitiveParameter] protected string $apiKey) {}

    public function isConfigured(): bool
    {
        return filled($this->apiKey);
    }

    public function generateJson(string $systemInstruction, string $prompt, array $schema): array
    {
        try {
            $message = $this->sdk()->beta->messages->create(
                maxTokens: 16000,
                messages: [['role' => 'user', 'content' => $prompt]],
                model: $this->model(),
                system: $systemInstruction,
                outputConfig: ['format' => ['type' => 'json_schema', 'schema' => $this->sanitizeSchema($schema)]],
                // Model so'rovni rad etsa, Anthropic o'zi mos zaxira modelda qayta ishlaydi.
                fallbacks: 'default',
                betas: ['server-side-fallback-2026-07-01'],
            );
        } catch (APIConnectionException|APIStatusException $exception) {
            throw new AiException($this->errorMessage($exception), previous: $exception);
        }

        if ($message->stopReason === 'refusal') {
            throw new AiException("Claude bu so'rovni bajarmadi. Mavzu yoki matnni boshqacha yozib ko'ring.");
        }

        if ($message->stopReason === 'max_tokens') {
            throw new AiException("Javob juda uzun bo'lib ketdi. Savollar sonini kamaytirib qayta urinib ko'ring.");
        }

        foreach ($message->content as $block) {
            if ($block->type === 'text') {
                $decoded = json_decode($block->text, true);

                if (is_array($decoded)) {
                    return $decoded;
                }

                Log::warning('Claude: javob JSON emas', ['text' => mb_substr($block->text, 0, 2000)]);

                break;
            }
        }

        throw new AiException("Claude javobini o'qib bo'lmadi. Qayta urinib ko'ring.");
    }

    /**
     * Kalit ishlashini tekshiradi (bepul so'rov — model ma'lumotini olish).
     *
     * @throws AiException
     */
    public function verify(): void
    {
        try {
            $this->sdk()->models->retrieve($this->model());
        } catch (APIConnectionException|APIStatusException $exception) {
            throw new AiException($this->errorMessage($exception), previous: $exception);
        }
    }

    public function model(): string
    {
        return (string) config('services.anthropic.model', 'claude-opus-5-5');
    }

    /**
     * Gemini uchun yozilgan sxemalarni Claude structured outputs talablariga moslaydi:
     * har bir obyektga additionalProperties=false, qo'llanmaydigan cheklovlar olib tashlanadi
     * (natijalar baribir servislarda alohida tekshiriladi).
     *
     * @param  array<string, mixed>  $schema
     * @return array<string, mixed>
     */
    public function sanitizeSchema(array $schema): array
    {
        $schema = array_diff_key($schema, array_flip(self::UNSUPPORTED_SCHEMA_KEYS));

        if (($schema['type'] ?? null) === 'object') {
            $schema['additionalProperties'] = false;
            $schema['properties'] = array_map(fn ($property) => is_array($property) ? $this->sanitizeSchema($property) : $property, (array) ($schema['properties'] ?? []));
            $schema['required'] ??= array_keys($schema['properties']);
        }

        if (isset($schema['items']) && is_array($schema['items'])) {
            $schema['items'] = $this->sanitizeSchema($schema['items']);
        }

        foreach (['anyOf', 'allOf'] as $combinator) {
            if (isset($schema[$combinator]) && is_array($schema[$combinator])) {
                $schema[$combinator] = array_map(fn ($part) => $this->sanitizeSchema((array) $part), $schema[$combinator]);
            }
        }

        return $schema;
    }

    protected function sdk(): Client
    {
        return $this->sdk ??= new Client(
            apiKey: $this->apiKey,
            requestOptions: [
                'transporter' => new GuzzleClient(['timeout' => (float) config('services.anthropic.timeout', 120)]),
                'maxRetries' => 2,
            ],
        );
    }

    protected function errorMessage(APIConnectionException|APIStatusException $exception): string
    {
        $message = match (true) {
            $exception instanceof AuthenticationException => "Claude API kaliti noto'g'ri yoki o'chirilgan. Kalitni tekshirib qayta ulang.",
            $exception instanceof PermissionDeniedException => "Bu Claude kalitida ruxsat yo'q. Claude Console'da kalit huquqlarini tekshiring.",
            $exception instanceof NotFoundException => 'Tanlangan Claude modeli bu kalit uchun mavjud emas.',
            $exception instanceof RateLimitException => "Claude hisobingiz limiti tugadi. Biroz kutib qayta urinib ko'ring.",
            $exception instanceof OverloadedException => "Claude hozir juda band. Bir necha daqiqadan so'ng qayta urinib ko'ring.",
            $exception instanceof BadRequestException && str_contains(mb_strtolower($exception->getMessage()), 'credit') => "Claude hisobingizda mablag' tugagan. Claude Console'da balansni to'ldiring.",
            $exception instanceof APIConnectionException => "Claude bilan bog'lanib bo'lmadi. Internetni tekshirib qayta urinib ko'ring.",
            default => "Claude xizmatida nosozlik. Qayta urinib ko'ring.",
        };

        Log::warning('Claude API xatosi', ['type' => $exception::class, 'message' => mb_substr($exception->getMessage(), 0, 500)]);

        return $message;
    }
}
