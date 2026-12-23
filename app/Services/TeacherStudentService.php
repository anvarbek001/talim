<?php

namespace App\Services;

use App\Models\DtmTest;
use App\Models\LanguageExamTest;
use App\Models\Purchase;
use App\Models\SertifikatTest;
use App\Models\TeacherEarning;
use App\Models\TestAttempt;
use App\Models\TopicTest;
use App\Models\User;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class TeacherStudentService
{
    /** Natija o'zgarmasa ham kesh shu muddatdan keyin baribir yangilanadi. */
    public const CACHE_HOURS = 24;

    public static function cacheKey(int $teacherId): string
    {
        return "teacher-students:{$teacherId}";
    }

    /**
     * O'qituvchi testiga yangi natija tushganda, baholanganda yoki test
     * o'zgarganda/o'chirilganda chaqiriladi (qarang: AppServiceProvider).
     */
    public static function forgetCache(?int $teacherId): void
    {
        if ($teacherId) {
            Cache::forget(self::cacheKey($teacherId));
        }
    }

    /**
     * O'qituvchining materialini (bo'lim, kitob, test) yoki obunasini sotib olganlar —
     * hisobga tushgan sotuvlardan, har xaridorga bitta qator.
     *
     * @return Collection<int, array{student: User|null, purchases_count: int, total_price: int, last_purchase_at: Carbon|null, is_subscriber: bool, sales: Collection<int, TeacherEarning>}>
     */
    public function buyersForTeacher(int $teacherId): Collection
    {
        $activeSubscriberIds = Purchase::where('purchasable_type', User::class)
            ->where('purchasable_id', $teacherId)
            ->where('expires_at', '>', now())
            ->pluck('user_id')
            ->flip();

        return TeacherEarning::where('teacher_id', $teacherId)
            ->with(['buyer', 'purchasable'])
            ->latest()
            ->latest('id')
            ->get()
            ->groupBy(fn (TeacherEarning $sale) => (int) $sale->buyer_id)
            ->map(fn (Collection $sales, int $buyerId): array => [
                'student' => $sales->first()->buyer,
                'purchases_count' => $sales->count(),
                'total_price' => (int) $sales->sum('price'),
                'last_purchase_at' => $sales->max('created_at'),
                'is_subscriber' => $activeSubscriberIds->has($buyerId),
                'sales' => $sales->values(),
            ])
            ->values();
    }

    /**
     * Every student who has submitted an attempt on one of this teacher's
     * tests, grouped with their attempt history and average score. Keshda
     * turadi — har ochilganda bazadan qayta yig'ilmaydi.
     *
     * @return Collection<int, array{student: User, attempts_count: int, average_percent: float, last_activity: Carbon|null, attempts: Collection<int, TestAttempt>}>
     */
    public function studentsForTeacher(int $teacherId): Collection
    {
        return Cache::remember(self::cacheKey($teacherId), now()->addHours(self::CACHE_HOURS), fn (): Collection => $this->buildStudentsForTeacher($teacherId));
    }

    /**
     * O'qituvchi testlariga topshirilgan urinishlar soni bo'yicha noyob o'quvchilar —
     * bitta COUNT(DISTINCT) so'rovi (studentsForTeacher() kabi hamma narsani yuklamaydi).
     */
    public function studentsCountForTeacher(int $teacherId): int
    {
        return $this->submittedAttemptsQuery($teacherId)->distinct()->count('user_id');
    }

    /**
     * @return Builder<TestAttempt>
     */
    protected function submittedAttemptsQuery(int $teacherId): Builder
    {
        $topicTestIds = TopicTest::select('id')->where('user_id', $teacherId);
        $dtmTestIds = DtmTest::select('id')->where('user_id', $teacherId);
        $sertifikatTestIds = SertifikatTest::select('id')->where('user_id', $teacherId);
        $languageExamTestIds = LanguageExamTest::select('id')->where('user_id', $teacherId);

        return TestAttempt::query()
            ->where('status', 'submitted')
            ->where(function ($query) use ($topicTestIds, $dtmTestIds, $sertifikatTestIds, $languageExamTestIds) {
                $query->where(fn ($q) => $q->where('testable_type', TopicTest::class)->whereIn('testable_id', $topicTestIds))
                    ->orWhere(fn ($q) => $q->where('testable_type', DtmTest::class)->whereIn('testable_id', $dtmTestIds))
                    ->orWhere(fn ($q) => $q->where('testable_type', SertifikatTest::class)->whereIn('testable_id', $sertifikatTestIds))
                    ->orWhere(fn ($q) => $q->where('testable_type', LanguageExamTest::class)->whereIn('testable_id', $languageExamTestIds));
            });
    }

    /**
     * @return Collection<int, array{student: User, attempts_count: int, average_percent: float, last_activity: Carbon|null, attempts: Collection<int, TestAttempt>}>
     */
    protected function buildStudentsForTeacher(int $teacherId): Collection
    {
        $attempts = $this->submittedAttemptsQuery($teacherId)
            ->with(['user', 'testable'])
            ->withExists(['answers as has_pending_grading' => fn ($query) => $query->whereNull('graded_at')])
            ->latest('submitted_at')
            ->get();

        return $attempts->groupBy('user_id')
            ->map(function (Collection $studentAttempts) {
                $graded = $studentAttempts->filter(fn (TestAttempt $a) => ! $a->hasPendingGrading());

                return [
                    'student' => $studentAttempts->first()->user,
                    'attempts_count' => $studentAttempts->count(),
                    'average_percent' => $graded->isNotEmpty()
                        ? round($graded->avg(fn (TestAttempt $a) => $a->max_score > 0 ? ($a->score / $a->max_score * 100) : 0))
                        : 0,
                    'last_activity' => $studentAttempts->max('submitted_at'),
                    'attempts' => $studentAttempts->values(),
                ];
            })
            ->sortByDesc('last_activity')
            ->values();
    }

    /**
     * A single attempt's full question-by-question detail, for the teacher
     * who owns the test — mirrors StudentTestService::result() but authorizes
     * against the test's owner instead of the attempt's owner.
     */
    public function resultForTeacher(TestAttempt $attempt, int $teacherId): TestAttempt
    {
        $attempt->loadMissing('testable');

        if (! $attempt->testable || $attempt->testable->user_id !== $teacherId) {
            throw new Exception('Bu urinishga kira olmaysiz', 403);
        }

        return $attempt->load(['answers.questionable', 'testable', 'user']);
    }
}
