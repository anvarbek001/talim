<?php

namespace App\Console\Commands;

use App\Services\TelegramBotService;
use Illuminate\Console\Command;

/**
 * Serverga deploy qilingandan keyin bir marta ishga tushiriladi — Telegram
 * update'larni /api/telegram/webhook manziliga yubora boshlaydi.
 */
class TelegramSetWebhook extends Command
{
    protected $signature = 'telegram:set-webhook {url? : Webhook manzili (standart: APP_URL/api/telegram/webhook)}';

    protected $description = 'Telegram admin boti uchun webhook o\'rnatadi';

    public function handle(TelegramBotService $bot): int
    {
        if (! $bot->isConfigured()) {
            $this->error('TELEGRAM_BOT_TOKEN .env faylida sozlanmagan.');

            return self::FAILURE;
        }

        $url = $this->argument('url') ?: route('telegram.webhook');

        if (! str_starts_with($url, 'https://')) {
            $this->error("Telegram faqat HTTPS manzilni qabul qiladi: {$url}. Lokal uchun `php artisan telegram:poll` ishlating.");

            return self::FAILURE;
        }

        $response = $bot->setWebhook($url, config('services.telegram.webhook_secret'));

        if (! $response?->json('ok')) {
            $this->error('Webhook o\'rnatilmadi: '.($response?->json('description') ?? 'ulanish xatosi'));

            return self::FAILURE;
        }

        $this->info("Webhook o'rnatildi: {$url}");

        return self::SUCCESS;
    }
}
