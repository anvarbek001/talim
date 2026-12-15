<?php

namespace App\Repositories\Contracts;

use App\Models\Lesson;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface LessonRepositoryInterface
{
    /**
     * @param  array{q?: string, teacher_id?: int, science_id?: int, per_page?: int}  $filters
     */
    public function all(array $filters = []): LengthAwarePaginator;

    public function create(array $data);

    public function find(int $id);

    /**
     * O'qituvchining darslari o'quv rejasi tartibida: sinf → bo'lim → mavzu
     * (bo'lim ichida mavzular yaratilgan tartibda, ya'ni 1-mavzudan) → dars.
     *
     * section_id berilsa — faqat shu bo'lim darslari (0 — bo'limsiz darslar).
     *
     * @param  array{q?: string, section_id?: int}  $filters
     * @return Collection<int, Lesson>
     */
    public function forUser(int $userId, array $filters = []): Collection;

    public function update(Lesson $lesson, array $data): Lesson;

    public function delete(Lesson $lesson): bool;
}
