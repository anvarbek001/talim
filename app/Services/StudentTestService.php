<?php

namespace App\Services;

use App\Models\DtmTest;
use App\Models\DtmTestQuestion;
use App\Models\LanguageExamTest;
use App\Models\LanguageExamTestWrittenQuestion;
use App\Models\Purchase;
use App\Models\SertifikatTest;
use App\Models\SertifikatTestWrittenQuestion;
use App\Models\TestAttempt;
use App\Models\TestAttemptAnswer;
use App\Models\TopicTest;
use Exception;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StudentTestService
{
    /** Fan bo'yicha shu foizdan past natija — "zaif fan" (DTM tahlili). */
    public const WEAK_SUBJECT_PERCENT = 60;

    /** @var array<string, class-string<Model>> */
    public const TYPE_MAP = [
        'topic' => TopicTest::class,
        'dtm' => DtmTest::class,
        'sertifikat' => SertifikatTest::class,
        'language_exam' => LanguageExamTest::class,
    ];

    /**
     * Maps a written-question model class to the relation name it exposes
     * back to its parent test, used to generalize grading across test types
     * that support essay/written questions.
     *
     * @var array<class-string<Model>, string>
     */
    protected const WRITTEN_QUESTION_RELATIONS = [
        SertifikatTestWrittenQuestion::class => 'sertifikatTest',
        LanguageExamTestWrittenQuestion::class => 'languageExamTest',
    ];

    public function __construct(
        protected PurchaseService $purchaseServ,
        protected ReviewService $reviewServ,
        protected LearningActivityService $activityServ,
    ) {}

    /**
     * O'quvchi uchun barcha testlar: har biriga fan, o'qituvchi va kirish holati qo'shiladi.
     * Mavzu testlari bo'limga tegishli, shuning uchun o'qituvchining faol obunasi ham ularni ochadi.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function catalog(int $userId): Collection
    {
        $userPurchases = fn ($query) => $query->where('user_id', $userId);
        $isActive = fn ($purchases) => $purchases->contains(fn (Purchase $purchase) => $purchase->isActive());
        $subscriptions = $this->purchaseServ->activeTeacherSubscriptions($userId);

        $item = fn (string $type, Model $test, array $extra) => array_merge([
            'type' => $type,
            'id' => $test->id,
            'title' => $test->title,
            'teacher' => $test->user,
            'subscription' => $subscriptions->get($test->user_id),
            'via_subscription' => false,
            'duration_minutes' => $test->duration_minutes,
            'has_written' => false,
            'purchase_type' => $type,
            'purchase_id' => $test->id,
            'created_at' => $test->created_at,
        ], $extra);

        $topicTests = TopicTest::with(['user', 'science', 'topic', 'section.purchases' => $userPurchases])
            ->withCount('questions')
            ->get()
            ->map(function (TopicTest $test) use ($item, $isActive, $subscriptions) {
                $sectionPurchased = $isActive($test->section->purchases);
                $viaSubscription = $test->section->price > 0 && ! $sectionPurchased && $subscriptions->has($test->user_id);

                return $item('topic', $test, [
                    'science' => $test->science,
                    'extra' => $test->section->title.' | '.$test->topic->title,
                    'questions_count' => $test->questions_count,
                    'price' => $test->section->price,
                    'purchased' => $sectionPurchased || $viaSubscription,
                    'via_subscription' => $viaSubscription,
                    'purchase_type' => 'section',
                    'purchase_id' => $test->section_id,
                ]);
            });

        $dtmTests = DtmTest::with(['user', 'block1Science', 'block2Science', 'purchases' => $userPurchases])
            ->withCount('questions')
            ->get()
            ->map(fn (DtmTest $test) => $item('dtm', $test, [
                'science' => $test->block1Science,
                'extra' => '2-blok: '.$test->block2Science?->title,
                'questions_count' => $test->questions_count,
                'price' => $test->price,
                'purchased' => $isActive($test->purchases),
            ]));

        $sertifikatTests = SertifikatTest::with(['user', 'science', 'purchases' => $userPurchases])
            ->withCount(['questions', 'writtenQuestions'])
            ->get()
            ->map(fn (SertifikatTest $test) => $item('sertifikat', $test, [
                'science' => $test->science,
                'extra' => $test->level ?? '—',
                'questions_count' => $test->questions_count,
                'has_written' => $test->written_questions_count > 0,
                'price' => $test->price,
                'purchased' => $isActive($test->purchases),
            ]));

        $languageExamTests = LanguageExamTest::with(['user', 'science', 'purchases' => $userPurchases])
            ->withCount(['questions', 'writtenQuestions'])
            ->get()
            ->map(fn (LanguageExamTest $test) => $item('language_exam', $test, [
                'science' => $test->science,
                'extra' => $test->examTypeLabel().($test->level ? ' | '.$test->level : ''),
                'questions_count' => $test->questions_count,
                'has_written' => $test->written_questions_count > 0,
                'price' => $test->price,
                'purchased' => $isActive($test->purchases),
            ]));

        return collect()
            ->concat($topicTests)
            ->concat($dtmTests)
            ->concat($sertifikatTests)
            ->concat($languageExamTests)
            ->sortByDesc('created_at')
            ->values();
    }

    public function myAttempts(int $userId): EloquentCollection
    {
        return TestAttempt::where('user_id', $userId)
            ->with('testable')
            ->latest()
            ->get();
    }

    /**
     * Test modelining URL'dagi tur nomi ('topic', 'dtm', 'sertifikat', 'language_exam').
     */
    public function typeOf(Model $testable): string
    {
        return array_search($testable::class, self::TYPE_MAP, true);
    }

    /**
     * O'quvchining har bir test bo'yicha oxirgi urinishi, "tur-id" kaliti bilan
     * (masalan "dtm-5") — katalog kartasida natija va "Qayta ishlash" uchun.
     *
     * @param  EloquentCollection<int, TestAttempt>  $attempts
     * @return Collection<string, TestAttempt>
     */
    public function latestAttemptsByTest(EloquentCollection $attempts): Collection
    {
        return $attempts
            ->sortByDesc('id')
            ->filter(fn (TestAttempt $attempt) => in_array($attempt->testable_type, self::TYPE_MAP, true))
            ->unique(fn (TestAttempt $attempt) => $attempt->testable_type.'-'.$attempt->testable_id)
            ->keyBy(fn (TestAttempt $attempt) => array_search($attempt->testable_type, self::TYPE_MAP, true).'-'.$attempt->testable_id)
            ->toBase();
    }

    public function resolveTestable(string $type, int $id): Model
    {
        $class = self::TYPE_MAP[$type] ?? null;

        if ($class === null) {
            throw new Exception('Noto\'g\'ri test turi', 404);
        }

        $query = $class::with(['questions.options']);

        if ($class === DtmTest::class) {
            $query->with(['block1Science', 'block2Science']);
        } else {
            $query->with('science');
        }

        if ($class === SertifikatTest::class || $class === LanguageExamTest::class) {
            $query->with('writtenQuestions');
        }

        if ($class === TopicTest::class) {
            $query->with('section');
        }

        return $query->findOrFail($id);
    }

    public function startAttempt(string $type, Model $testable, int $userId): TestAttempt
    {
        $existing = TestAttempt::where('user_id', $userId)
            ->where('testable_type', $testable::class)
            ->where('testable_id', $testable->id)
            ->where('status', 'in_progress')
            ->first();

        if ($existing) {
            return $existing;
        }

        return TestAttempt::create([
            'user_id' => $userId,
            'testable_type' => $testable::class,
            'testable_id' => $testable->id,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);
    }

    public function attemptForTaking(TestAttempt $attempt, int $userId): TestAttempt
    {
        $this->authorizeAttempt($attempt, $userId);

        if (! $attempt->isInProgress()) {
            throw new Exception('Bu urinish allaqachon yakunlangan', 409);
        }

        $attempt->load(['testable.questions.options', 'testable.user']);

        if ($attempt->testable instanceof SertifikatTest || $attempt->testable instanceof LanguageExamTest) {
            $attempt->testable->load('writtenQuestions');
        }

        if ($attempt->testable instanceof DtmTest) {
            $attempt->testable->questions->load('science');
        }

        return $attempt;
    }

    /**
     * Savollarni (yoki savol javoblarini) fanlarga ajratadi: DTM testida har blokdagi
     * har fan alohida guruh, qolgan testlarda hamma savol bitta nomsiz guruhda.
     *
     * @param  Collection<int, Model>  $items
     * @param  (callable(Model): ?Model)|null  $questionOf  element savolning o'zi bo'lmasa, savolni qaytaradi
     * @return Collection<int, array{title: ?string, block: ?int, items: Collection<int, Model>}>
     */
    public function groupBySubject(Collection $items, ?callable $questionOf = null): Collection
    {
        $questionOf ??= fn (Model $question): Model => $question;

        return $items->toBase()
            ->groupBy(function (Model $item) use ($questionOf): string {
                $question = $questionOf($item);

                return $question instanceof DtmTestQuestion ? $question->block.'-'.$question->science_id : '';
            })
            ->map(function (Collection $group) use ($questionOf): array {
                $question = $questionOf($group->first());
                $isDtm = $question instanceof DtmTestQuestion;

                return [
                    'title' => $isDtm ? ($question->science?->title ?? __('Fan belgilanmagan')) : null,
                    'block' => $isDtm ? $question->block : null,
                    'items' => $group->values(),
                ];
            })
            ->sortBy(fn (array $group): int => $group['block'] ?? PHP_INT_MAX)
            ->values();
    }

    /**
     * Hali yuborilmagan javoblarni qoralama sifatida saqlaydi — sahifa
     * yangilansa yoki internet uzilsa ham belgilangan javoblar yo'qolmaydi.
     *
     * @param  array<int|string, int|string>  $mcqAnswers  questionId => selectedOptionId
     * @param  array<int|string, string|null>  $writtenAnswers  writtenQuestionId => answer text
     */
    public function saveDraft(TestAttempt $attempt, int $userId, array $mcqAnswers, array $writtenAnswers): void
    {
        $this->authorizeAttempt($attempt, $userId);

        if (! $attempt->isInProgress()) {
            throw new Exception('Bu urinish allaqachon yakunlangan', 409);
        }

        $attempt->update([
            'draft_answers' => [
                'answers' => collect($mcqAnswers)
                    ->filter(fn ($optionId, $questionId) => ctype_digit((string) $questionId) && ctype_digit((string) $optionId))
                    ->map(fn ($optionId) => (int) $optionId)
                    ->all(),
                'written_answers' => collect($writtenAnswers)
                    ->filter(fn ($text, $questionId) => ctype_digit((string) $questionId) && is_string($text) && trim($text) !== '')
                    ->map(fn (string $text) => mb_substr($text, 0, 10000))
                    ->all(),
            ],
        ]);
    }

    /**
     * @param  array<int|string, int|string>  $mcqAnswers  questionId => selectedOptionId
     * @param  array<int|string, string>  $writtenAnswers  writtenQuestionId => answer text
     */
    public function submitAttempt(TestAttempt $attempt, int $userId, array $mcqAnswers, array $writtenAnswers): TestAttempt
    {
        $this->authorizeAttempt($attempt, $userId);

        if (! $attempt->isInProgress()) {
            throw new Exception('Bu urinish allaqachon yakunlangan', 409);
        }

        $submitted = DB::transaction(function () use ($attempt, $mcqAnswers, $writtenAnswers) {
            $testable = $attempt->testable()->with('questions.options')->first();
            $now = now();
            // Javoblar bitta INSERT bilan yoziladi (DTM'da ~90 savol — 90 ta alohida so'rov emas).
            $answerRows = [];

            foreach ($testable->questions as $question) {
                $selectedOptionId = $mcqAnswers[$question->id] ?? null;
                $selectedOption = $selectedOptionId
                    ? $question->options->firstWhere('id', (int) $selectedOptionId)
                    : null;

                $weight = $question instanceof DtmTestQuestion ? $question->weight() : 1;

                $answerRows[] = [
                    'test_attempt_id' => $attempt->id,
                    'questionable_type' => $question::class,
                    'questionable_id' => $question->id,
                    'selected_option_id' => $selectedOption?->id,
                    'answer_text' => null,
                    'score' => $selectedOption && $selectedOption->is_correct ? $weight : 0,
                    'max_score' => $weight,
                    'graded_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if ($testable instanceof SertifikatTest || $testable instanceof LanguageExamTest) {
                foreach ($testable->writtenQuestions as $writtenQuestion) {
                    $text = trim((string) ($writtenAnswers[$writtenQuestion->id] ?? ''));

                    $answerRows[] = [
                        'test_attempt_id' => $attempt->id,
                        'questionable_type' => $writtenQuestion::class,
                        'questionable_id' => $writtenQuestion->id,
                        'selected_option_id' => null,
                        'answer_text' => $text !== '' ? $text : null,
                        'score' => null,
                        'max_score' => $writtenQuestion->max_score,
                        'graded_at' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            foreach (array_chunk($answerRows, 500) as $chunk) {
                TestAttemptAnswer::insert($chunk);
            }

            $attempt->update([
                'status' => 'submitted',
                'submitted_at' => now(),
                'draft_answers' => null,
            ]);

            // Test cheksiz qayta ishlanadi, lekin har bir test uchun faqat oxirgi
            // natija saqlanadi — avvalgi yakunlangan urinishlar (javoblari bilan) o'chiriladi.
            TestAttempt::where('user_id', $attempt->user_id)
                ->where('testable_type', $attempt->testable_type)
                ->where('testable_id', $attempt->testable_id)
                ->whereKeyNot($attempt->id)
                ->where('status', '!=', 'in_progress')
                ->delete();

            $this->recalculateScore($attempt);

            return $attempt->fresh(['answers', 'testable']);
        });

        $this->recordLearningProgress($submitted);

        return $submitted;
    }

    /**
     * Kunlik maqsad/streak va "Xatolar ustida ishlash" ro'yxatini yangilaydi.
     * Muallif o'z testini ko'rib chiqayotganda hisobga olinmaydi.
     */
    protected function recordLearningProgress(TestAttempt $attempt): void
    {
        if ((int) $attempt->testable?->user_id === (int) $attempt->user_id) {
            return;
        }

        $answeredCount = $attempt->answers
            ->filter(fn (TestAttemptAnswer $answer) => $answer->selected_option_id !== null || $answer->answer_text !== null)
            ->count();

        $this->activityServ->record($attempt->user_id, $answeredCount);
        $this->reviewServ->recordAttempt($attempt);
    }

    public function result(TestAttempt $attempt, int $userId): TestAttempt
    {
        $this->authorizeAttempt($attempt, $userId);

        $attempt->load(['answers.questionable', 'testable']);
        $attempt->answers->loadMorph('questionable', [DtmTestQuestion::class => ['science']]);

        return $attempt;
    }

    /**
     * DTM urinishi uchun fanlar kesimidagi natija — qaysi fan zaif ekanini
     * ko'rsatish uchun (to'g'ri javoblar ulushi WEAK_SUBJECT_PERCENT dan
     * past bo'lsa — zaif). DTM bo'lmagan testlar uchun bo'sh to'plam.
     *
     * @return Collection<int, array{subject: string, score: float, max: float, percent: int, isWeak: bool}>
     */
    public function subjectBreakdown(TestAttempt $attempt): Collection
    {
        if ($attempt->testable_type !== DtmTest::class) {
            return collect();
        }

        $answers = $attempt->answers->where('questionable_type', DtmTestQuestion::class);

        $questions = DtmTestQuestion::query()
            ->whereIn('id', $answers->pluck('questionable_id'))
            ->with('science:id,title')
            ->get(['id', 'science_id', 'block'])
            ->keyBy('id');

        return $answers
            ->groupBy(fn (TestAttemptAnswer $answer) => $questions->get($answer->questionable_id)?->science?->title ?? __('Boshqa'))
            ->map(function (Collection $subjectAnswers, string $subject): array {
                $score = (float) $subjectAnswers->sum('score');
                $max = (float) $subjectAnswers->sum('max_score');
                $percent = $max > 0 ? (int) round($score / $max * 100) : 0;

                return [
                    'subject' => $subject,
                    'score' => round($score, 2),
                    'max' => round($max, 2),
                    'percent' => $percent,
                    'isWeak' => $percent < self::WEAK_SUBJECT_PERCENT,
                ];
            })
            ->sortBy('percent')
            ->values();
    }

    public function pendingWrittenAnswers(int $teacherId): EloquentCollection
    {
        return TestAttemptAnswer::whereHasMorph(
            'questionable',
            array_keys(self::WRITTEN_QUESTION_RELATIONS),
            function ($query, $type) use ($teacherId) {
                $relation = self::WRITTEN_QUESTION_RELATIONS[$type];
                $query->whereHas($relation, fn ($q) => $q->where('user_id', $teacherId));
            }
        )
            ->whereNull('graded_at')
            ->with(['attempt.user'])
            ->with(['questionable' => function ($morphTo) {
                $morphTo->morphWith(collect(self::WRITTEN_QUESTION_RELATIONS)
                    ->mapWithKeys(fn ($relation, $type) => [$type => [$relation]])
                    ->all());
            }])
            ->latest()
            ->get();
    }

    public function gradeWrittenAnswer(TestAttemptAnswer $answer, int $score, int $teacherId): TestAttemptAnswer
    {
        $relation = self::WRITTEN_QUESTION_RELATIONS[$answer->questionable_type] ?? null;

        if ($relation === null) {
            throw new Exception('Bu javob yozma savolga tegishli emas', 422);
        }

        $writtenQuestion = $answer->questionable()->with($relation)->first();

        if (! $writtenQuestion || $writtenQuestion->{$relation}->user_id !== $teacherId) {
            throw new Exception('Bu javobni baholay olmaysiz', 403);
        }

        $answer->update([
            'score' => max(0, min($score, $answer->max_score)),
            'graded_at' => now(),
        ]);

        $this->recalculateScore($answer->attempt);

        return $answer;
    }

    protected function authorizeAttempt(TestAttempt $attempt, int $userId): void
    {
        if ($attempt->user_id !== $userId) {
            throw new Exception('Bu urinishga kira olmaysiz', 403);
        }
    }

    protected function recalculateScore(TestAttempt $attempt): void
    {
        $answers = $attempt->answers()->get();

        $attempt->update([
            'score' => round((float) $answers->sum(fn (TestAttemptAnswer $a) => $a->score ?? 0), 2),
            'max_score' => round((float) $answers->sum('max_score'), 2),
        ]);
    }
}
