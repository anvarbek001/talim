<?php

namespace App\Services\Ai;

use App\Exceptions\AiException;
use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Bepul SI limitini tejash uchun har bir foydalanuvchi va funksiya (vazifa) bo'yicha
 * soatlik va kunlik cheklov. SI hozir test rejimida — obunachi har bir vazifadan
 * kuniga DAILY_LIMIT ta foydalanadi. Obunasiz foydalanuvchi SI'ni faqat bir marta
 * bepul sinab ko'radi (users.ai_trial_used_at). Admin va o'z Claude kalitini ulagan
 * foydalanuvchiga cheklov qo'yilmaydi (ikkinchisida xarajat uning hisobidan).
 */
class AiUsageLimiter
{
    public const DAILY_LIMIT = 3;

    /**
     * Limitni tekshiradi, SI chaqiruvini bajaradi va natijani qaytaradi. Bepul sinov
     * chaqiruv boshida band qilinadi; SI xato bersa sinov foydalanuvchiga qaytariladi.
     *
     * @template TResult
     *
     * @param  callable(): TResult  $callback
     * @return TResult
     *
     * @throws AiException
     */
    public function run(string $feature, User $user, int $perHour, callable $callback): mixed
    {
        $usedTrial = $this->hit($feature, $user, $perHour);

        try {
            return $callback();
        } catch (AiException $exception) {
            if ($usedTrial) {
                $this->refundTrial($user);
            }

            throw $exception;
        }
    }

    /**
     * Limitni hisobga oladi. Bepul sinov band qilingan bo'lsa true qaytaradi.
     *
     * @throws AiException
     */
    public function hit(string $feature, User $user, int $perHour): bool
    {
        if ($this->isUnlimited($user)) {
            return false;
        }

        if (! $user->hasSubscriberAiAccess()) {
            $this->claimTrial($user);

            return true;
        }

        $dailyKey = $this->dailyKey($feature, $user);

        if (RateLimiter::tooManyAttempts($dailyKey, self::DAILY_LIMIT)) {
            throw new AiException(trans_choice("Bugungi SI limiti tugadi: SI test rejimida ishlayotgani uchun har bir vazifadan kuniga :limit marta foydalanish mumkin. Ertaga qayta urinib ko'ring.", self::DAILY_LIMIT, ['limit' => self::DAILY_LIMIT]));
        }

        $hourlyKey = "ai:{$feature}:{$user->id}";

        if (RateLimiter::tooManyAttempts($hourlyKey, $perHour)) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($hourlyKey) / 60));

            throw new AiException(__("Soatlik SI limiti tugadi. :minutes daqiqadan so'ng qayta urinib ko'ring.", ['minutes' => $minutes]));
        }

        RateLimiter::hit($hourlyKey, 3600);
        RateLimiter::hit($dailyKey, max(60, now()->diffInSeconds(now()->endOfDay(), true)));

        return false;
    }

    /**
     * Bugun shu vazifadan yana necha marta foydalanish mumkin (cheklovsizlarda null).
     */
    public function remainingToday(string $feature, User $user): ?int
    {
        if ($this->isUnlimited($user)) {
            return null;
        }

        return RateLimiter::remaining($this->dailyKey($feature, $user), self::DAILY_LIMIT);
    }

    /**
     * Bepul sinovni atomar band qiladi: bir vaqtda yuborilgan ikki so'rovdan faqat bittasi o'tadi.
     *
     * @throws AiException
     */
    protected function claimTrial(User $user): void
    {
        $claimed = User::whereKey($user->id)->whereNull('ai_trial_used_at')->update(['ai_trial_used_at' => now()]);

        if ($claimed === 0) {
            throw new AiException($this->trialUsedMessage($user));
        }

        $user->ai_trial_used_at = now();
    }

    protected function refundTrial(User $user): void
    {
        User::whereKey($user->id)->update(['ai_trial_used_at' => null]);
        $user->ai_trial_used_at = null;
    }

    protected function trialUsedMessage(User $user): string
    {
        return $user->hasRole('teacher')
            ? __("Bepul SI sinovidan foydalandingiz. SI'dan doimiy foydalanish uchun Premium paketni faollashtiring.")
            : __("Bepul SI sinovidan foydalandingiz. SI'dan doimiy foydalanish uchun biror o'qituvchiga obuna bo'ling.");
    }

    protected function isUnlimited(User $user): bool
    {
        return $user->hasOwnClaudeKey() || $user->hasRole('admin');
    }

    protected function dailyKey(string $feature, User $user): string
    {
        return "ai-daily:{$feature}:{$user->id}:".now()->toDateString();
    }
}
