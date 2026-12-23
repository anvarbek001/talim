<?php

namespace App\Services;

use App\Models\DailyActivity;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Kunlik maqsad ("bugun 10 ta savol") va ketma-ket kunlar (streak).
 * Test yechish va "Xatolar ustida ishlash"dagi har bir javob shu yerga yoziladi.
 */
class LearningActivityService
{
    public const DAILY_GOAL = 10;

    public function record(int $userId, int $questions): void
    {
        if ($questions <= 0) {
            return;
        }

        $today = today()->toDateString();

        DB::transaction(function () use ($userId, $questions, $today) {
            $activity = DailyActivity::where('user_id', $userId)
                ->whereDate('activity_date', $today)
                ->lockForUpdate()
                ->first();

            if ($activity) {
                $activity->increment('questions_count', $questions);

                return;
            }

            DailyActivity::create(['user_id' => $userId, 'activity_date' => $today, 'questions_count' => $questions]);
        });
    }

    /**
     * @return array{today: int, goal: int, percent: int, goalReached: bool, streak: int, bestStreak: int, week: list<array{date: Carbon, count: int, reached: bool}>}
     */
    public function summary(int $userId): array
    {
        $counts = DailyActivity::where('user_id', $userId)
            ->whereDate('activity_date', '>=', today()->subDays(365)->toDateString())
            ->get(['activity_date', 'questions_count'])
            ->mapWithKeys(fn (DailyActivity $activity) => [$activity->activity_date->toDateString() => $activity->questions_count]);

        $today = (int) ($counts[today()->toDateString()] ?? 0);

        return [
            'today' => $today,
            'goal' => self::DAILY_GOAL,
            'percent' => min(100, (int) round($today / self::DAILY_GOAL * 100)),
            'goalReached' => $today >= self::DAILY_GOAL,
            'streak' => $this->currentStreak($counts->all()),
            'bestStreak' => $this->bestStreak($counts->all()),
            'week' => collect(range(6, 0))->map(function (int $daysAgo) use ($counts) {
                $date = today()->subDays($daysAgo);
                $count = (int) ($counts[$date->toDateString()] ?? 0);

                return ['date' => $date, 'count' => $count, 'reached' => $count >= self::DAILY_GOAL];
            })->all(),
        ];
    }

    /**
     * Bugun maqsad hali bajarilmagan bo'lsa ham, kechagacha davom etgan streak
     * saqlanadi — u faqat bugun tugaguncha maqsad bajarilmasa uziladi.
     *
     * @param  array<string, int>  $counts
     */
    public function currentStreak(array $counts): int
    {
        $day = today();

        if (($counts[$day->toDateString()] ?? 0) < self::DAILY_GOAL) {
            $day = $day->subDay();
        }

        $streak = 0;
        while (($counts[$day->toDateString()] ?? 0) >= self::DAILY_GOAL) {
            $streak++;
            $day = $day->subDay();
        }

        return $streak;
    }

    /**
     * @param  array<string, int>  $counts
     */
    protected function bestStreak(array $counts): int
    {
        $reachedDays = collect($counts)
            ->filter(fn (int $count) => $count >= self::DAILY_GOAL)
            ->keys()
            ->sort()
            ->values();

        $best = 0;
        $run = 0;
        $previous = null;

        foreach ($reachedDays as $date) {
            $run = $previous !== null && Carbon::parse($previous)->addDay()->toDateString() === $date ? $run + 1 : 1;
            $best = max($best, $run);
            $previous = $date;
        }

        return $best;
    }
}
