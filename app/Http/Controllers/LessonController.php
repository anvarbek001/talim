<?php

namespace App\Http\Controllers;

use App\Http\Requests\LessonRequest;
use App\Models\Lesson;
use App\Models\Topic;
use App\Services\LessonService;
use App\Services\ReferenceDataService;
use App\Services\SectionService;
use App\Services\TopicService;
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

        return redirect()->route('lesson')->with('success', 'Video dars muvaffaqiyatli joylandi');
    }

    public function myLessons(Request $request)
    {
        $lessons = $this->lessonServ->myLessons(Auth::id(), [
            'q' => trim((string) $request->query('q', '')),
        ]);

        $topics = Topic::with(['section', 'science', 'grade'])
            ->where('user_id', Auth::id())
            ->orderBy('section_id')
            ->orderBy('id')
            ->get();

        return view('lessons.mine', compact('lessons', 'topics'));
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
        ], [
            'title.required' => 'Dars nomini kiriting.',
            'title.min' => "Dars nomi kamida 3 ta belgidan iborat bo'lsin.",
            'topic_id.required' => 'Mavzuni tanlang.',
            'topic_id.exists' => 'Tanlangan mavzu topilmadi.',
        ]);

        $this->lessonServ->updateTeacherLesson($lesson, $data, Topic::findOrFail($data['topic_id']));

        return redirect()->route('lessons.mine', $request->only('q'))->with('success', 'Video dars yangilandi');
    }
}
