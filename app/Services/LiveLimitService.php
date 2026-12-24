<?php

namespace App\Services;

use App\Models\LiveSession;
use App\Models\LiveSessionParticipant;
use App\Models\LiveUsage;
use App\Models\Setting;
use App\Models\User;

/**
 * Obunasiz o'qituvchining oylik jonli dars limiti. LiveKit har bir ishtirokchining
 * xonadagi vaqtini alohida sanaydi, shuning uchun limit ham ishtirokchi-daqiqada.
 */
class LiveLimitService
{
    /** Signal shundan uzoq uzilib qolsa (brauzer yopilgan, internet yo'q), oraliq hisobga olinmaydi. */
    private const MAX_GAP_SECONDS = 120;

    /** Xona har 8 soniyada so'rov yuboradi, bazaga esa shundan tez-tez yozilmaydi. */
    private const WRITE_EVERY_SECONDS = 30;

    /** Oxirgi signaldan keyin dars shuncha daqiqa "davom etyapti" deb hisoblanadi. */
    private const RUNNING_MINUTES = 10;

    /**
     * Oylik limit, ishtirokchi-daqiqa. null — limit yo'q (obuna bor yoki sozlamada o'chirilgan).
     */
    public function monthlyLimit(User $teacher): ?int
    {
        $limit = (int) config('livekit.free_monthly_minutes');

        if (! Setting::groupLimitsEnabled() || $limit <= 0 || $teacher->hasAllAccess() || $teacher->activeGroupPlan() !== null) {
            return null;
        }

        return $limit;
    }

    /**
     * @return array{limit: int, used: int, remaining: int}|null
     */
    public function summary(User $teacher): ?array
    {
        $limit = $this->monthlyLimit($teacher);

        if ($limit === null) {
            return null;
        }

        $seconds = (int) LiveUsage::where('teacher_id', $teacher->id)->where('month', $this->month())->value('seconds');
        $used = min($limit, intdiv($seconds, 60));

        return ['limit' => $limit, 'used' => $used, 'remaining' => $limit - $used];
    }

    public function isExhausted(User $teacher): bool
    {
        $summary = $this->summary($teacher);

        return $summary !== null && $summary['remaining'] === 0;
    }

    /**
     * Dars hozir haqiqatan davom etyaptimi. Yakunlanmay ochiq qolgan eski dars
     * davom etayotgan hisoblanmaydi, aks holda u orqali limitni aylanib o'tish mumkin edi.
     */
    public function isRunning(LiveSession $session): bool
    {
        if (! $session->isLive()) {
            return false;
        }

        $since = now()->subMinutes(self::RUNNING_MINUTES);

        return $session->started_at?->greaterThanOrEqualTo($since)
            || $session->participants()->where('last_seen_at', '>=', $since)->exists();
    }

    /**
     * Ishtirokchining oxirgi signaldan beri o'tgan vaqtini o'qituvchi hisobiga yozadi.
     */
    public function touch(LiveSession $session, User $user, bool $force = false): void
    {
        $participant = $session->participants()
            ->where('user_id', $user->id)
            ->whereNull('left_at')
            ->latest('id')
            ->first();

        if (! $participant) {
            return;
        }

        $previous = $participant->last_seen_at;
        $elapsed = $previous ? (int) $previous->diffInSeconds(now()) : 0;

        if ($previous && ! $force && $elapsed < self::WRITE_EVERY_SECONDS) {
            return;
        }

        // Bir vaqtda kelgan ikki so'rovdan faqat bittasi hisobga yozadi.
        $claimed = LiveSessionParticipant::whereKey($participant->id)
            ->where('last_seen_at', $previous)
            ->update(['last_seen_at' => now()]);

        if ($claimed && $elapsed > 0 && $elapsed <= self::MAX_GAP_SECONDS && $this->monthlyLimit($session->teacher) !== null) {
            $this->add($session->teacher, $elapsed);
        }
    }

    private function add(User $teacher, int $seconds): void
    {
        $key = ['teacher_id' => $teacher->id, 'month' => $this->month()];

        LiveUsage::firstOrCreate($key);
        LiveUsage::where($key)->increment('seconds', $seconds);
    }

    private function month(): string
    {
        return now()->format('Y-m');
    }
}
