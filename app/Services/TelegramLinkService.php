<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Foydalanuvchi hisobini Telegram botga ulash: saytda bir martalik havola
 * (t.me/<bot>?start=link_<token>) beriladi, bot /start bilan tokenni qaytaradi.
 */
class TelegramLinkService
{
    public const TOKEN_TTL_MINUTES = 30;

    public const START_PREFIX = 'link_';

    public function isAvailable(): bool
    {
        return filled(config('services.telegram.bot_token')) && filled($this->botUsername());
    }

    public function linkUrl(User $user): string
    {
        $token = Str::random(32);
        Cache::put($this->cacheKey($token), $user->id, now()->addMinutes(self::TOKEN_TTL_MINUTES));

        return 'https://t.me/'.$this->botUsername().'?start='.self::START_PREFIX.$token;
    }

    /**
     * Tokenni chat bilan bog'laydi. Bir chat faqat bitta hisobga ulanadi.
     */
    public function complete(string $token, int $chatId): ?User
    {
        $userId = Cache::pull($this->cacheKey($token));
        $user = $userId ? User::find($userId) : null;

        if (! $user) {
            return null;
        }

        DB::transaction(function () use ($user, $chatId) {
            User::where('telegram_chat_id', $chatId)->whereKeyNot($user->id)->update(['telegram_chat_id' => null]);
            $user->forceFill(['telegram_chat_id' => $chatId])->save();
        });

        return $user;
    }

    public function unlinkChat(int $chatId): bool
    {
        return User::where('telegram_chat_id', $chatId)->update(['telegram_chat_id' => null]) > 0;
    }

    public function unlink(User $user): void
    {
        $user->forceFill(['telegram_chat_id' => null])->save();
    }

    public function userForChat(int $chatId): ?User
    {
        return User::where('telegram_chat_id', $chatId)->first();
    }

    protected function botUsername(): ?string
    {
        $username = ltrim((string) config('services.telegram.bot_username'), '@');

        return $username !== '' ? $username : null;
    }

    protected function cacheKey(string $token): string
    {
        return 'telegram-link:'.$token;
    }
}
