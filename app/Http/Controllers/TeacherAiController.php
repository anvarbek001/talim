<?php

namespace App\Http\Controllers;

use App\Contracts\AiClient;
use App\Exceptions\AiException;
use App\Models\Topic;
use App\Services\Ai\AiTestGenerator;
use App\Services\TopicService;
use App\Services\TopicTestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * O'qituvchi paneli → "SI bilan test tuzish" (sinov rejimi). SI tuzgan savollar
 * sessiyada turadi; o'qituvchi ularni tahrirlab, oddiy "Mavzu testi" sifatida saqlaydi.
 */
class TeacherAiController extends Controller
{
    /** Bepul limitni tejash uchun bitta o'qituvchiga soatiga ruxsat etilgan so'rovlar. */
    public const HOURLY_LIMIT = 20;

    public function __construct(
        protected AiTestGenerator $generator,
        protected AiClient $client,
        protected TopicService $topicService,
        protected TopicTestService $topicTestService,
    ) {}

    public function create(Request $request): View
    {
        abort_unless($request->user()->hasRole('teacher'), 403);

        return view('teacher.ai.test-generator', [
            'difficulties' => AiTestGenerator::DIFFICULTIES,
            'isConfigured' => $this->client->isConfigured(),
            'questions' => $this->editableQuestions(),
            'topics' => $this->topicService->all(),
        ]);
    }

    public function generate(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasRole('teacher'), 403);

        $validated = $request->validate([
            'subject' => ['nullable', 'string', 'max:100'],
            'topic_text' => ['required', 'string', 'min:10', 'max:15000'],
            'count' => ['required', 'integer', 'between:3,15'],
            'difficulty' => ['required', Rule::in(array_keys(AiTestGenerator::DIFFICULTIES))],
        ], [
            'topic_text.required' => 'Mavzu matnini kiriting.',
            'topic_text.min' => 'Mavzuni kengroq yozing (kamida 10 ta belgi).',
            'topic_text.max' => '15 000 ta belgidan oshmasin.',
            'count.between' => "Savollar soni 3 dan 15 gacha bo'lishi kerak.",
        ]);

        $limiterKey = 'ai-test-generator:'.$request->user()->id;

        if (RateLimiter::tooManyAttempts($limiterKey, self::HOURLY_LIMIT)) {
            $minutes = (int) ceil(RateLimiter::availableIn($limiterKey) / 60);

            return back()->withInput()->with('error', "Soatlik limit tugadi. {$minutes} daqiqadan so'ng qayta urinib ko'ring.");
        }

        RateLimiter::hit($limiterKey, 3600);

        try {
            $questions = $this->generator->generate(
                $validated['topic_text'],
                (int) $validated['count'],
                $validated['difficulty'],
                $validated['subject'] ?? null,
            );
        } catch (AiException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        // Flash emas: o'qituvchi saqlash formasida xato qilsa ham savollar yo'qolmasin.
        $request->session()->put('ai_questions', $questions);

        return back()->withInput()
            ->with('success', count($questions)." ta savol tayyor. Ko'rib chiqing va sifatini baholang.");
    }

    /**
     * Tahrirlangan savollarni o'qituvchining "Mavzu testi" sifatida saqlaydi.
     */
    public function save(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasRole('teacher'), 403);

        $validated = $request->validate([
            'topic_id' => ['required', 'integer', Rule::exists('topics', 'id')->where('user_id', $request->user()->id)],
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:180'],
            'questions' => ['required', 'array', 'min:1', 'max:50'],
            'questions.*.text' => ['required', 'string', 'min:3', 'max:2000'],
            'questions.*.options' => ['required', 'array', 'min:2', 'max:6'],
            'questions.*.options.*.text' => ['required', 'string', 'max:255'],
            'questions.*.correct' => ['required', 'integer', 'min:0'],
        ], [
            'topic_id.required' => 'Testni qaysi mavzuga biriktirishni tanlang.',
            'topic_id.exists' => 'Tanlangan mavzu topilmadi.',
            'title.required' => 'Test nomini kiriting.',
            'title.min' => "Test nomi kamida 3 ta belgidan iborat bo'lsin.",
            'duration_minutes.required' => 'Davomiylikni kiriting.',
            'questions.required' => 'Saqlash uchun kamida bitta savol qoldiring.',
            'questions.*.text.required' => "Savol matni bo'sh bo'lmasin.",
            'questions.*.options.*.text.required' => "Javob varianti bo'sh bo'lmasin.",
            'questions.*.correct.required' => "Har bir savolda to'g'ri javobni belgilang.",
        ]);

        $questions = array_values(array_map(fn (array $question) => [
            'text' => trim($question['text']),
            'options' => array_values(array_map(fn (array $option) => ['text' => trim($option['text'])], $question['options'])),
            'correct' => (int) $question['correct'],
        ], $validated['questions']));

        foreach ($questions as $index => $question) {
            if (! array_key_exists($question['correct'], $question['options'])) {
                return back()->withInput()->with('error', ($index + 1)."-savolda to'g'ri javob variantlar ichidan tanlanishi kerak.");
            }
        }

        $topic = Topic::query()->findOrFail($validated['topic_id']);

        $this->topicTestService->create([
            'science_id' => $topic->science_id,
            'grade_id' => $topic->grade_id,
            'section_id' => $topic->section_id,
            'topic_id' => $topic->id,
            'title' => $validated['title'],
            'description' => null,
            'duration_minutes' => (int) $validated['duration_minutes'],
            'questions' => $questions,
        ], $request->user()->id);

        $request->session()->forget('ai_questions');

        return redirect()->route('tests.index')
            ->with('success', count($questions).' ta savolli test saqlandi. Endi uni guruhlarga biriktirishingiz mumkin.');
    }

    /**
     * Ko'rsatish uchun savollar: saqlashda validatsiya xatosi bo'lsa — o'qituvchining
     * tahrirlari (old input), aks holda sessiyadagi SI natijasi.
     *
     * @return list<array{question: string, options: list<string>, correct_index: int, explanation: string}>
     */
    protected function editableQuestions(): array
    {
        $old = old('questions');

        if (is_array($old) && $old !== []) {
            return array_values(array_map(fn ($question) => [
                'question' => (string) ($question['text'] ?? ''),
                'options' => array_values(array_map(fn ($option) => (string) ($option['text'] ?? ''), (array) ($question['options'] ?? []))),
                'correct_index' => (int) ($question['correct'] ?? 0),
                'explanation' => '',
            ], $old));
        }

        return session('ai_questions', []);
    }
}
