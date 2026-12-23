<?php

namespace App\Http\Controllers;

use App\Enums\InteractiveTopic;
use App\Support\InteractiveLabs;
use App\Support\PeriodicTable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * "Interaktiv mavzular": o'qituvchi va o'quvchi uchun umumiy animatsiyali mavzular.
 */
class InteractiveTopicController extends Controller
{
    public function index(Request $request): View
    {
        return view('interactive.index', [
            'layout' => $this->layoutFor($request),
            'topicsByScience' => collect(InteractiveTopic::cases())
                ->groupBy(fn (InteractiveTopic $topic): string => $topic->science())
                ->map(fn (Collection $topics): Collection => $topics->sortBy(fn (InteractiveTopic $topic): int => min($topic->grades()))->values()),
            'grades' => collect(InteractiveTopic::cases())->flatMap(fn (InteractiveTopic $topic): array => $topic->grades())->unique()->sort()->values(),
        ]);
    }

    public function show(Request $request, InteractiveTopic $topic): View
    {
        return view($topic->view(), [
            'layout' => $this->layoutFor($request),
            'topic' => $topic,
            ...$this->dataFor($topic),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function dataFor(InteractiveTopic $topic): array
    {
        return match ($topic) {
            InteractiveTopic::PeriodicTable => [
                'elements' => PeriodicTable::elements(),
                'categories' => PeriodicTable::categories(),
            ],
            default => ['lab' => InteractiveLabs::for($topic)],
        };
    }

    protected function layoutFor(Request $request): string
    {
        return $request->user()->hasRole('student') ? 'layouts.student' : 'layouts.teacher';
    }
}
