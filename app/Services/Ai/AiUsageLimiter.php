<?php

namespace App\Services\Ai;

use App\Exceptions\AiException;
use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Bepul SI limitini tejash uchun har bir foydalanuvchi va funksiya bo'yicha soatlik cheklov.
 * O'z Claude kalitini ulagan foydalanuvchiga cheklov qo'yilmaydi — xarajat uning hisobidan.
 */
class AiUsageLimiter
{
    /**
     * @throws AiException
     */
    public function hit(string $feature, User $user, int $perHour): void
    {
        if ($user->hasOwnClaudeKey()) {
            return;
        }

        $key = "ai:{$feature}:{$user->id}";

        if (RateLimiter::tooManyAttempts($key, $perHour)) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($key) / 60));

            throw new AiException("Soatlik SI limiti tugadi. {$minutes} daqiqadan so'ng qayta urinib ko'ring.");
        }

        RateLimiter::hit($key, 3600);
    }
}
