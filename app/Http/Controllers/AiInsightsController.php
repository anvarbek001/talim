<?php

namespace App\Http\Controllers;

use App\Exceptions\AiException;
use App\Models\TestAttempt;
use App\Models\TestAttemptAnswer;
use App\Services\Ai\AiResultsAnalyzer;
use App\Services\Ai\AiUsageLimiter;
use App\Services\StudentTestService;
use App\Services\TeacherStudentService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Natijalarni SI bilan tahlil qilish (JSON — sahifadagi tugmalar fetch orqali chaqiradi):
 *  - o'qituvchi: bitta o'quvchi yoki butun guruh tahlili, yozma javobga ball taklifi;
 *  - o'quvchi: shaxsiy tahlil va har bir xato javob uchun "Nega xato?" izohi.
 */
class AiInsightsController extends Controller
{
    public const HOURLY_LIMIT = 30;

    public function __construct(
        protected AiResultsAnalyzer $analyzer,
        protected AiUsageLimiter $limiter,
        protected TeacherStudentService $teacherStudentService,
        protected StudentTestService $studentTestService,
    ) {}

    public function teacherAnalysis(Request $request): JsonResponse
    {
        abort_unless($request->user()->hasRole('teacher'), 403);

        $validated = $request->validate(['student_id' => ['nullable', 'integer']]);
        $studentId = $validated['student_id'] ?? null;

        $students = $this->teacherStudentService->studentsForTeacher($request->user()->id);

        if ($studentId !== null) {
            $entry = $students->first(fn (array $row) => $row['student']?->id === (int) $studentId);
            abort_if($entry === null, 404);
            $attempts = $entry['attempts'];
        } else {
            $attempts = $students->flatMap(fn (array $row) => $row['attempts'])->sortByDesc('submitted_at')->values();
        }

        return $this->respond($request, 'teacher-analysis', $attempts, $studentId === null ? 'group' : 'teacher', 't'.$request->user()->id.'-'.($studentId ?? 'all'));
    }

    public function studentAnalysis(Request $request): JsonResponse
    {
        $attempts = TestAttempt::query()
            ->with('testable')
            ->where('user_id', $request->user()->id)
            ->where('status', 'submitted')
            ->latest('submitted_at')
            ->limit(15)
            ->get();

        return $this->respond($request, 'student-analysis', $attempts, 'student', 's'.$request->user()->id);
    }

    public function explainMistake(Request $request, TestAttempt $attempt, TestAttemptAnswer $answer): JsonResponse
    {
        try {
            $this->studentTestService->result($attempt, $request->user()->id);
        } catch (Exception $e) {
            abort($e->getCode() ?: 403);
        }

        abort_unless($answer->test_attempt_id === $attempt->id, 404);
        abort_if(in_array($answer->questionable_type, AiResultsAnalyzer::WRITTEN_TYPES, true), 422);

        // Bir xil savol + bir xil tanlangan javob uchun izoh hamma o'quvchilarga bir xil — keshlaymiz.
        $cacheKey = 'ai:explain:'.md5($answer->questionable_type.'|'.$answer->questionable_id.'|'.$answer->selected_option_id);

        return $this->run($request, 'explain', $cacheKey, now()->addDays(30), fn () => $this->analyzer->explainMistake($answer->load('questionable.options')));
    }

    public function suggestScore(Request $request, TestAttempt $attempt, TestAttemptAnswer $answer): JsonResponse
    {
        try {
            $this->teacherStudentService->resultForTeacher($attempt, $request->user()->id);
        } catch (Exception $e) {
            abort($e->getCode() ?: 403);
        }

        abort_unless($answer->test_attempt_id === $attempt->id, 404);
        abort_unless(in_array($answer->questionable_type, AiResultsAnalyzer::WRITTEN_TYPES, true), 422);

        return $this->run($request, 'score', 'ai:score:'.$answer->id.':'.md5((string) $answer->answer_text), now()->addDays(7), fn () => $this->analyzer->suggestWrittenScore($answer->load('questionable')));
    }

    /**
     * @param  Collection<int, TestAttempt>  $attempts
     */
    protected function respond(Request $request, string $feature, Collection $attempts, string $audience, string $scope): JsonResponse
    {
        if ($attempts->isEmpty()) {
            return response()->json(['message' => "Tahlil uchun hali natija yo'q. Avval testlar ishlanishi kerak."], 422);
        }

        // Yangi urinish qo'shilmaguncha avvalgi tahlil qayta ishlatiladi.
        $cacheKey = "ai:{$feature}:{$scope}:".$attempts->max('id').':'.$attempts->count();

        return $this->run($request, $feature, $cacheKey, now()->addHours(12), fn () => $this->analyzer->analyze($attempts, $audience));
    }

    /**
     * @param  callable(): array<string, mixed>  $callback
     */
    protected function run(Request $request, string $feature, string $cacheKey, \DateTimeInterface $ttl, callable $callback): JsonResponse
    {
        if (($cached = Cache::get($cacheKey)) !== null) {
            return response()->json($cached + ['cached' => true]);
        }

        try {
            $result = $this->limiter->run($feature, $request->user(), self::HOURLY_LIMIT, $callback);
        } catch (AiException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'upgrade_url' => $request->user()->canUseAi() ? null : $request->user()->aiUpgradeUrl(),
            ], 422);
        }

        Cache::put($cacheKey, $result, $ttl);

        return response()->json($result);
    }
}
