<?php

namespace App\Support;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;

/**
 * Bitta sahifadagi har bir guruh (fan, o'qituvchi) uchun alohida sahifalash:
 * har guruhning o'z sahifa parametri bor, boshqalarining sahifasi saqlanib qoladi.
 */
class GroupPage
{
    /**
     * @param  Collection<int, mixed>  $items
     * @return LengthAwarePaginator<int, mixed>
     */
    public static function make(Collection $items, string $pageName, int $perPage): LengthAwarePaginator
    {
        $lastPage = max(1, (int) ceil($items->count() / $perPage));
        $page = min(Paginator::resolveCurrentPage($pageName), $lastPage);

        return (new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => Paginator::resolveCurrentPath(), 'pageName' => $pageName],
        ))->withQueryString()->fragment($pageName);
    }
}
