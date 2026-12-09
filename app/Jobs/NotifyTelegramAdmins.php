<?php

namespace App\Jobs;

use App\Models\ClickTransaction;
use App\Models\Suggestion;
use App\Models\TelegramAdminChat;
use App\Models\User;
use App\Services\TelegramBotService;
use App\Services\TelegramReportService;
use Illuminate\Foundation\Bus\Dispatchable;

/**
 * Botga kirgan barcha adminlarga yangi ro'yxatdan o'tish yoki to'lov haqida
 * (yoki foydalanuvchi panelidan kelgan taklif/kamchilik) haqida xabar yuboradi. HTTP javobidan keyin (dispatchAfterResponse) ishlatiladi —
 * shunda foydalanuvchi Telegram'ni kutmaydi va ro'yxatdan o'tishda rol
 * allaqachon biriktirilgan bo'ladi.
 */
class NotifyTelegramAdmins
{
    use Dispatchable;

    public const NEW_USER = 'new_user';

    public const NEW_PAYMENT = 'new_payment';

    public const NEW_SUGGESTION = 'new_suggestion';

    public function __construct(public string $kind, public int $subjectId) {}

    public function handle(TelegramBotService $bot, TelegramReportService $reports): void
    {
        if (! $bot->isConfigured()) {
            return;
        }

        $text = match ($this->kind) {
            self::NEW_USER => ($user = User::with('roles')->find($this->subjectId)) ? $reports->newUserNotice($user) : null,
            self::NEW_PAYMENT => ($transaction = ClickTransaction::find($this->subjectId)) ? $reports->newPaymentNotice($transaction) : null,
            self::NEW_SUGGESTION => ($suggestion = Suggestion::with('user.roles')->find($this->subjectId)) ? $reports->newSuggestionNotice($suggestion) : null,
            default => null,
        };

        if ($text === null) {
            return;
        }

        TelegramAdminChat::with('user')
            ->where('notifications_enabled', true)
            ->get()
            ->filter(fn (TelegramAdminChat $chat) => $chat->user?->hasRole('admin'))
            ->each(fn (TelegramAdminChat $chat) => $bot->sendMessage($chat->chat_id, $text));
    }
}
