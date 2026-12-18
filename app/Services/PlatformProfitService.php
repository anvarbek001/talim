<?php

namespace App\Services;

use App\Models\Sale;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Platforma foydasi hisoboti — sotuvlar daftari (Sale) asosida.
 *
 * @phpstan-type Totals array{sales_count: int, gross: int, click_fee: int, tax: int, teacher_amount: int, profit: int}
 */
class PlatformProfitService
{
    public const PERIODS = ['oy' => 'Shu oy', '3-oy' => "So'nggi 3 oy", '12-oy' => "So'nggi 12 oy", 'hammasi' => 'Butun davr'];

    protected const SUMS = 'count(*) as sales_count, coalesce(sum(price), 0) as gross, coalesce(sum(click_fee), 0) as click_fee, '
        .'coalesce(sum(tax), 0) as tax, coalesce(sum(teacher_amount), 0) as teacher_amount, coalesce(sum(platform_amount), 0) as profit';

    public function since(string $period): ?CarbonInterface
    {
        return match ($period) {
            'oy' => now()->startOfMonth(),
            '3-oy' => now()->startOfMonth()->subMonths(2),
            '12-oy' => now()->startOfMonth()->subMonths(11),
            default => null,
        };
    }

    /**
     * @return Totals
     */
    public function totals(?CarbonInterface $since = null): array
    {
        return $this->toTotals($this->sales($since)->toBase()->selectRaw(self::SUMS)->first());
    }

    /**
     * Mahsulot turi bo'yicha, eng ko'p foyda keltirgani birinchi.
     *
     * @return Collection<string, Totals>
     */
    public function byType(?CarbonInterface $since = null): Collection
    {
        return $this->sales($since)->toBase()
            ->selectRaw('purchasable_type, '.self::SUMS)
            ->groupBy('purchasable_type')
            ->get()
            ->mapWithKeys(fn (object $row): array => [$row->purchasable_type => $this->toTotals($row)])
            ->sortByDesc('profit');
    }

    /**
     * "2026-12" ko'rinishidagi oy bo'yicha; sotuv bo'lmagan oylar qaytmaydi.
     *
     * @return Collection<string, Totals>
     */
    public function byMonth(?CarbonInterface $since = null): Collection
    {
        return $this->sales($since)->toBase()
            ->selectRaw('substr(created_at, 1, 7) as month, '.self::SUMS)
            ->groupByRaw('substr(created_at, 1, 7)')
            ->get()
            ->mapWithKeys(fn (object $row): array => [$row->month => $this->toTotals($row)]);
    }

    /**
     * O'qituvchi id'si bo'yicha, eng ko'p tushum birinchi.
     *
     * @return Collection<int, Totals>
     */
    public function byTeacher(): Collection
    {
        return Sale::query()->toBase()
            ->whereNotNull('teacher_id')
            ->selectRaw('teacher_id, '.self::SUMS)
            ->groupBy('teacher_id')
            ->get()
            ->mapWithKeys(fn (object $row): array => [(int) $row->teacher_id => $this->toTotals($row)])
            ->sortByDesc('gross');
    }

    /**
     * @return LengthAwarePaginator<int, Sale>
     */
    public function latestSales(?CarbonInterface $since, int $perPage): LengthAwarePaginator
    {
        return $this->sales($since)
            ->with(['buyer:id,name', 'teacher:id,name'])
            ->latest()
            ->latest('id')
            ->paginate($perPage, pageName: 'sotuvlar')
            ->withQueryString()
            ->fragment('sotuvlar');
    }

    /**
     * @return Builder<Sale>
     */
    protected function sales(?CarbonInterface $since): Builder
    {
        return Sale::query()->when($since, fn (Builder $query) => $query->where('created_at', '>=', $since));
    }

    /**
     * @return Totals
     */
    protected function toTotals(object $row): array
    {
        return [
            'sales_count' => (int) $row->sales_count,
            'gross' => (int) $row->gross,
            'click_fee' => (int) $row->click_fee,
            'tax' => (int) $row->tax,
            'teacher_amount' => (int) $row->teacher_amount,
            'profit' => (int) $row->profit,
        ];
    }
}
