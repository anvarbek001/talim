<?php

namespace App\Services;

use App\Models\DtmTestQuestion;
use App\Models\LanguageExamTestQuestion;
use App\Models\ReviewItem;
use App\Models\SertifikatTestQuestion;
use App\Models\TestAttempt;
use App\Models\TopicTestQuestion;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

/**
 * "Xatolar ustida ishlash": testda xato (yoki javobsiz) qolgan savollar
 * Leitner qutilariga tushadi va oraliq takrorlash (spaced repetition) bilan
 * qayta beriladi: to'g'ri javob — keyingi quti va uzoqroq oraliq, xato — 1-quti.
 * Oxirgi qutidan keyin to'g'ri javob berilgan savol o'zlashtirilgan hisoblanib, ro'yxatdan chiqadi.
 */
class ReviewService
{
    /**
     * Quti raqami => keyingi takrorlashgacha kunlar.
     *
     * @var array<int, int>
     */
    public const INTERVAL_DAYS = [1 => 1, 2 => 3, 3 => 7, 4 => 14, 5 => 30];

    /**
     * Javob variantli savol modellari — faqat ular avtomatik tekshiriladi.
     *
     * @var list<class-string>
     */
    public const QUESTION_TYPES = [
        TopicTestQuestion::class,
        DtmTestQuestion::class,
        SertifikatTestQuestion::class,
        LanguageExamTestQuestion::class,
    ];

    public function __construct(protected LearningActivityService $activity) {}

    /**
     * Yakunlangan urinishdagi xato savollarni takrorlash ro'yxatiga qo'shadi,
     * to'g'ri yechilganlarini esa keyingi qutiga o'tkazadi.
     */
    public function recordAttempt(TestAttempt $attempt): void
    {
        $answers = $attempt->answers()
            ->whereIn('questionable_type', self::QUESTION_TYPES)
            ->get(['questionable_type', 'questionable_id', 'score', 'max_score']);

        if ($answers->isEmpty()) {
            return;
        }

        $existing = ReviewItem::where('user_id', $attempt->user_id)
            ->whereIn('questionable_id', $answers->pluck('questionable_id'))
            ->get()
            ->keyBy(fn (ReviewItem $item) => $item->questionable_type.':'.$item->questionable_id);

        foreach ($answers as $answer) {
            $item = $existing->get($answer->questionable_type.':'.$answer->questionable_id);
            $isCorrect = (float) $answer->score >= (float) $answer->max_score;

            if ($isCorrect) {
                $item && $this->promote($item);

                continue;
            }

            if ($item) {
                $this->demote($item);

                continue;
            }

            ReviewItem::create([
                'user_id' => $attempt->user_id,
                'questionable_type' => $answer->questionable_type,
                'questionable_id' => $answer->questionable_id,
                'box' => 1,
                'due_at' => $this->nextDueAt(1),
                'wrong_count' => 1,
            ]);
        }
    }

    public function dueCount(int $userId): int
    {
        return ReviewItem::where('user_id', $userId)->due()->count();
    }

    public function totalCount(int $userId): int
    {
        return ReviewItem::where('user_id', $userId)->count();
    }

    /**
     * Navbatdagi takrorlanadigan savol. Asl savoli o'chirilgan yozuvlar shu yerda tozalanadi.
     */
    public function nextDue(int $userId): ?ReviewItem
    {
        while ($item = ReviewItem::where('user_id', $userId)->due()->orderBy('due_at')->orderBy('id')->first()) {
            $item->load('questionable');

            if ($item->questionable) {
                $item->questionable->load('options');

                return $item;
            }

            $item->delete();
        }

        return null;
    }

    public function nextUpcoming(int $userId): ?ReviewItem
    {
        return ReviewItem::where('user_id', $userId)->where('due_at', '>', now())->orderBy('due_at')->first();
    }

    /**
     * @return array{correct: bool, correctOptionId: ?int, mastered: bool, nextDueAt: ?Carbon}
     */
    public function answer(ReviewItem $item, int $optionId): array
    {
        $options = $item->questionable->options;
        $correctOption = $options->firstWhere('is_correct', true);
        $isCorrect = $correctOption !== null && (int) $correctOption->id === $optionId;

        $isCorrect ? $this->promote($item) : $this->demote($item);
        $this->activity->record($item->user_id, 1);

        $mastered = ! $item->exists;

        return [
            'correct' => $isCorrect,
            'correctOptionId' => $correctOption?->id,
            'mastered' => $mastered,
            'nextDueAt' => $mastered ? null : $item->due_at,
        ];
    }

    /**
     * @return Collection<int, ReviewItem>
     */
    public function mostMissed(int $userId, int $limit = 5): Collection
    {
        return ReviewItem::where('user_id', $userId)
            ->orderByDesc('wrong_count')
            ->limit($limit)
            ->with('questionable')
            ->get()
            ->filter(fn (ReviewItem $item) => $item->questionable !== null)
            ->values();
    }

    protected function promote(ReviewItem $item): void
    {
        $nextBox = $item->box + 1;

        if ($nextBox > max(array_keys(self::INTERVAL_DAYS))) {
            $item->delete();

            return;
        }

        $item->update(['box' => $nextBox, 'due_at' => $this->nextDueAt($nextBox), 'last_reviewed_at' => now()]);
    }

    protected function demote(ReviewItem $item): void
    {
        $item->update([
            'box' => 1,
            'due_at' => $this->nextDueAt(1),
            'wrong_count' => $item->wrong_count + 1,
            'last_reviewed_at' => now(),
        ]);
    }

    protected function nextDueAt(int $box): Carbon
    {
        return now()->addDays(self::INTERVAL_DAYS[$box])->startOfDay();
    }
}
