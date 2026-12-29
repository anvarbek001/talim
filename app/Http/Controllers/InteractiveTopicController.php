<?php

namespace App\Http\Controllers;

use App\Enums\InteractiveScience;
use App\Enums\InteractiveTopic;
use App\Support\InteractiveLabs;
use App\Support\PeriodicTable;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * "Interaktiv mavzular": o'qituvchi va o'quvchi uchun umumiy animatsiyali mavzular.
 * Yo'l: fan → sinf → mavzu → animatsiya.
 */
class InteractiveTopicController extends Controller
{
    public function index(Request $request): View
    {
        return view('interactive.index', [
            'layout' => $this->layoutFor($request),
            'sciences' => InteractiveScience::cases(),
        ]);
    }

    public function science(Request $request, InteractiveScience $science): View
    {
        $grades = [];
        foreach ($science->grades() as $grade) {
            $titles = $this->titlesFor($science, $grade);
            $grades[$grade] = ['count' => count($titles), 'preview' => array_slice($titles, 0, 3)];
        }

        return view('interactive.science', [
            'layout' => $this->layoutFor($request),
            'science' => $science,
            'featured' => $science->featuredTopic(),
            'grades' => $grades,
        ]);
    }

    public function grade(Request $request, InteractiveScience $science, int $grade): View
    {
        abort_unless(in_array($grade, $science->grades(), true), 404);

        return view('interactive.grade', [
            'layout' => $this->layoutFor($request),
            'science' => $science,
            'grade' => $grade,
            'chapters' => $this->chaptersFor($science, $grade),
            'topics' => $this->topicsOutsideCurriculum($science, $grade),
        ]);
    }

    /**
     * O'quv dasturidagi paragraf: animatsiya shu paragrafga mos holatda ochiladi.
     */
    public function lesson(Request $request, InteractiveScience $science, int $grade, int $number): View
    {
        $lessons = $science->curriculum()::lessons($grade);
        abort_unless(isset($lessons[$number]), 404);

        $lesson = $lessons[$number];
        $neighbour = fn (int $other): ?array => isset($lessons[$other])
            ? ['url' => route('interactive.lesson', [$science, $grade, $other]), 'title' => __($lessons[$other]['title'])]
            : null;

        return view($lesson['topic']->view(), [
            'layout' => $this->layoutFor($request),
            'topic' => $lesson['topic'],
            'title' => __($lesson['title']),
            'back' => $this->backToGrade($science, $grade, 'mavzu-'.$number),
            'previous' => $neighbour($number - 1),
            'next' => $neighbour($number + 1),
            ...$this->dataFor($lesson['topic'], $lesson['start'] ?? []),
        ]);
    }

    public function show(Request $request, InteractiveTopic $topic): View
    {
        return view($topic->view(), [
            'layout' => $this->layoutFor($request),
            'topic' => $topic,
            'title' => $topic->label(),
            'back' => $this->backFrom($topic, $request->integer('sinf')),
            ...$this->dataFor($topic),
        ]);
    }

    /**
     * @param  array<string, string|int>  $start
     * @return array<string, mixed>
     */
    protected function dataFor(InteractiveTopic $topic, array $start = []): array
    {
        return match ($topic) {
            InteractiveTopic::PeriodicTable => [
                'elements' => PeriodicTable::elements(),
                'categories' => PeriodicTable::categories(),
            ],
            default => ['lab' => InteractiveLabs::startingAt(InteractiveLabs::for($topic), $start)],
        };
    }

    /**
     * @return list<array{part?: string, title: string, lessons: non-empty-array<int, array{topic: InteractiveTopic, title: string}>}>
     */
    protected function chaptersFor(InteractiveScience $science, int $grade): array
    {
        return $science->curriculum()::chapters($grade);
    }

    /**
     * Sinfning o'quv dasturi paragraflariga kirmagan mavzulari: dasturi yo'q fanda — hammasi.
     *
     * @return list<InteractiveTopic>
     */
    protected function topicsOutsideCurriculum(InteractiveScience $science, int $grade): array
    {
        $curriculum = $science->curriculum();

        return array_values(array_filter(
            $science->topicsForGrade($grade),
            fn (InteractiveTopic $topic): bool => $curriculum::gradesFor($topic) === [],
        ));
    }

    /**
     * @return list<string>
     */
    protected function titlesFor(InteractiveScience $science, int $grade): array
    {
        $lessons = array_merge(...array_column($this->chaptersFor($science, $grade), 'lessons'));

        return [
            ...array_map(fn (array $lesson): string => __($lesson['title']), $lessons),
            ...array_map(fn (InteractiveTopic $topic): string => $topic->label(), $this->topicsOutsideCurriculum($science, $grade)),
        ];
    }

    /**
     * Mavzudan chiqqanda qaysi sahifadagi qaysi kartochkaga qaytiladi.
     *
     * @return array{url: string, label: string}
     */
    protected function backFrom(InteractiveTopic $topic, int $grade): array
    {
        $science = $topic->science();
        if ($topic === $science->featuredTopic()) {
            return ['url' => route('interactive.science', $science).'#'.$topic->value, 'label' => $science->label()];
        }

        $grades = $topic->grades();
        $grade = in_array($grade, $grades, true) ? $grade : min($grades);
        foreach (array_column($this->chaptersFor($science, $grade), 'lessons') as $lessons) {
            foreach ($lessons as $number => $lesson) {
                if ($lesson['topic'] === $topic) {
                    return $this->backToGrade($science, $grade, 'mavzu-'.$number);
                }
            }
        }

        return $this->backToGrade($science, $grade, $topic->value);
    }

    /**
     * @return array{url: string, label: string}
     */
    protected function backToGrade(InteractiveScience $science, int $grade, string $card): array
    {
        return [
            'url' => route('interactive.grade', [$science, $grade]).'#'.$card,
            'label' => $science->label().', '.__(':grade-sinf', ['grade' => $grade]),
        ];
    }

    protected function layoutFor(Request $request): string
    {
        return $request->user()->hasRole('student') ? 'layouts.student' : 'layouts.teacher';
    }
}
