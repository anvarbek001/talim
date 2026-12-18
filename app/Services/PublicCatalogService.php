<?php

namespace App\Services;

use App\Models\Lesson;
use App\Models\Science;
use App\Models\Section;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

/**
 * Ro'yxatdan o'tmagan mehmonlar va qidiruv tizimlari uchun ochiq katalog:
 * fanlar, o'qituvchilar va darslar. Ma'lumotlar qisqa muddat keshda turadi
 * (qidiruv robotlari sahifalarni tez-tez ochadi).
 *
 * Bepul dars — mavjud qoida bo'yicha (Lesson::isFreePreview): fandagi
 * dastlabki Lesson::FREE_PREVIEW_COUNT ta dars, yoki narxi 0 bo'lgan
 * bo'limdagi dars. Qolganlari faqat sotib olingach ko'rinadi.
 */
class PublicCatalogService
{
    public const CACHE_MINUTES = 15;

    public function lessonsEnabled(): bool
    {
        return (bool) config('features.lessons_enabled');
    }

    /**
     * Barcha fanlar: kontenti borlari (dars yoki bo'lim) birinchi, qolganlari
     * "Tez kunda" sifatida.
     *
     * @return array{active: Collection<int, Science>, upcoming: Collection<int, Science>}
     */
    public function sciences(): array
    {
        $sciences = Cache::remember('catalog:sciences', now()->addMinutes(self::CACHE_MINUTES), function (): Collection {
            return Science::query()
                ->withCount(['lessons', 'sections'])
                ->orderBy('title')
                ->get();
        });

        $hasContent = fn (Science $science): bool => $science->sections_count > 0
            || ($this->lessonsEnabled() && $science->lessons_count > 0);

        return [
            'active' => $sciences->filter($hasContent)->sortByDesc('lessons_count')->values(),
            'upcoming' => $sciences->reject($hasContent)->values(),
        ];
    }

    public function findScienceBySlug(string $slug): ?Science
    {
        return Science::query()->get()->first(fn (Science $science) => $science->slug() === $slug);
    }

    /**
     * Fan sahifasi: bo'limlar (sinf bo'yicha), ularning darslari (bepul
     * belgisi bilan) va shu fandan dars beradigan o'qituvchilar.
     *
     * @return array{science: Science, sections: Collection<int, Section>, lessonsBySection: Collection<int|string, Collection<int, Lesson>>, freeLessonIds: list<int>, teachers: Collection<int, User>}
     */
    public function sciencePage(Science $science): array
    {
        return Cache::remember("catalog:science:{$science->id}", now()->addMinutes(self::CACHE_MINUTES), function () use ($science): array {
            $sections = Section::query()
                ->where('science_id', $science->id)
                ->with(['grade', 'user'])
                ->withCount(['lessons', 'topics'])
                ->orderBy('grade_id')
                ->orderBy('id')
                ->get();

            $lessons = $this->lessonsEnabled()
                ? Lesson::query()
                    ->where('science_id', $science->id)
                    ->with(['section:id,title,price', 'topic:id,title', 'user:id,name'])
                    ->orderBy('section_id')
                    ->orderByRaw('lessons.topic_id is null')
                    ->orderBy('topic_id')
                    ->orderBy('id')
                    ->get()
                : collect();

            $teacherIds = $sections->pluck('user_id')->merge($lessons->pluck('user_id'))->unique()->values();

            return [
                'science' => $science,
                'sections' => $sections,
                'lessonsBySection' => $lessons->groupBy(fn (Lesson $lesson) => $lesson->section_id ?? 0),
                'freeLessonIds' => $this->freeLessonIds($science->id),
                'teachers' => $this->publicTeachers()->whereIn('id', $teacherIds)->values(),
            ];
        });
    }

    /**
     * O'qituvchi sahifasi: fanlari, bo'limlari, bepul darslari va statistikasi.
     *
     * @return array{teacher: User, sciences: Collection<int, Science>, sections: Collection<int, Section>, freeLessons: Collection<int, Lesson>, lessonsCount: int, studentsCount: int}
     */
    public function teacherPage(User $teacher): array
    {
        return Cache::remember("catalog:teacher:{$teacher->id}", now()->addMinutes(self::CACHE_MINUTES), function () use ($teacher): array {
            $sections = Section::query()
                ->where('user_id', $teacher->id)
                ->with(['science', 'grade'])
                ->withCount(['lessons', 'topics'])
                ->orderBy('science_id')
                ->orderBy('grade_id')
                ->orderBy('id')
                ->get();

            $lessons = $this->lessonsEnabled()
                ? Lesson::query()->where('user_id', $teacher->id)->with(['science', 'section:id,title,price', 'topic:id,title'])->orderBy('id')->get()
                : collect();

            $freeIds = $lessons->pluck('science_id')->unique()
                ->flatMap(fn (int $scienceId) => $this->freeLessonIds($scienceId))
                ->all();

            return [
                'teacher' => $teacher,
                'sciences' => $sections->pluck('science')->merge($lessons->pluck('science'))->filter()->unique('id')->values(),
                'sections' => $sections,
                'freeLessons' => $lessons->filter(fn (Lesson $lesson) => in_array($lesson->id, $freeIds, true))->values(),
                'lessonsCount' => $lessons->count(),
                'studentsCount' => app(TeacherStudentService::class)->studentsForTeacher($teacher->id)->count(),
            ];
        });
    }

    /**
     * Katalog qidiruvi: ochiq sahifasi bor fanlar, o'qituvchilar va darslar.
     *
     * @return array{sciences: Collection<int, Science>, teachers: Collection<int, User>, lessons: Collection<int, Lesson>}
     */
    public function search(string $term): array
    {
        $matches = fn (?string $value): bool => mb_stripos((string) $value, $term) !== false;

        return [
            'sciences' => $this->sciences()['active']->filter(fn (Science $science): bool => $matches($science->title))->values(),
            'teachers' => $this->publicTeachers()->filter(fn (User $teacher): bool => $matches($teacher->name))->take(12)->values(),
            'lessons' => $this->lessonsEnabled()
                ? Lesson::query()
                    ->whereHas('science')
                    ->where('title', 'like', '%'.addcslashes($term, '%_\\').'%')
                    ->with('science:id,title')
                    ->latest('id')
                    ->limit(24)
                    ->get(['id', 'title', 'science_id'])
                : collect(),
        ];
    }

    /**
     * Ochiq sahifasi bor o'qituvchilar: o'qituvchi roli bor va kamida bitta
     * bo'lim yoki dars joylagan.
     *
     * @return Collection<int, User>
     */
    public function publicTeachers(): Collection
    {
        return Cache::remember('catalog:teachers', now()->addMinutes(self::CACHE_MINUTES), function (): Collection {
            if (! Schema::hasTable('roles') || ! Role::where('name', 'teacher')->exists()) {
                return collect();
            }

            return User::role('teacher')
                ->whereNull('university_id')
                ->where(fn ($query) => $query->whereHas('sections')->orWhereHas('lessons'))
                ->withCount(['lessons', 'sections'])
                ->orderByDesc('lessons_count')
                ->get(['id', 'name', 'avatar', 'subscription_price']);
        });
    }

    public function isPublicTeacher(User $user): bool
    {
        return $this->publicTeachers()->contains('id', $user->id);
    }

    public function isFreeLesson(Lesson $lesson): bool
    {
        return in_array($lesson->id, $this->freeLessonIds($lesson->science_id), true);
    }

    /**
     * Fan bo'yicha bepul darslar: dastlabki FREE_PREVIEW_COUNT ta dars
     * (Lesson::isFreePreview bilan bir xil tartibda) va narxi 0 bo'lgan
     * bo'limlardagi darslar. Har dars uchun alohida so'rov yubormaslik
     * uchun bir martada hisoblanadi.
     *
     * @return list<int>
     */
    public function freeLessonIds(int $scienceId): array
    {
        return Cache::remember("catalog:free-lessons:{$scienceId}", now()->addMinutes(self::CACHE_MINUTES), function () use ($scienceId): array {
            $previewIds = Lesson::query()
                ->where('science_id', $scienceId)
                ->orderBy('created_at')
                ->orderBy('id')
                ->limit(Lesson::FREE_PREVIEW_COUNT)
                ->pluck('id');

            $freeSectionLessonIds = Lesson::query()
                ->where('science_id', $scienceId)
                ->whereHas('section', fn ($query) => $query->where('price', '<=', 0))
                ->pluck('id');

            return $previewIds->merge($freeSectionLessonIds)->unique()->map(fn ($id) => (int) $id)->values()->all();
        });
    }
}
