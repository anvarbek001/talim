<?php

namespace App\Services\Ai;

use App\Exceptions\AiException;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Bepul SI limitini tejash uchun har bir foydalanuvchi va funksiya bo'yicha soatlik cheklov.
 */
class AiUsageLimiter
{
    /**
     * @throws AiException
     */
    public function hit(string $feature, int $userId, int $perHour): void
    {
        $key = "ai:{$feature}:{$userId}";

        if (RateLimiter::tooManyAttempts($key, $perHour)) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($key) / 60));

            throw new AiException("Soatlik SI limiti tugadi. {$minutes} daqiqadan so'ng qayta urinib ko'ring.");
        }

        RateLimiter::hit($key, 3600);
    }
}
