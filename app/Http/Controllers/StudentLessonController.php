<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Science;
use App\Models\User;
use App\Services\ContentProtection;
use App\Services\PurchaseService;
use App\Services\SearchService;
use App\Services\StudentLessonService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Auth;

class StudentLessonController extends Controller implements HasMiddleware
{
    public function __construct(
        protected StudentLessonService $lessonServ,
        protected PurchaseService $purchaseServ,
        protected ContentProtection $protection,
        protected SearchService $searchServ,
    ) {}

    public static function middleware(): array
    {
        return ['auth'];
    }

    public function index(Request $request)
    {
        $showSaved = $request->boolean('saved');

        if ($showSaved) {
            $lessons = $this->lessonServ->saved(Auth::id());
            $savedIds = $this->lessonServ->savedIds(Auth::id());
            $freePreviewIds = $this->lessonServ->freePreviewIds($lessons);

            return view('student.lessons.saved', compact('lessons', 'savedIds', 'freePreviewIds'));
        }

        $q = trim((string) $request->query('q', ''));

        $sciences = $this->lessonServ->sciencesWithLessons()
            ->when($q !== '', fn ($items) => $this->searchServ->filter($items, $q, fn (Science $science): string => $science->title))
            ->values();

        return view('student.lessons.index', compact('sciences'));
    }

    public function teachers(Science $science)
    {
        $teachers = $this->lessonServ->teachersForScience($science);

        $subscribedTeacherIds = $teachers
            ->filter(fn (User $teacher) => $this->purchaseServ->hasActiveTeacherSubscription(Auth::user(), $teacher->id))
            ->pluck('id')
            ->all();

        return view('student.lessons.teachers', compact('science', 'teachers', 'subscribedTeacherIds'));
    }

    public function byTeacher(Request $request, Science $science, User $teacher)
    {
        $q = trim((string) $request->query('q', ''));

        $lessons = $this->lessonServ->lessonsByTeacherAndScience($science, $teacher, $q);
        $savedIds = $this->lessonServ->savedIds(Auth::id());
        $freePreviewIds = $this->lessonServ->freePreviewIds($lessons);
        $grouped = $lessons->groupBy(fn (Lesson $lesson) => $lesson->grade->title ?? '—');

        return view('student.lessons.by-teacher', compact('science', 'teacher', 'grouped', 'savedIds', 'freePreviewIds'));
    }

    public function show(Lesson $lesson)
    {
        $lesson = $this->lessonServ->find($lesson->id);

        if (! $lesson->isFreePreview() && ! $this->purchaseServ->hasAccess(Auth::user(), $lesson->section)) {
            return view('student.partials.locked', [
                'purchasable' => $lesson->section,
                'type' => 'section',
                'id' => $lesson->section_id,
                'itemTitle' => $lesson->title,
                'contentLabel' => 'Dars',
                'lockDesc' => "Bu darsni ko'rish uchun bo'limni sotib olish kerak. Har bir fandan dastlabki "
                    .Lesson::FREE_PREVIEW_COUNT.' ta dars — tekin.',
                'backUrl' => url()->previous(),
            ]);
        }

        $related = $this->lessonServ->related($lesson);
        $isSaved = $this->lessonServ->isSaved(Auth::id(), $lesson->id);

        $isProtected = $this->protection->isLessonProtectedFor(Auth::user(), $lesson);

        return response()
            ->view('student.lessons.show', [
                'lesson' => $lesson,
                'related' => $related,
                'isSaved' => $isSaved,
                'isProtected' => $isProtected,
                'watermark' => $isProtected ? $this->protection->watermarkFor(Auth::user()) : null,
            ])
            ->withHeaders($isProtected ? $this->protection->responseHeaders() : []);
    }

    public function toggleSave(Lesson $lesson)
    {
        $nowSaved = $this->lessonServ->toggleSave(Auth::user(), $lesson);

        return back()->with('success', $nowSaved ? 'Dars saqlandi' : 'Dars saqlanganlardan olib tashlandi');
    }
}
