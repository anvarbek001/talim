<?php

namespace App\Services;

use App\Models\Book;
use App\Models\DtmTest;
use App\Models\LanguageExamTest;
use App\Models\Lesson;
use App\Models\Purchase;
use App\Models\SertifikatTest;
use App\Models\TopicTest;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class AdminStatisticsService
{
    /** @var array<int, string> */
    protected const UZ_MONTHS = [
        1 => 'Yanvar', 2 => 'Fevral', 3 => 'Mart', 4 => 'Aprel', 5 => 'May', 6 => 'Iyun',
        7 => 'Iyul', 8 => 'Avgust', 9 => 'Sentabr', 10 => 'Oktabr', 11 => 'Noyabr', 12 => 'Dekabr',
    ];

    public function __construct(protected PlatformProfitService $profitServ) {}

    /**
     * Dashboard-wide counters, cached briefly — this aggregate runs 7 counts
     * across the whole platform, so a short TTL trades a little staleness
     * for far fewer queries on repeated dashboard visits.
     *
     * @return array<string, mixed>
     */
    public function overview(): array
    {
        return Cache::remember('admin.stats.overview.v2', 120, function () {
            $sales = $this->profitServ->totals();

            return [
                'teachers_count' => User::role('teacher')->count(),
                'students_count' => User::role('student')->count(),
                'lessons_count' => Lesson::count(),
                'tests_count' => TopicTest::count() + DtmTest::count() + SertifikatTest::count() + LanguageExamTest::count(),
                'books_count' => Book::count(),
                'purchases_count' => Purchase::count(),
                'gross_revenue' => $sales['gross'],
                'platform_profit' => $sales['profit'],
                'teacher_payouts' => $sales['teacher_amount'],
                'click_fee' => $sales['click_fee'],
                'tax' => $sales['tax'],
            ];
        });
    }

    /**
     * Oylar kesimida tushum va uning taqsimoti, eng eski oy birinchi.
     *
     * @return Collection<int, array{month: string, label: string, gross_revenue: int, platform_profit: int, teacher_payouts: int, click_fee: int, tax: int, purchases_count: int}>
     */
    public function monthlyRevenue(int $months = 6): Collection
    {
        return Cache::remember("admin.stats.monthly_revenue.v2.{$months}", 120, function () use ($months) {
            $firstMonth = now()->startOfMonth()->subMonths($months - 1);
            $sales = $this->profitServ->byMonth($firstMonth);

            return collect(range(0, $months - 1))
                ->map(function (int $offset) use ($firstMonth, $sales) {
                    $date = $firstMonth->copy()->addMonths($offset);
                    $month = $sales->get($date->format('Y-m'));

                    return [
                        'month' => $date->format('Y-m'),
                        'label' => self::UZ_MONTHS[$date->month].' '.$date->year,
                        'gross_revenue' => $month['gross'] ?? 0,
                        'platform_profit' => $month['profit'] ?? 0,
                        'teacher_payouts' => $month['teacher_amount'] ?? 0,
                        'click_fee' => $month['click_fee'] ?? 0,
                        'tax' => $month['tax'] ?? 0,
                        'purchases_count' => $month['sales_count'] ?? 0,
                    ];
                });
        });
    }

    /**
     * @return Collection<int, User>
     */
    public function topByBooks(int $limit = 5): Collection
    {
        return User::role('teacher')
            ->withCount('books')
            ->orderByDesc('books_count')
            ->get()
            ->filter(fn (User $teacher) => $teacher->books_count > 0)
            ->take($limit)
            ->values();
    }

    /**
     * @return Collection<int, User>
     */
    public function topByLessons(int $limit = 5): Collection
    {
        return User::role('teacher')
            ->withCount('lessons')
            ->orderByDesc('lessons_count')
            ->get()
            ->filter(fn (User $teacher) => $teacher->lessons_count > 0)
            ->take($limit)
            ->values();
    }

    /**
     * @return Collection<int, array{teacher: User, tests_count: int}>
     */
    public function topByTests(int $limit = 5): Collection
    {
        return User::role('teacher')
            ->withCount(['topicTests', 'dtmTests', 'sertifikatTests', 'languageExamTests'])
            ->get()
            ->map(fn (User $teacher) => [
                'teacher' => $teacher,
                'tests_count' => $teacher->topic_tests_count + $teacher->dtm_tests_count + $teacher->sertifikat_tests_count + $teacher->language_exam_tests_count,
            ])
            ->filter(fn (array $row) => $row['tests_count'] > 0)
            ->sortByDesc('tests_count')
            ->take($limit)
            ->values();
    }

    /**
     * Sotuv tushumi bo'yicha o'qituvchilar reytingi.
     *
     * @return Collection<int, array{teacher: User, lessons_count: int, tests_count: int, books_count: int, purchases_count: int, gross: int, earning: int, fees: int}>
     */
    public function teacherRevenue(): Collection
    {
        $salesByTeacher = $this->profitServ->byTeacher();

        $teachers = User::whereIn('id', $salesByTeacher->keys())
            ->withCount(['lessons', 'topicTests', 'dtmTests', 'sertifikatTests', 'languageExamTests', 'books'])
            ->get()
            ->keyBy('id');

        return $salesByTeacher
            ->map(function (array $sales, int $teacherId) use ($teachers): array {
                $teacher = $teachers->get($teacherId);

                return [
                    'teacher' => $teacher,
                    'lessons_count' => $teacher->lessons_count,
                    'tests_count' => $teacher->topic_tests_count + $teacher->dtm_tests_count + $teacher->sertifikat_tests_count + $teacher->language_exam_tests_count,
                    'books_count' => $teacher->books_count,
                    'purchases_count' => $sales['sales_count'],
                    'gross' => $sales['gross'],
                    'earning' => $sales['teacher_amount'],
                    'fees' => $sales['click_fee'] + $sales['tax'],
                ];
            })
            ->values();
    }
}
