<?php

namespace App\Http\Controllers;

use App\Exceptions\AiException;
use App\Models\Grade;
use App\Models\Science;
use App\Models\Section;
use App\Services\Ai\AiCurriculumGenerator;
use App\Services\Ai\AiUsageLimiter;
use App\Services\ReferenceDataService;
use App\Services\SectionService;
use App\Services\TopicService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * O'qituvchi paneli → "SI bilan bo'lim va mavzular": SI fan/sinf bo'yicha bo'limlar
 * va mavzular rejasini tuzadi (yoki mavjud bo'limga yangi mavzular taklif qiladi),
 * o'qituvchi tahrirlab saqlaydi.
 */
class TeacherAiCurriculumController extends Controller
{
    public const HOURLY_LIMIT = 20;

    protected const SESSION_KEY = 'ai_curriculum';

    public function __construct(
        protected AiCurriculumGenerator $generator,
        protected AiUsageLimiter $limiter,
        protected ReferenceDataService $referenceData,
        protected SectionService $sectionService,
        protected TopicService $topicService,
    ) {}

    public function create(Request $request): View
    {
        abort_unless($request->user()->hasRole('teacher'), 403);

        return view('teacher.ai.curriculum', [
            'sciences' => $this->referenceData->sciences(),
            'grades' => $this->referenceData->grades(),
            'mySections' => Section::query()->where('user_id', $request->user()->id)->with(['science', 'grade'])->latest()->get(),
            'plan' => $request->session()->get(self::SESSION_KEY),
        ]);
    }

    public function generate(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasRole('teacher'), 403);

        $validated = $request->validate([
            'mode' => ['required', Rule::in(['new', 'existing'])],
            'science_id' => ['required_if:mode,new', 'nullable', 'integer', 'exists:sciences,id'],
            'grade_id' => ['required_if:mode,new', 'nullable', 'integer', 'exists:grades,id'],
            'section_id' => ['required_if:mode,existing', 'nullable', 'integer', Rule::exists('sections', 'id')->where('user_id', $request->user()->id)],
            'sections_count' => ['required_if:mode,new', 'nullable', 'integer', 'between:1,8'],
            'topics_count' => ['required', 'integer', 'between:2,12'],
            'note' => ['nullable', 'string', 'max:1000'],
        ], [
            'science_id.required_if' => 'Fanni tanlang.',
            'grade_id.required_if' => 'Sinfni tanlang.',
            'section_id.required_if' => "Mavzular qo'shiladigan bo'limni tanlang.",
            'section_id.exists' => "Tanlangan bo'lim topilmadi.",
            'sections_count.between' => "Bo'limlar soni 1 dan 8 gacha bo'lishi kerak.",
            'topics_count.between' => "Mavzular soni 2 dan 12 gacha bo'lishi kerak.",
        ]);

        $section = $validated['mode'] === 'existing'
            ? Section::query()->with('topics')->findOrFail($validated['section_id'])
            : null;

        $science = Science::query()->findOrFail($section?->science_id ?? $validated['science_id']);
        $grade = Grade::query()->findOrFail($section?->grade_id ?? $validated['grade_id']);

        try {
            $this->limiter->hit('curriculum', $request->user()->id, self::HOURLY_LIMIT);

            $sections = $this->generator->generate(
                $science->title,
                $grade->title,
                (int) ($validated['sections_count'] ?? 1),
                (int) $validated['topics_count'],
                $validated['note'] ?? null,
                $section?->title,
                $section ? $section->topics->pluck('title')->all() : [],
            );
        } catch (AiException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $request->session()->put(self::SESSION_KEY, [
            'science_id' => $science->id,
            'grade_id' => $grade->id,
            'science' => $science->title,
            'grade' => $grade->title,
            'section_id' => $section?->id,
            'sections' => $sections,
        ]);

        $topicsCount = array_sum(array_map(fn (array $item) => count($item['topics']), $sections));

        return back()->withInput()->with('success', $section
            ? "{$topicsCount} ta mavzu taklif qilindi. Ko'rib chiqing va saqlang."
            : count($sections)." ta bo'lim va {$topicsCount} ta mavzu tayyor. Ko'rib chiqing va saqlang.");
    }

    public function save(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasRole('teacher'), 403);

        $plan = $request->session()->get(self::SESSION_KEY);

        if (! is_array($plan)) {
            return redirect()->route('teacher-ai.curriculum.create')->with('error', 'Avval SI bilan reja tuzing.');
        }

        $existingSectionId = $plan['section_id'] ?? null;

        $validated = $request->validate([
            'sections' => ['required', 'array', 'min:1', 'max:10'],
            'sections.*.title' => [$existingSectionId ? 'nullable' : 'required', 'string', 'min:3', 'max:255'],
            'sections.*.description' => ['nullable', 'string', 'max:2000'],
            'sections.*.topics' => ['required', 'array', 'min:1', 'max:15'],
            'sections.*.topics.*.title' => ['required', 'string', 'min:3', 'max:255'],
            'sections.*.topics.*.description' => ['nullable', 'string', 'max:2000'],
        ], [
            'sections.required' => "Saqlash uchun kamida bitta bo'lim qoldiring.",
            'sections.*.title.required' => "Bo'lim nomi bo'sh bo'lmasin.",
            'sections.*.topics.required' => "Har bir bo'limda kamida bitta mavzu bo'lsin.",
            'sections.*.topics.*.title.required' => "Mavzu nomi bo'sh bo'lmasin.",
            'sections.*.topics.*.title.min' => 'Mavzu nomi kamida 3 ta belgidan iborat bo\'lsin.',
        ]);

        $existingSection = $existingSectionId
            ? Section::query()->where('user_id', $request->user()->id)->findOrFail($existingSectionId)
            : null;

        $base = ['science_id' => $plan['science_id'], 'grade_id' => $plan['grade_id']];
        $sectionsCreated = 0;
        $topicsCreated = 0;

        DB::transaction(function () use ($validated, $existingSection, $base, &$sectionsCreated, &$topicsCreated) {
            foreach ($validated['sections'] as $sectionData) {
                $section = $existingSection ?? $this->sectionService->create($base + [
                    'section_title' => trim($sectionData['title']),
                    'section_description' => $sectionData['description'] ?? null,
                    'price' => 0,
                ]);

                if (! $existingSection) {
                    $sectionsCreated++;
                }

                foreach ($sectionData['topics'] as $topicData) {
                    $this->topicService->create($base + [
                        'topic_title' => trim($topicData['title']),
                        'topic_description' => $topicData['description'] ?? null,
                    ], $section->id);
                    $topicsCreated++;
                }
            }
        });

        $request->session()->forget(self::SESSION_KEY);

        return redirect()->route('topics.index')->with('success', $existingSection
            ? "\"{$existingSection->title}\" bo'limiga {$topicsCreated} ta mavzu qo'shildi."
            : "{$sectionsCreated} ta bo'lim va {$topicsCreated} ta mavzu saqlandi. Narxni bo'limlar ro'yxatidan belgilashingiz mumkin.");
    }

    public function discard(Request $request): RedirectResponse
    {
        $request->session()->forget(self::SESSION_KEY);

        return redirect()->route('teacher-ai.curriculum.create');
    }
}
