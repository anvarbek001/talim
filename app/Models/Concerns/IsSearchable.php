<?php

namespace App\Models\Concerns;

use App\Services\SearchService;
use Illuminate\Database\Eloquent\Builder;

/**
 * Model saqlanganda va o'chirilganda qidiruv indeksini yangilab turadi.
 */
trait IsSearchable
{
    public static function bootIsSearchable(): void
    {
        static::saved(function (self $model): void {
            if ($model->wasRecentlyCreated || $model->wasChanged(array_keys($model->searchableColumns()))) {
                app(SearchService::class)->index($model);
            }
        });

        static::deleted(fn (self $model) => app(SearchService::class)->forget($model));
    }

    /**
     * @return array<string, int>
     */
    public function searchableColumns(): array
    {
        return ['title' => 3];
    }

    /**
     * Matnga mos yozuvlar. $byRelevance bo'lsa, eng moslari birinchi keladi.
     */
    public function scopeMatching(Builder $query, ?string $term, bool $byRelevance = false): void
    {
        app(SearchService::class)->apply($query, (string) $term, $byRelevance);
    }
}
