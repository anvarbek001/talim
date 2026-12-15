<?php

namespace App\Repositories;

use App\Models\Lesson;
use App\Repositories\Contracts\LessonRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Override;

class LessonRepository implements LessonRepositoryInterface
{
    public function __construct(
        protected Lesson $model
    ) {}

    /**
     * @param  array{q?: string, teacher_id?: int, science_id?: int, per_page?: int}  $filters
     */
    #[Override]
    public function all(array $filters = []): LengthAwarePaginator
    {
        return $this->model
            ->with(['user', 'science', 'grade', 'section', 'topic'])
            ->when($filters['q'] ?? null, fn ($query, $search) => $query->where('title', 'like', "%{$search}%"))
            ->when($filters['teacher_id'] ?? null, fn ($query, $teacherId) => $query->where('user_id', $teacherId))
            ->when($filters['science_id'] ?? null, fn ($query, $scienceId) => $query->where('science_id', $scienceId))
            ->latest()
            ->paginate($filters['per_page'] ?? 20)
            ->withQueryString();
    }

    #[Override]
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    #[Override]
    public function find(int $id)
    {
        return $this->model->where(['user_id' => Auth::id(), 'id' => $id])->with(['user', 'science', 'grade', 'section', 'topic', 'lessonfiles'])->first();
    }

    /**
     * @param  array{q?: string, per_page?: int}  $filters
     */
    #[Override]
    public function forUser(int $userId, array $filters = []): Collection
    {
        return $this
            ->model
            ->where('lessons.user_id', $userId)
            ->with(['science', 'grade', 'section.topics:id,section_id', 'topic', 'lessonfiles'])
            ->when($filters['q'] ?? null, fn ($query, $search) => $query->where('lessons.title', 'like', "%{$search}%"))
            ->when(array_key_exists('section_id', $filters), fn ($query) => $filters['section_id'] === 0
                ? $query->whereNull('lessons.section_id')
                : $query->where('lessons.section_id', $filters['section_id']))
            ->orderByRaw('lessons.section_id is null')
            ->orderBy('lessons.grade_id')
            ->orderBy('lessons.section_id')
            ->orderByRaw('lessons.topic_id is null')
            ->orderBy('lessons.topic_id')
            ->orderBy('lessons.id')
            ->get();
    }

    #[Override]
    public function update(Lesson $lesson, array $data): Lesson
    {
        $lesson->update($data);

        return $lesson;
    }

    #[Override]
    public function delete(Lesson $lesson): bool
    {
        return $lesson->delete();
    }
}
