<?php

namespace App\Console\Commands;

use App\Services\TelegramBotService;
use App\Services\TelegramUpdateHandler;
use Illuminate\Console\Command;
use Throwable;

/**
 * Webhook'siz (long polling) rejimda botni ishga tushiradi — lokal
 * kompyuterda (localhost, HTTPS yo'q) bot bilan ishlash uchun.
 * Serverda webhook ishlatiladi: telegram:set-webhook.
 */
class TelegramPoll extends Command
{
    protected $signature = 'telegram:poll {--once : Faqat bitta so\'rov qilib to\'xtash}';

    protected $description = 'Telegram admin botini long polling rejimida ishga tushiradi (lokal ishlab chiqish uchun)';

    public function handle(TelegramBotService $bot, TelegramUpdateHandler $handler): int
    {
        if (! $bot->isConfigured()) {
            $this->error('TELEGRAM_BOT_TOKEN .env faylida sozlanmagan.');

            return self::FAILURE;
        }

        // getUpdates webhook o'rnatilgan bo'lsa ishlamaydi.
        $bot->deleteWebhook();
        $this->info('Bot ishga tushdi. To\'xtatish: Ctrl+C');

        $offset = 0;

        do {
            foreach ($bot->getUpdates($offset, $this->option('once') ? 0 : 25) as $update) {
                $offset = (int) $update['update_id'] + 1;

                try {
                    $handler->handle($update);
                } catch (Throwable $e) {
                    report($e);
                    $this->error($e->getMessage());
                }
            }
        } while (! $this->option('once'));

        return self::SUCCESS;
    }
}
