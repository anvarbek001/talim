<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\TelegramBotService;
use Illuminate\Foundation\Bus\Dispatchable;

/**
 * Telegram'ni ulagan foydalanuvchiga (o'quvchiga) bitta xabar yuboradi.
 * Saytda — javobdan keyin (afterResponse), cron buyruqlarida — darhol.
 */
class SendStudentTelegramMessage
{
    use Dispatchable;

    public function __construct(public int $userId, public string $text) {}

    public function handle(TelegramBotService $bot): void
    {
        if (! $bot->isConfigured()) {
            return;
        }

        $chatId = User::whereKey($this->userId)->value('telegram_chat_id');

        if ($chatId) {
            $bot->sendMessage((int) $chatId, $this->text);
        }
    }
}
