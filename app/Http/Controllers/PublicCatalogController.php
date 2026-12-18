<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\User;
use App\Services\PublicCatalogService;
use App\Support\Localized;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Ochiq (ro'yxatdan o'tmasdan ko'rinadigan) sahifalar: fanlar katalogi,
 * fan, o'qituvchi va dars sahifalari. Qidiruv tizimlari trafigi shu
 * sahifalarga keladi.
 */
class PublicCatalogController extends Controller
{
    public function __construct(protected PublicCatalogService $catalog) {}

    public function index(Request $request): View
    {
        $query = $request->query('q');
        $searchTerm = is_string($query) ? Str::limit(trim($query), 80, '') : '';

        return view('catalog.index', $this->catalog->sciences() + [
            'teachers' => $this->catalog->publicTeachers()->take(12),
            'searchTerm' => $searchTerm,
            'results' => $searchTerm !== '' ? $this->catalog->search($searchTerm) : null,
        ]);
    }

    public function science(string $slug): View
    {
        $science = $this->catalog->findScienceBySlug($slug);
        abort_unless($science, 404);

        return view('catalog.science', $this->catalog->sciencePage($science));
    }

    public function teacher(string $teacher): View|RedirectResponse
    {
        $user = User::find((int) $teacher);
        abort_unless($user && $this->catalog->isPublicTeacher($user), 404);

        if ($teacher !== $user->publicSlug()) {
            return redirect(Localized::route('catalog.teacher', $user->publicSlug()), 301);
        }

        return view('catalog.teacher', $this->catalog->teacherPage($user));
    }

    public function lesson(string $lesson): View|RedirectResponse
    {
        abort_unless($this->catalog->lessonsEnabled(), 404);

        $model = Lesson::with(['science', 'grade', 'section', 'topic', 'user', 'lessonfiles'])->find((int) $lesson);
        abort_unless($model && $model->science, 404);

        if ($lesson !== $model->publicSlug()) {
            return redirect(Localized::route('catalog.lesson', $model->publicSlug()), 301);
        }

        $isFree = $this->catalog->isFreeLesson($model);
        $sectionLessons = $model->section_id
            ? Lesson::query()->where('section_id', $model->section_id)->with('topic:id,title')->orderBy('topic_id')->orderBy('id')->get(['id', 'title', 'topic_id', 'science_id'])
            : collect([$model]);

        return view('catalog.lesson', [
            'lesson' => $model,
            'isFree' => $isFree,
            'video' => $model->lessonfiles->first(fn ($file) => $file->isVideo() && $file->status === 'ready' && $file->embedUrl()),
            'sectionLessons' => $sectionLessons,
            'freeLessonIds' => $this->catalog->freeLessonIds($model->science_id),
        ]);
    }
}
