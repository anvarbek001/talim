<?php

namespace App\Http\Controllers;

use App\Enums\InteractiveTopic;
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
            'topics' => InteractiveTopic::cases(),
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
        };
    }

    protected function layoutFor(Request $request): string
    {
        return $request->user()->hasRole('student') ? 'layouts.student' : 'layouts.teacher';
    }
}
