<?php

namespace App\Services;

use App\Models\Topic;
use App\Models\TopicTest;
use App\Models\User;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Savollar bazasi: o'qituvchilar mavzu testlarini ochiq qiladi, boshqalar esa
 * ularni o'z mavzusiga nusxa qilib oladi (savollar, variantlar va rasmlar bilan).
 */
class QuestionBankService
{
    public const PER_PAGE = 20;

    /**
     * @param  array{q?: string, science_id?: int, grade_id?: int}  $filters
     */
    public function sharedTests(User $viewer, array $filters = []): LengthAwarePaginator
    {
        return TopicTest::query()
            ->where('is_shared', true)
            ->where('user_id', '!=', $viewer->id)
            ->when($filters['science_id'] ?? null, fn ($query, $scienceId) => $query->where('science_id', $scienceId))
            ->when($filters['grade_id'] ?? null, fn ($query, $gradeId) => $query->where('grade_id', $gradeId))
            ->when(trim((string) ($filters['q'] ?? '')), fn ($query, $search) => $query->where('title', 'like', '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%'))
            ->with(['user:id,name', 'science:id,title', 'grade:id,title', 'topic:id,title'])
            ->withCount('questions')
            ->whereHas('questions')
            ->latest()
            ->paginate(self::PER_PAGE)
            ->withQueryString();
    }

    public function toggleShare(TopicTest $topicTest, User $teacher): bool
    {
        if ((int) $topicTest->user_id !== (int) $teacher->id) {
            throw new Exception('Faqat o\'z testingizni ochiq qila olasiz', 403);
        }

        $topicTest->update(['is_shared' => ! $topicTest->is_shared]);

        return $topicTest->is_shared;
    }

    /**
     * Ochiq testni o'qituvchining tanlagan mavzusiga nusxa qiladi.
     */
    public function copy(TopicTest $source, Topic $topic, User $teacher): TopicTest
    {
        if (! $source->is_shared && (int) $source->user_id !== (int) $teacher->id) {
            throw new Exception('Bu test ochiq emas', 403);
        }

        if ((int) $topic->user_id !== (int) $teacher->id) {
            throw new Exception('Faqat o\'z mavzungizga nusxa olasiz', 403);
        }

        $source->loadMissing('questions.options');
        $copiedImages = [];

        try {
            return DB::transaction(function () use ($source, $topic, $teacher, &$copiedImages) {
                $copy = TopicTest::create([
                    'user_id' => $teacher->id,
                    'science_id' => $topic->science_id,
                    'grade_id' => $topic->grade_id,
                    'section_id' => $topic->section_id,
                    'topic_id' => $topic->id,
                    'title' => $source->title,
                    'description' => $source->description,
                    'duration_minutes' => $source->duration_minutes,
                    'copied_from_id' => $source->id,
                ]);

                foreach ($source->questions as $question) {
                    $image = $question->image ? $this->copyImage($question->image) : null;
                    $image && $copiedImages[] = $image;

                    $newQuestion = $copy->questions()->create([
                        'question' => $question->question,
                        'image' => $image,
                        'order' => $question->order,
                    ]);

                    $newQuestion->options()->createMany($question->options->map(fn ($option) => [
                        'option_text' => $option->option_text,
                        'is_correct' => $option->is_correct,
                        'order' => $option->order,
                    ])->all());
                }

                return $copy;
            });
        } catch (\Throwable $e) {
            Storage::disk(TestQuestionImageService::DISK)->delete($copiedImages);

            throw $e;
        }
    }

    /**
     * Rasm nusxalanadi — asl test o'chirilsa (rasmlari bilan), nusxa buzilmaydi.
     */
    protected function copyImage(string $path): ?string
    {
        $disk = Storage::disk(TestQuestionImageService::DISK);

        if (! $disk->exists($path)) {
            return null;
        }

        $newPath = TestQuestionImageService::DIRECTORY.'/'.Str::random(40).'.'.pathinfo($path, PATHINFO_EXTENSION);
        $disk->copy($path, $newPath);

        return $newPath;
    }
}
