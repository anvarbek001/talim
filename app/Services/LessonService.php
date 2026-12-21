<?php

namespace App\Services;

use App\Jobs\UploadLessonVideoToYoutube;
use App\Models\Lesson;
use App\Models\LessonFile;
use App\Models\Section;
use App\Models\Topic;
use App\Repositories\Contracts\LessonRepositoryInterface;
use App\Support\Youtube;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LessonService
{
    public function __construct(
        protected LessonRepositoryInterface $lessonRepo,
    ) {}

    /**
     * @param  array{q?: string}  $filters
     */
    /**
     * "Mening darslarim" tepasidagi bo'lim tugmalari: darsi bor bo'limlar
     * (sinf → bo'lim tartibida) va har biridagi darslar soni. Bo'limsiz
     * darslar bo'lsa, ular oxirida section_id = 0 bilan beriladi.
     *
     * @return \Illuminate\Support\Collection<int, array{id: int, title: string, science: string|null, grade: string|null, count: int}>
     */
    public function lessonSectionTabs(int $userId): \Illuminate\Support\Collection
    {
        $counts = Lesson::where('user_id', $userId)
            ->selectRaw('section_id, count(*) as lessons_count')
            ->groupBy('section_id')
            ->pluck('lessons_count', 'section_id');

        $tabs = Section::with(['science', 'grade'])
            ->whereIn('id', $counts->keys()->filter())
            ->orderBy('grade_id')
            ->orderBy('id')
            ->get()
            ->map(fn ($section) => [
                'id' => $section->id,
                'title' => $section->title,
                'science' => $section->science?->title,
                'grade' => $section->grade?->badgeTitle(),
                'count' => (int) $counts[$section->id],
            ]);

        $withoutSection = (int) ($counts[''] ?? 0);
        if ($withoutSection > 0) {
            $tabs->push(['id' => 0, 'title' => "Bo'limsiz", 'science' => null, 'grade' => null, 'count' => $withoutSection]);
        }

        return $tabs->values();
    }

    /**
     * @param  array{q?: string, section_id?: int}  $filters
     */
    public function myLessons(int $userId, array $filters = []): Collection
    {
        return $this->lessonRepo->forUser($userId, $filters);
    }

    /**
     * @param  array{q?: string, teacher_id?: int, science_id?: int}  $filters
     */
    public function all(array $filters = []): LengthAwarePaginator
    {
        return $this->lessonRepo->all($filters);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateLesson(Lesson $lesson, array $data): Lesson
    {
        return $this->lessonRepo->update($lesson, [
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
        ]);
    }

    /**
     * O'qituvchi darsini tahrirlaydi: nom, tavsif, mavzu va videolar.
     *  - videos[]: id bo'lsa — mavjud video nomi/havolasi yangilanadi (havola
     *    bo'sh qolsa, video o'zgarmaydi, fonda yuklanayotgani ham davom etadi);
     *    id bo'lmasa va havola bo'lsa — yangi YouTube video qo'shiladi.
     *  - remove_videos[]: shu darsning olib tashlanadigan videolari.
     *
     * @param  array{title: string, description?: string|null, videos?: array<int, array{id?: int|null, title?: string|null, url?: string|null}>, remove_videos?: array<int, int>}  $data
     */
    public function updateTeacherLesson(Lesson $lesson, array $data, Topic $topic): Lesson
    {
        return DB::transaction(function () use ($lesson, $data, $topic) {
            $this->lessonRepo->update($lesson, [
                'title' => $data['title'],
                'description' => $data['description'] ?? '',
                'topic_id' => $topic->id,
                'section_id' => $topic->section_id,
                'science_id' => $topic->science_id,
                'grade_id' => $topic->grade_id,
            ]);

            $videos = $lesson->lessonfiles()->where('type', 'youtube')->get()->keyBy('id');
            $removeIds = collect($data['remove_videos'] ?? [])->map(fn ($id) => (int) $id);

            foreach ($videos->only($removeIds->all()) as $video) {
                $this->deleteVideoFile($video);
            }

            foreach ($data['videos'] ?? [] as $index => $row) {
                $title = trim((string) ($row['title'] ?? ''));
                $url = trim((string) ($row['url'] ?? ''));
                $youtubeId = $url !== '' ? Youtube::extractVideoId($url) : null;
                $video = isset($row['id']) ? $videos->get((int) $row['id']) : null;

                // Boshqa darsga tegishli (yoki mavjud bo'lmagan) video id — e'tiborsiz.
                if (isset($row['id']) && ! $video) {
                    continue;
                }

                if ($video) {
                    if ($removeIds->contains($video->id)) {
                        continue;
                    }

                    $attributes = ['title' => $title ?: $video->title];

                    if ($youtubeId && $youtubeId !== $video->youtube_id) {
                        if ($video->isPending() && $video->lesson_file) {
                            Storage::disk('local')->delete($video->lesson_file);
                        }
                        $attributes += ['youtube_id' => $youtubeId, 'lesson_file' => '', 'status' => 'ready'];
                    }

                    $video->update($attributes);
                } elseif ($youtubeId) {
                    $lesson->lessonfiles()->create([
                        'title' => $title ?: $lesson->title.' — '.($index + 1).'-video',
                        'type' => 'youtube',
                        'youtube_id' => $youtubeId,
                        'lesson_file' => '',
                        'status' => 'ready',
                    ]);
                }
            }

            return $lesson->refresh();
        });
    }

    protected function deleteVideoFile(LessonFile $video): void
    {
        if ($video->isPending() && $video->lesson_file) {
            Storage::disk('local')->delete($video->lesson_file);
        }

        $video->delete();
    }

    public function deleteLesson(Lesson $lesson): bool
    {
        return DB::transaction(function () use ($lesson) {
            foreach ($lesson->lessonfiles as $file) {
                // Kitob/qo'llanma faylning o'zi ham, video uchun vaqtinchalik
                // fayl ham — ikkalasi ham "local" (shaxsiy) diskda saqlanadi,
                // hech qachon ochiq "public" diskka chiqarilmaydi.
                if (($file->type === 'file' || ($file->isVideo() && $file->isPending())) && $file->lesson_file) {
                    Storage::disk('local')->delete($file->lesson_file);
                }
            }

            return $this->lessonRepo->delete($lesson);
        });
    }

    public function createLesson(array $validated, int $userId): Lesson
    {
        $topic = Topic::findOrFail($validated['topic_id']);

        return DB::transaction(function () use ($validated, $userId, $topic) {
            $lesson = $this->lessonRepo->create([
                'user_id' => $userId,
                'science_id' => $topic->science_id,
                'grade_id' => $topic->grade_id,
                'section_id' => $topic->section_id,
                'topic_id' => $topic->id,
                'title' => $topic->title,
                'description' => $topic->description ?? '',
            ]);

            // Bitta mavzuga bir nechta nomlangan video biriktirish mumkin —
            // har bir video qatori "fayl yuklash" yoki tayyor "YouTube havola"
            // rejimida bo'lishi mumkin, shu tufayli uchala massiv (video_titles,
            // videos, video_urls) indeks bo'yicha birgalikda ko'rib chiqiladi.
            $titles = $validated['video_titles'] ?? [];
            $files = $validated['videos'] ?? [];
            $urls = $validated['video_urls'] ?? [];
            $rowCount = max(count($titles), count($files), count($urls));

            for ($index = 0; $index < $rowCount; $index++) {
                $title = trim((string) ($titles[$index] ?? '')) ?: ($lesson->title.' — '.($index + 1).'-video');
                $file = $files[$index] ?? null;
                $url = trim((string) ($urls[$index] ?? ''));

                if ($file instanceof UploadedFile && $file->isValid()) {
                    // Video — diskka vaqtincha saqlab, YouTube'ga yuklashni
                    // fon jarayoniga (queue) topshiramiz — so'rovni bloklamaslik uchun
                    $tempPath = $file->store("lessons/{$lesson->id}/pending", 'local');
                    $lessonFile = $lesson->lessonfiles()->create([
                        'title' => $title,
                        'type' => 'youtube',
                        'youtube_id' => null,
                        'lesson_file' => $tempPath,
                        'status' => 'pending',
                    ]);
                    UploadLessonVideoToYoutube::dispatch($lessonFile->id)->afterCommit();
                } elseif ($url !== '') {
                    // Tayyor YouTube havolasi — qayta yuklamasdan, video ID'sini
                    // havoladan ajratib olib to'g'ridan-to'g'ri "ready" sifatida saqlaymiz.
                    $youtubeId = Youtube::extractVideoId($url);

                    if ($youtubeId) {
                        $lesson->lessonfiles()->create([
                            'title' => $title,
                            'type' => 'youtube',
                            'youtube_id' => $youtubeId,
                            'lesson_file' => '',
                            'status' => 'ready',
                        ]);
                    }
                }
            }

            foreach ($validated['lesson_files'] ?? [] as $file) {
                // Kitob/qo'llanma — shaxsiy ("local") diskka saqlaymiz va faqat
                // LessonFileController::stream orqali ko'rsatamiz, hech qachon
                // ochiq havola bilan yuklab olib bo'lmasin (Book fayllari kabi).
                $path = $file->store("lessons/{$lesson->id}", 'local');
                $lesson->lessonfiles()->create([
                    'type' => 'file',
                    'lesson_file' => $path,
                ]);
            }

            return $lesson;
        });
    }
}
