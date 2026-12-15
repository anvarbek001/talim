<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\DtmTest;
use App\Models\Feedback;
use App\Models\LanguageExamTest;
use App\Models\Lesson;
use App\Models\Science;
use App\Models\SertifikatTest;
use App\Models\TopicTest;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

/**
 * Bosh sahifa — faqat bazadagi haqiqiy ma'lumotlar ko'rsatiladi (soxta
 * statistika, o'qituvchi yoki fikrlar yo'q). Barcha ma'lumotlar keshda
 * turadi va kuniga bir marta yangilanadi — bosh sahifa bazaga so'rov yubormaydi.
 */
class WelcomeController extends Controller
{
    public const CACHE_KEY = 'welcome:data';

    public function index(): View
    {
        return view('welcome', Cache::remember(self::CACHE_KEY, now()->addDay(), fn (): array => $this->data()));
    }

    /**
     * @return array<string, mixed>
     */
    protected function data(): array
    {
        $sciences = Science::has('lessons')
            ->withCount('lessons')
            ->orderByDesc('lessons_count')
            ->take(12)
            ->get();

        if ($sciences->isEmpty()) {
            $sciences = Science::orderBy('title')->take(12)->get();
        }

        $teachers = $this->roleExists('teacher')
            ? User::role('teacher')
                ->withCount('lessons')
                ->with(['lessons.science'])
                ->orderByDesc('lessons_count')
                ->take(4)
                ->get()
            : collect();

        $feedbacks = Feedback::approved()->latest()->take(9)->get();

        return [
            'overview' => [
                'lessons_count' => Lesson::count(),
                'teachers_count' => $this->roleCount('teacher'),
                'students_count' => $this->roleCount('student'),
                'tests_count' => TopicTest::count() + DtmTest::count() + SertifikatTest::count() + LanguageExamTest::count(),
                'books_count' => Book::count(),
            ],
            'sciencesCount' => Science::count(),
            'sciences' => $sciences,
            'teachers' => $teachers,
            'latestLesson' => Lesson::with(['science', 'user'])->latest()->first(),
            'feedbacks' => $feedbacks,
            'averageRating' => $feedbacks->isNotEmpty() ? round((float) Feedback::approved()->avg('rating'), 1) : null,
            'feedbackCount' => $feedbacks->isNotEmpty() ? Feedback::approved()->count() : 0,
        ];
    }

    /**
     * The roles table may not be seeded yet (fresh install, test without a
     * seeder) — guard against Spatie's role() scope throwing in that case.
     */
    protected function roleCount(string $role): int
    {
        return $this->roleExists($role) ? User::role($role)->count() : 0;
    }

    protected function roleExists(string $role): bool
    {
        return Role::where('name', $role)->exists();
    }
}
