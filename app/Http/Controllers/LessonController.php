<?php

namespace App\Http\Controllers;

use App\Http\Requests\LessonRequest;
use App\Models\Lesson;
use App\Models\Topic;
use App\Services\LessonService;
use App\Services\ReferenceDataService;
use App\Services\SectionService;
use App\Services\TopicService;
use App\Support\Youtube;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class LessonController extends Controller
{
    public function __construct(
        protected SectionService $sectionServ,
        protected TopicService $serviceTopic,
        protected LessonService $lessonServ,
        protected ReferenceDataService $referenceDataServ,
    ) {}

    public static function middleware(): array
    {
        return [
            'auth',
        ];
    }

    public function index()
    {
        $sciences = $this->referenceDataServ->sciences();
        $grades = $this->referenceDataServ->grades();
        $sections = $this->sectionServ->all();
        $topics = $this->serviceTopic->all();

        return view('lessons.index', compact('sciences', 'grades', 'sections', 'topics'));
    }

    public function store(LessonRequest $request)
    {
        $validated = $request->validated();
        $this->lessonServ->createLesson($validated, Auth::id());

        return redirect()->route('lesson')->with('success', __('Video dars muvaffaqiyatli joylandi'));
    }

    public function myLessons(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $sectionTabs = $this->lessonServ->lessonSectionTabs(Auth::id());

        // Darslar ko'p bo'lsa sahifa sekinlashmasligi uchun standart holatda faqat birinchi
        // bo'lim ochiladi; boshqa bo'lim — tabi bosilganda, hammasi — "Hammasi" bosilganda.
        // Qidiruvda (bo'lim tanlanmagan bo'lsa) barcha bo'limlardan izlanadi.
        $requested = $request->query('section');
        $activeSection = match (true) {
            $requested === 'all' => 'all',
            $requested !== null && $sectionTabs->contains('id', (int) $requested) => (int) $requested,
            $q !== '' || $sectionTabs->isEmpty() => 'all',
            default => $sectionTabs->first()['id'],
        };

        $filters = ['q' => $q];
        if ($activeSection !== 'all') {
            $filters['section_id'] = $activeSection;
        }

        $lessons = $this->lessonServ->myLessons(Auth::id(), $filters);

        $topics = Topic::with(['section', 'science', 'grade'])
            ->where('user_id', Auth::id())
            ->orderBy('section_id')
            ->orderBy('id')
            ->get();

        return view('lessons.mine', compact('lessons', 'topics', 'sectionTabs', 'activeSection'));
    }

    /**
     * O'qituvchi o'z video darsining nomi, tavsifi va mavzusini tahrirlaydi.
     * Mavzu almashsa, fan, sinf va bo'lim ham yangi mavzudan olinadi.
     */
    public function update(Request $request, Lesson $lesson): RedirectResponse
    {
        abort_unless($lesson->user_id === Auth::id(), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'topic_id' => ['required', 'integer', Rule::exists('topics', 'id')->where('user_id', Auth::id())],
            'videos' => ['nullable', 'array', 'max:20'],
            'videos.*.id' => ['nullable', 'integer'],
            'videos.*.title' => ['nullable', 'string', 'max:255'],
            'videos.*.url' => ['nullable', 'string', 'max:500', function ($attribute, $value, $fail) {
                if (filled($value) && ! Youtube::extractVideoId($value)) {
                    $fail("Havola to'g'ri YouTube video havolasi bo'lishi kerak.");
                }
            }],
            'remove_videos' => ['nullable', 'array'],
            'remove_videos.*' => ['integer'],
        ], [
            'title.required' => 'Dars nomini kiriting.',
            'title.min' => "Dars nomi kamida 3 ta belgidan iborat bo'lsin.",
            'topic_id.required' => 'Mavzuni tanlang.',
            'topic_id.exists' => 'Tanlangan mavzu topilmadi.',
        ]);

        $this->lessonServ->updateTeacherLesson($lesson, $data, Topic::findOrFail($data['topic_id']));

        return redirect()->route('lessons.mine', array_filter($request->only('q', 'section'), fn ($value) => $value !== null && $value !== ''))
            ->with('success', __('Video dars yangilandi'));
    }
}
