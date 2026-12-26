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
        $topics = $science->topics();

        return view('interactive.science', [
            'layout' => $this->layoutFor($request),
            'science' => $science,
            'featured' => $science->featuredTopic(),
            'topics' => array_filter($topics, fn (InteractiveTopic $topic): bool => $topic !== $science->featuredTopic()),
            'grades' => collect($topics)->flatMap(fn (InteractiveTopic $topic): array => $topic->grades())->unique()->sort()->values(),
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
