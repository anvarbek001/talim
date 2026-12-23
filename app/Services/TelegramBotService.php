<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Telegram Bot API ustidan yupqa qatlam. Token sozlanmagan bo'lsa barcha
 * so'rovlar jim o'tkazib yuboriladi — lokal/test muhitda bot ishlamasa
 * ham sayt ishlayveradi.
 */
class TelegramBotService
{
    public function isConfigured(): bool
    {
        return filled(config('services.telegram.bot_token'));
    }

    /**
     * @param  array<string, mixed>|null  $replyMarkup
     */
    /**
     * HTML parse_mode uchun matnni xavfsiz qiladi (qo'shtirnoq va apostrof o'zgarmaydi).
     */
    public static function escape(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_NOQUOTES, 'UTF-8');
    }

    public function sendMessage(int $chatId, string $text, ?array $replyMarkup = null): bool
    {
        $payload = [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
            'disable_web_page_preview' => true,
        ];

        if ($replyMarkup !== null) {
            $payload['reply_markup'] = $replyMarkup;
        }

        return (bool) $this->call('sendMessage', $payload)?->successful();
    }

    public function deleteMessage(int $chatId, int $messageId): void
    {
        $this->call('deleteMessage', ['chat_id' => $chatId, 'message_id' => $messageId]);
    }

    public function setWebhook(string $url, ?string $secret = null): ?Response
    {
        return $this->call('setWebhook', array_filter([
            'url' => $url,
            'secret_token' => $secret,
            'allowed_updates' => ['message'],
        ]));
    }

    public function deleteWebhook(): ?Response
    {
        return $this->call('deleteWebhook');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getUpdates(int $offset, int $timeout = 25): array
    {
        $response = $this->call('getUpdates', [
            'offset' => $offset,
            'timeout' => $timeout,
            'allowed_updates' => ['message'],
        ], $timeout + 5);

        return $response?->successful() ? $response->json('result', []) : [];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    protected function call(string $method, array $payload = [], int $timeout = 10): ?Response
    {
        if (! $this->isConfigured()) {
            return null;
        }

        try {
            $response = Http::timeout($timeout)
                ->asJson()
                ->post('https://api.telegram.org/bot'.config('services.telegram.bot_token').'/'.$method, $payload);
        } catch (ConnectionException $e) {
            Log::warning("Telegram {$method} ulanib bo'lmadi: ".$e->getMessage());

            return null;
        }

        if ($response->failed()) {
            Log::warning("Telegram {$method} xatosi", ['status' => $response->status(), 'body' => $response->json('description')]);
        }

        return $response;
    }
}
