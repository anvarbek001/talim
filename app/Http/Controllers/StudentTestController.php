<?php

namespace App\Http\Controllers;

use App\Contracts\Purchasable;
use App\Models\LanguageExamTestWrittenQuestion;
use App\Models\SertifikatTestWrittenQuestion;
use App\Models\TestAttempt;
use App\Models\TestAttemptAnswer;
use App\Models\TopicTest;
use App\Services\ContentProtection;
use App\Services\GroupAssignmentService;
use App\Services\PurchaseService;
use App\Services\SearchService;
use App\Services\StudentTestService;
use App\Support\GroupPage;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentTestController extends Controller implements HasMiddleware
{
    /** Har bir fan (yoki o'qituvchi) guruhida bir sahifada ko'rinadigan testlar soni. */
    public const TESTS_PER_GROUP = 12;

    public function __construct(
        protected StudentTestService $studentTestServ,
        protected PurchaseService $purchaseServ,
        protected ContentProtection $protection,
        protected GroupAssignmentService $assignmentServ,
        protected SearchService $searchServ,
    ) {}

    public static function middleware(): array
    {
        return ['auth'];
    }

    public function index(Request $request)
    {
        $catalog = $this->studentTestServ->catalog(Auth::id());

        $sciences = $catalog->pluck('science')->filter()->unique('id')->sortBy('title')->values();
        $teachers = $catalog->pluck('teacher')->filter()->unique('id')->sortBy('name')->values();

        $search = trim((string) $request->query('q', ''));
        $scienceId = (int) $request->query('science');
        $teacherId = (int) $request->query('teacher');
        $type = $request->query('type');
        $groupBy = $request->query('group') === 'teacher' ? 'teacher' : 'science';

        $searchableText = fn (array $item): string => implode(' ', array_filter([
            $item['title'],
            $item['extra'],
            $item['teacher']?->name,
            $item['science']?->title,
        ]));

        $scienceTitle = fn (array $item) => mb_strtolower($item['science']?->title ?? "\u{FFFF}");
        $teacherName = fn (array $item) => mb_strtolower($item['teacher']?->name ?? "\u{FFFF}");

        $filtered = $catalog
            ->when($search !== '', fn ($items) => $this->searchServ->filter($items, $search, $searchableText))
            ->when($scienceId, fn ($items) => $items->filter(fn ($item) => $item['science']?->id === $scienceId))
            ->when($teacherId, fn ($items) => $items->filter(fn ($item) => $item['teacher']?->id === $teacherId))
            ->when($type, fn ($items) => $items->filter(fn ($item) => $item['type'] === $type))
            ->sortBy($groupBy === 'teacher'
                ? [fn ($a, $b) => $teacherName($a) <=> $teacherName($b), fn ($a, $b) => $scienceTitle($a) <=> $scienceTitle($b), fn ($a, $b) => $a['title'] <=> $b['title']]
                : [fn ($a, $b) => $scienceTitle($a) <=> $scienceTitle($b), fn ($a, $b) => $teacherName($a) <=> $teacherName($b), fn ($a, $b) => $a['title'] <=> $b['title']])
            ->values();

        $pagePrefix = $groupBy === 'teacher' ? 'ustoz_' : 'fan_';
        $groups = $filtered
            ->groupBy(fn (array $item) => (int) $item[$groupBy]?->id)
            ->map(fn (Collection $items, int $id) => [
                'tests' => GroupPage::make($items, $pagePrefix.$id, self::TESTS_PER_GROUP),
                'teachers_count' => $items->pluck('teacher.id')->unique()->count(),
            ])
            ->values();

        $attempts = $this->studentTestServ->myAttempts(Auth::id());

        return view('student.tests.index', [
            'groups' => $groups,
            'testsTotal' => $filtered->count(),
            'sciences' => $sciences,
            'teachers' => $teachers,
            'groupBy' => $groupBy,
            'attempts' => $attempts,
            'latestAttempts' => $this->studentTestServ->latestAttemptsByTest($attempts),
        ]);
    }

    public function start(string $type, int $id)
    {
        try {
            $testable = $this->studentTestServ->resolveTestable($type, $id);
        } catch (Exception $e) {
            abort($e->getCode() ?: 500, $e->getMessage());
        }

        if (! $this->canTake($testable)) {
            return $this->lockedView($testable);
        }

        try {
            $attempt = $this->studentTestServ->startAttempt($type, $testable, Auth::id());
        } catch (Exception $e) {
            abort($e->getCode() ?: 500, $e->getMessage());
        }

        return redirect()->route('student-tests.show', $attempt);
    }

    public function show(TestAttempt $attempt)
    {
        try {
            $attempt = $this->studentTestServ->attemptForTaking($attempt, Auth::id());
        } catch (Exception $e) {
            abort($e->getCode() ?: 500, $e->getMessage());
        }

        if (! $this->canTake($attempt->testable)) {
            return $this->lockedView($attempt->testable);
        }

        return $this->protectedView('student.tests.take', [
            'attempt' => $attempt,
            'questionGroups' => $this->studentTestServ->groupBySubject($attempt->testable->questions),
        ], $attempt->testable);
    }

    /**
     * Pullik testni faqat sotib olgan (mavzu testlarida — bo'limni yoki o'qituvchi obunasini olgan)
     * o'quvchi yecha oladi. Testning muallifi va admin har doim kira oladi; o'qituvchi guruhiga
     * vazifa qilib bergan test esa shu guruh a'zolari uchun ochiq.
     */
    protected function canTake(Model $testable): bool
    {
        $user = Auth::user();

        if ($user->hasRole('admin') || $testable->user_id === $user->id) {
            return true;
        }

        return $this->purchaseServ->hasAccess($user, $this->purchasableFor($testable))
            || $this->assignmentServ->grantsAccess($user, $testable);
    }

    protected function purchasableFor(Model $testable): Purchasable
    {
        return $testable instanceof TopicTest ? $testable->section : $testable;
    }

    protected function lockedView(Model $testable): View
    {
        $purchasable = $this->purchasableFor($testable);
        $isTopicTest = $testable instanceof TopicTest;

        return view('student.partials.locked', [
            'purchasable' => $purchasable,
            'type' => $isTopicTest ? 'section' : $this->studentTestServ->typeOf($testable),
            'id' => $purchasable->id,
            'itemTitle' => $testable->title,
            'contentLabel' => 'Test',
            'lockDesc' => $isTopicTest
                ? "Bu test pullik bo'limga tegishli. Uni yechish uchun bo'limni sotib oling yoki o'qituvchiga obuna bo'ling."
                : 'Bu test pullik. Uni yechish uchun avval sotib olishingiz kerak.',
            'backUrl' => route('student-tests.index'),
        ]);
    }

    /**
     * Test yechilayotganda belgilangan javoblarni avtomatik saqlaydi (AJAX).
     */
    public function saveDraft(Request $request, TestAttempt $attempt): JsonResponse
    {
        $request->validate([
            'answers' => ['nullable', 'array', 'max:500'],
            'written_answers' => ['nullable', 'array', 'max:100'],
        ]);

        try {
            $this->studentTestServ->saveDraft(
                $attempt,
                Auth::id(),
                (array) $request->input('answers', []),
                (array) $request->input('written_answers', [])
            );
        } catch (Exception $e) {
            return response()->json(['saved' => false, 'message' => $e->getMessage()], $e->getCode() ?: 500);
        }

        return response()->json(['saved' => true]);
    }

    public function submit(Request $request, TestAttempt $attempt)
    {
        try {
            $attempt = $this->studentTestServ->submitAttempt(
                $attempt,
                Auth::id(),
                (array) $request->input('answers', []),
                (array) $request->input('written_answers', [])
            );
        } catch (Exception $e) {
            abort($e->getCode() ?: 500, $e->getMessage());
        }

        return redirect()->route('student-tests.result', $attempt);
    }

    public function result(TestAttempt $attempt)
    {
        try {
            $attempt = $this->studentTestServ->result($attempt, Auth::id());
        } catch (Exception $e) {
            abort($e->getCode() ?: 500, $e->getMessage());
        }

        return $this->protectedView('student.tests.result', [
            'attempt' => $attempt,
            'retakeType' => $attempt->testable ? $this->studentTestServ->typeOf($attempt->testable) : null,
            'subjectBreakdown' => $this->studentTestServ->subjectBreakdown($attempt),
            'answerGroups' => $this->studentTestServ->groupBySubject(
                $attempt->answers->whereNotIn('questionable_type', [SertifikatTestWrittenQuestion::class, LanguageExamTestWrittenQuestion::class]),
                fn (TestAttemptAnswer $answer) => $answer->questionable,
            ),
        ], $attempt->testable);
    }

    /**
     * Pullik test savollari (yechish va natija sahifasi) himoyalanadi:
     * nusxa olish, skrinshot, chop etish to'siladi, suv belgisi qo'yiladi.
     *
     * @param  array<string, mixed>  $data
     */
    protected function protectedView(string $view, array $data, ?Model $testable): Response
    {
        $isProtected = $testable !== null
            && $this->protection->isProtectedFor(Auth::user(), $this->purchasableFor($testable), (int) $testable->user_id);

        return response()
            ->view($view, $data + [
                'isProtected' => $isProtected,
                'watermark' => $isProtected ? $this->protection->watermarkFor(Auth::user()) : null,
            ])
            ->withHeaders($isProtected ? $this->protection->responseHeaders() : []);
    }
}
