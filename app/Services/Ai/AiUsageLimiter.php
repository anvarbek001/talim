<?php

namespace App\Services\Ai;

use App\Exceptions\AiException;
use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Bepul SI limitini tejash uchun har bir foydalanuvchi va funksiya (vazifa) bo'yicha
 * soatlik va kunlik cheklov. SI hozir test rejimida — har bir vazifadan kuniga
 * DAILY_LIMIT ta. Admin va o'z Claude kalitini ulagan foydalanuvchiga cheklov
 * qo'yilmaydi (ikkinchisida xarajat uning hisobidan).
 */
class AiUsageLimiter
{
    public const DAILY_LIMIT = 3;

    /**
     * @throws AiException
     */
    public function hit(string $feature, User $user, int $perHour): void
    {
        if ($this->isUnlimited($user)) {
            return;
        }

        $dailyKey = $this->dailyKey($feature, $user);

        if (RateLimiter::tooManyAttempts($dailyKey, self::DAILY_LIMIT)) {
            throw new AiException('Bugungi SI limiti tugadi: SI test rejimida ishlayotgani uchun har bir vazifadan kuniga '
                .self::DAILY_LIMIT." marta foydalanish mumkin. Ertaga qayta urinib ko'ring.");
        }

        $hourlyKey = "ai:{$feature}:{$user->id}";

        if (RateLimiter::tooManyAttempts($hourlyKey, $perHour)) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($hourlyKey) / 60));

            throw new AiException("Soatlik SI limiti tugadi. {$minutes} daqiqadan so'ng qayta urinib ko'ring.");
        }

        RateLimiter::hit($hourlyKey, 3600);
        RateLimiter::hit($dailyKey, max(60, now()->diffInSeconds(now()->endOfDay(), true)));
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

    protected function isUnlimited(User $user): bool
    {
        return $user->hasOwnClaudeKey() || $user->hasRole('admin');
    }

    protected function dailyKey(string $feature, User $user): string
    {
        return "ai-daily:{$feature}:{$user->id}:".now()->toDateString();
    }
}
