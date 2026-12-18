<?php

namespace App\Services;

use App\Models\DtmTest;
use App\Models\LanguageExamTest;
use App\Models\SertifikatTest;
use App\Models\TopicTest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;

/**
 * O'qituvchining barcha turdagi testlari bitta sahifalangan ro'yxatda.
 *
 * Avval har turdan faqat tartiblash uchun kerakli ustunlar olinadi, savol va
 * variantlar esa faqat joriy sahifadagi testlar uchun yuklanadi — ro'yxat
 * uzunligi sahifa og'irligiga ta'sir qilmaydi.
 */
class MyTestsService
{
    public const PER_PAGE = 15;

    /** @var array<string, array{model: class-string<Model>, science: string, relations: list<string>}> */
    protected const KINDS = [
        'topic' => [
            'model' => TopicTest::class,
            'science' => 'science',
            'relations' => ['science', 'grade', 'section', 'topic', 'questions.options'],
        ],
        'dtm' => [
            'model' => DtmTest::class,
            'science' => 'block1Science',
            'relations' => ['block1Science', 'block2Science', 'grade', 'questions.options'],
        ],
        'sertifikat' => [
            'model' => SertifikatTest::class,
            'science' => 'science',
            'relations' => ['science', 'questions.options', 'writtenQuestions'],
        ],
        'language_exam' => [
            'model' => LanguageExamTest::class,
            'science' => 'science',
            'relations' => ['science', 'questions.options', 'writtenQuestions'],
        ],
    ];

    /**
     * @param  array{q?: string, science_id?: int, section_id?: int, type?: string}  $filters
     * @return LengthAwarePaginator<int, Model>
     */
    public function paginate(int $userId, array $filters = [], int $perPage = self::PER_PAGE): LengthAwarePaginator
    {
        $rows = $this->sortedRows($userId, $filters);
        $lastPage = max(1, (int) ceil($rows->count() / $perPage));
        $page = min(Paginator::resolveCurrentPage(), $lastPage);

        return (new LengthAwarePaginator(
            $this->hydrate($rows->forPage($page, $perPage)),
            $rows->count(),
            $perPage,
            $page,
            ['path' => Paginator::resolveCurrentPath()],
        ))->withQueryString();
    }

    /**
     * Fan → (avval mavzu testlari) sinf → bo'lim → mavzu, ya'ni o'quv rejasi
     * tartibida → yaratilgan tartib.
     *
     * @param  array{q?: string, science_id?: int, section_id?: int, type?: string}  $filters
     * @return Collection<int, array{kind: string, id: int, sort: list<int|string>}>
     */
    protected function sortedRows(int $userId, array $filters): Collection
    {
        return collect(self::KINDS)
            ->when($filters['type'] ?? null, fn (Collection $kinds, string $type) => $kinds->only($type))
            ->when($filters['section_id'] ?? null, fn (Collection $kinds) => $kinds->only('topic'))
            ->flatMap(function (array $kind, string $name) use ($userId, $filters): Collection {
                $isTopicTest = $name === 'topic';

                return $this->filteredQuery($kind['model'], $name, $userId, $filters)
                    ->with([$kind['science'].':id,title'])
                    ->when($isTopicTest, fn (Builder $query) => $query->with('section:id,grade_id'))
                    ->get(array_merge(['id'], $this->sortColumns($name)))
                    ->map(fn (Model $test): array => [
                        'kind' => $name,
                        'id' => $test->id,
                        'sort' => [
                            (string) ($test->{$kind['science']}->title ?? "\u{FFFF}"),
                            $isTopicTest ? 0 : 1,
                            $isTopicTest ? (int) $test->section?->grade_id : 0,
                            $isTopicTest ? (int) $test->section_id : 0,
                            $isTopicTest ? (int) $test->topic_id : 0,
                            $test->id,
                        ],
                    ])
                    ->toBase();
            })
            ->sort(fn (array $a, array $b): int => strcmp($a['sort'][0], $b['sort'][0])
                ?: array_slice($a['sort'], 1) <=> array_slice($b['sort'], 1))
            ->values();
    }

    /**
     * @param  class-string<Model>  $model
     * @param  array{q?: string, science_id?: int, section_id?: int, type?: string}  $filters
     */
    protected function filteredQuery(string $model, string $kind, int $userId, array $filters): Builder
    {
        return $model::query()
            ->where('user_id', $userId)
            ->when($filters['q'] ?? null, fn (Builder $query, string $search) => $query->where('title', 'like', "%{$search}%"))
            ->when($filters['section_id'] ?? null, fn (Builder $query, int $sectionId) => $query->where('section_id', $sectionId))
            ->when($filters['science_id'] ?? null, fn (Builder $query, int $scienceId) => $kind === 'dtm'
                ? $query->where(fn (Builder $query) => $query->where('block1_science_id', $scienceId)->orWhere('block2_science_id', $scienceId))
                : $query->where('science_id', $scienceId));
    }

    /**
     * @return list<string>
     */
    protected function sortColumns(string $kind): array
    {
        return match ($kind) {
            'topic' => ['science_id', 'section_id', 'topic_id'],
            'dtm' => ['block1_science_id'],
            default => ['science_id'],
        };
    }

    /**
     * @param  Collection<int, array{kind: string, id: int, sort: list<int|string>}>  $rows
     * @return Collection<int, Model>
     */
    protected function hydrate(Collection $rows): Collection
    {
        $models = $rows->groupBy('kind')->map(fn (Collection $group, string $name) => self::KINDS[$name]['model']::query()
            ->with(self::KINDS[$name]['relations'])
            ->findMany($group->pluck('id'))
            ->keyBy('id'));

        return $rows->map(fn (array $row) => $models[$row['kind']]->get($row['id']))->filter()->values();
    }
}
