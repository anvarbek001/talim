<?php

namespace App\Services;

use App\Contracts\Searchable;
use App\Models\Book;
use App\Models\DtmTest;
use App\Models\LanguageExamTest;
use App\Models\Lesson;
use App\Models\SertifikatTest;
use App\Models\TopicTest;
use App\Support\Search\SearchWord;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Loyihadagi yagona qidiruv qatlami. So'zlar indeksi oddiy MySQL jadvalida
 * (search_words) turadi, shuning uchun alohida server kerak emas.
 *
 * Har bir so'z avval to'g'ridan-to'g'ri (aynan, boshidan, o'rtasidan) izlanadi,
 * topilmasa imlo xatosi hisobga olinadi. Indeks bo'sh yoki ishlamay qolsa ham
 * sarlavha bo'yicha oddiy LIKE qidiruvi ishlab turadi.
 */
class SearchService
{
    /** @var list<class-string<Model&Searchable>> */
    public const MODELS = [
        Lesson::class,
        Book::class,
        TopicTest::class,
        DtmTest::class,
        SertifikatTest::class,
        LanguageExamTest::class,
    ];

    protected const TABLE = 'search_words';

    protected const MAX_WORDS = 8;

    protected const MAX_SIMILAR_WORDS = 200;

    /**
     * So'rovni matnga mos yozuvlar bilan cheklaydi: hamma so'z mos kelishi shart.
     *
     * @param  Collection<int, string>|null  $owners  egasining (user_id) ismi ham qidirilsa: id => ism
     */
    public function apply(Builder $query, string $term, bool $byRelevance = false, ?Collection $owners = null): void
    {
        $term = trim($term);

        if ($term === '') {
            return;
        }

        $model = $query->getModel();
        $title = $model->qualifyColumn('title');

        $names = ($owners ?? collect())->map(fn (string $name): array => SearchWord::split($name));
        $matches = rescue(fn (): array => array_map(
            fn (string $word): array => $this->matchWord($model, $word, $names),
            array_slice(SearchWord::split($term), 0, self::MAX_WORDS),
        ), []);

        $like = '%'.addcslashes($term, '%_\\').'%';

        if ($matches === []) {
            $query->where($title, 'like', $like);

            return;
        }

        $query
            ->leftJoinSub($this->hits($model, $matches), 'search_hits', 'search_hits.searchable_id', '=', $model->getQualifiedKeyName())
            ->where(fn (Builder $query) => $query
                ->where($title, 'like', $like)
                ->orWhere(function (Builder $query) use ($matches, $model): void {
                    foreach ($matches as $position => $match) {
                        $query->where(fn (Builder $query) => $query
                            ->where("search_hits.word_{$position}", '>', 0)
                            ->when($match['owners'] !== [], fn (Builder $query) => $query
                                ->orWhereIn($model->qualifyColumn('user_id'), $match['owners'])));
                    }
                }));

        if ($byRelevance) {
            $query->orderByDesc('search_hits.relevance');
        }
    }

    /**
     * Xotiradagi ro'yxatni (fanlar, o'qituvchilar) xuddi shu qoida bilan
     * filtrlaydi va eng moslarini oldinga chiqaradi.
     *
     * @template TKey of array-key
     * @template TValue
     *
     * @param  Collection<TKey, TValue>  $items
     * @param  Closure(TValue): ?string  $text
     * @return Collection<TKey, TValue>
     */
    public function filter(Collection $items, string $term, Closure $text): Collection
    {
        $term = trim($term);

        if ($term === '') {
            return $items;
        }

        $words = $items->map(fn (mixed $item): array => SearchWord::split($text($item)));
        $needles = array_slice(SearchWord::split($term), 0, self::MAX_WORDS);

        if ($needles === []) {
            return $items->filter(fn (mixed $item): bool => mb_stripos((string) $text($item), $term) !== false);
        }

        $total = $words->map(fn (): int => 0);

        foreach ($needles as $needle) {
            $scores = $this->scores($words, fn (string $word): int => SearchWord::directScore($needle, $word));

            if ($scores->isEmpty()) {
                $scores = $this->scores($words, fn (string $word): int => SearchWord::fuzzyScore($needle, $word));
            }

            $total = $total->intersectByKeys($scores)->map(fn (int $sum, int|string $key): int => $sum + $scores[$key]);
        }

        return $total->sortDesc()->map(fn (int $score, int|string $key): mixed => $items[$key]);
    }

    public function index(Model&Searchable $model): void
    {
        rescue(fn () => $this->store(new EloquentCollection([$model])));
    }

    public function forget(Model&Searchable $model): void
    {
        rescue(function () use ($model): void {
            $this->entries($model)->where('searchable_id', $model->getKey())->delete();
            Cache::forget($this->vocabularyKey($model));
        });
    }

    /**
     * Bitta model turining indeksini qaytadan quradi va egasiz qolgan so'zlarni o'chiradi.
     *
     * @param  class-string<Model&Searchable>  $class
     */
    public function reindex(string $class): int
    {
        $model = new $class;
        $count = 0;

        $class::query()
            ->select([$model->getKeyName(), ...array_keys($model->searchableColumns())])
            ->chunkById(500, function (EloquentCollection $models) use (&$count): void {
                $this->store($models);
                $count += $models->count();
            });

        $this->entries($model)->whereNotIn('searchable_id', $class::query()->select($model->getKeyName()))->delete();
        Cache::forget($this->vocabularyKey($model));

        return $count;
    }

    /**
     * @param  EloquentCollection<int, Model&Searchable>  $models
     */
    protected function store(EloquentCollection $models): void
    {
        $rows = $models->flatMap(function (Model&Searchable $model): array {
            $weights = [];

            foreach ($model->searchableColumns() as $column => $weight) {
                foreach (SearchWord::split($model->getAttribute($column)) as $word) {
                    $weights[$word] = max($weight, $weights[$word] ?? 0);
                }
            }

            return array_map(fn (int|string $word, int $weight): array => [
                'searchable_type' => $model->getTable(),
                'searchable_id' => $model->getKey(),
                'word' => (string) $word,
                'weight' => $weight,
            ], array_keys($weights), $weights);
        });

        DB::transaction(function () use ($models, $rows): void {
            $this->entries($models->first())->whereIn('searchable_id', $models->modelKeys())->delete();
            $rows->chunk(500)->each(fn (Collection $chunk) => DB::table(self::TABLE)->insert($chunk->values()->all()));
        });

        Cache::forget($this->vocabularyKey($models->first()));
    }

    /**
     * Bitta so'zga mos indeksdagi so'zlar (so'z => ball) va egalar: to'g'ridan-to'g'ri
     * mos kelgani bo'lmasa, imlo xatosi hisobga olinadi.
     *
     * @param  Collection<int, list<string>>  $names  egasining id'si => ismidagi so'zlar
     * @return array{words: Collection<array-key, int>, owners: list<int>}
     */
    protected function matchWord(Model $model, string $needle, Collection $names): array
    {
        $vocabulary = $this->vocabulary($model);

        foreach ([SearchWord::directScore(...), SearchWord::fuzzyScore(...)] as $score) {
            $score = fn (string $word): int => $score($needle, $word);
            $words = $vocabulary->mapWithKeys(fn (string $word): array => [$word => $score($word)])->filter();
            $owners = $this->scores($names, $score);

            if ($words->isNotEmpty() || $owners->isNotEmpty()) {
                break;
            }
        }

        return [
            'words' => $words->sortDesc()->take(self::MAX_SIMILAR_WORDS),
            'owners' => $owners->keys()->all(),
        ];
    }

    /**
     * Shu turdagi yozuvlarda uchraydigan hamma so'zlar. Yozuv o'zgarsa, kesh tozalanadi.
     *
     * @return Collection<int, string>
     */
    protected function vocabulary(Model $model): Collection
    {
        return collect(explode(' ', Cache::remember(
            $this->vocabularyKey($model),
            now()->addDay(),
            fn (): string => $this->entries($model)->distinct()->pluck('word')->implode(' '),
        )))->filter(fn (string $word): bool => $word !== '');
    }

    protected function vocabularyKey(Model $model): string
    {
        return 'search:vocabulary:'.$model->getTable();
    }

    /**
     * Mos yozuvlar bitta so'rovda yig'iladi: har bir so'z topilgan-topilmagani
     * va umumiy ball (sarlavhadagi so'z tavsifdagidan og'irroq).
     *
     * @param  list<array{words: Collection<array-key, int>, owners: list<int>}>  $matches
     */
    protected function hits(Model $model, array $matches): QueryBuilder
    {
        $query = $this->entries($model)
            ->select('searchable_id')
            ->whereIn('word', collect($matches)->flatMap(fn (array $match): Collection => $match['words']->keys())
                ->map(fn (int|string $word): string => (string) $word)->unique()->all())
            ->groupBy('searchable_id');

        $scores = [];
        $bindings = [];

        foreach ($matches as $position => $match) {
            // Bir xil ballik so'zlar bitta shartga yig'iladi.
            $tiers = $match['words']->map(fn (int $score, int|string $word): array => ['word' => (string) $word, 'score' => $score])->groupBy('score');
            $score = $tiers->isEmpty() ? '0' : 'case '.$tiers
                ->map(fn (Collection $tier, int $score): string => 'when word in ('.implode(', ', array_fill(0, $tier->count(), '?')).") then {$score}")
                ->implode(' ').' else 0 end';
            $scoreBindings = $tiers->flatten(1)->pluck('word')->all();

            $query->selectRaw("max({$score}) as word_{$position}", $scoreBindings);
            $scores[] = $score;
            array_push($bindings, ...$scoreBindings);
        }

        return $query->selectRaw('sum(('.implode(' + ', $scores).') * weight) as relevance', $bindings);
    }

    /**
     * @param  Collection<array-key, list<string>>  $words
     * @param  Closure(string): int  $score
     * @return Collection<array-key, int>
     */
    protected function scores(Collection $words, Closure $score): Collection
    {
        return $words
            ->map(fn (array $words): int => $words === [] ? 0 : max(array_map($score, $words)))
            ->filter();
    }

    protected function entries(Model $model): QueryBuilder
    {
        return DB::table(self::TABLE)->where('searchable_type', $model->getTable());
    }
}
