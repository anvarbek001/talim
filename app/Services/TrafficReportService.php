<?php

namespace App\Services;

use App\Models\PlatformClick;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Mehmonlar trafigi hisoboti (admin panel va Telegram bot): qayerdan
 * kelishyapti, qaysi sahifadan kirishyapti va qayerda ro'yxatdan
 * o'tmay ketishyapti.
 */
class TrafficReportService
{
    public const PERIODS = [1 => 'Bugun', 7 => '7 kun', 30 => '30 kun', 90 => '90 kun'];

    public const CACHE_SECONDS = 120;

    /** Admin jadvallarida varaqlash uchun olinadigan eng ko'p qatorlar soni. */
    public const TABLE_LIMIT = 200;

    /**
     * @return array{
     *     visits: int, engaged: int, reached_register: int, registered: int, logged_in: int, left: int, mobile: int, conversion: float,
     *     sources: list<array{name: string, visits: int, registered: int, conversion: float}>,
     *     landings: list<array{name: string, visits: int, registered: int, conversion: float}>,
     *     exits: list<array{name: string, visits: int, share: float}>
     * }
     */
    public function summary(int $days = 7, int $limit = 10): array
    {
        return Cache::remember("traffic.summary.{$days}.{$limit}", self::CACHE_SECONDS, function () use ($days, $limit): array {
            $totals = $this->visits($days)->toBase()
                ->selectRaw('count(*) as visits')
                ->selectRaw('sum(case when page_views > 1 then 1 else 0 end) as engaged')
                ->selectRaw('count(reached_register_at) as reached_register')
                ->selectRaw('count(registered_at) as registered')
                ->selectRaw('sum(case when registered_at is null and logged_in_at is not null then 1 else 0 end) as logged_in')
                ->selectRaw('sum(case when is_mobile = 1 then 1 else 0 end) as mobile')
                ->first();

            $visits = (int) $totals->visits;
            $registered = (int) $totals->registered;
            $loggedIn = (int) $totals->logged_in;
            $left = $visits - $registered - $loggedIn;

            return [
                'visits' => $visits,
                'engaged' => (int) $totals->engaged,
                'reached_register' => (int) $totals->reached_register,
                'registered' => $registered,
                'logged_in' => $loggedIn,
                'left' => $left,
                'mobile' => (int) $totals->mobile,
                'conversion' => $this->percent($registered, $visits),
                'sources' => $this->conversionBy('source', $days, $limit),
                'landings' => $this->conversionBy('landing_path', $days, $limit),
                'exits' => $this->exits($days, $limit, $left),
            ];
        });
    }

    /**
     * Ijtimoiy tarmoq havolalari (/instagram, /telegram, ...) bo'yicha kirganlar.
     * Saytga kirgan foydalanuvchilar ham sanaladi, shuning uchun `sources`dan farq qilishi mumkin.
     *
     * @return list<array{platform: string, name: string, people: int, clicks: int, registered: int, people_total: int}>
     */
    public function platforms(int $days = 7): array
    {
        return Cache::remember("traffic.platforms.{$days}", self::CACHE_SECONDS, function () use ($days): array {
            $rows = fn (?int $days): Collection => PlatformClick::query()->toBase()
                ->when($days, fn (QueryBuilder $query) => $query->where('created_at', '>=', today()->subDays($days - 1)))
                ->selectRaw('platform, count(distinct visitor_id) as people, count(*) as clicks, count(registered_at) as registered')
                ->groupBy('platform')
                ->get()
                ->keyBy('platform');

            $period = $rows($days);
            $total = $rows(null);

            return collect(PlatformClick::PLATFORMS)->map(fn (string $name, string $platform): array => [
                'platform' => $platform,
                'name' => $name,
                'people' => (int) ($period[$platform]->people ?? 0),
                'clicks' => (int) ($period[$platform]->clicks ?? 0),
                'registered' => (int) ($period[$platform]->registered ?? 0),
                'people_total' => (int) ($total[$platform]->people ?? 0),
            ])->values()->all();
        });
    }

    /**
     * @param  'source'|'landing_path'  $column
     * @return list<array{name: string, visits: int, registered: int, conversion: float}>
     */
    protected function conversionBy(string $column, int $days, int $limit): array
    {
        return $this->visits($days)->toBase()
            ->selectRaw("{$column} as name, count(*) as visits, count(registered_at) as registered")
            ->groupBy($column)
            ->orderByDesc('visits')
            ->limit($limit)
            ->get()
            ->map(fn (object $row): array => [
                'name' => (string) $row->name,
                'visits' => (int) $row->visits,
                'registered' => (int) $row->registered,
                'conversion' => $this->percent((int) $row->registered, (int) $row->visits),
            ])->all();
    }

    /**
     * @return list<array{name: string, visits: int, share: float}>
     */
    protected function exits(int $days, int $limit, int $left): array
    {
        return $this->visits($days)->toBase()
            ->whereNull('registered_at')
            ->whereNull('logged_in_at')
            ->selectRaw('exit_path as name, count(*) as visits')
            ->groupBy('exit_path')
            ->orderByDesc('visits')
            ->limit($limit)
            ->get()
            ->map(fn (object $row): array => [
                'name' => (string) $row->name,
                'visits' => (int) $row->visits,
                'share' => $this->percent((int) $row->visits, $left),
            ])->all();
    }

    /**
     * @return Builder<Visit>
     */
    protected function visits(int $days): Builder
    {
        return Visit::query()->where('created_at', '>=', today()->subDays($days - 1));
    }

    protected function percent(int $part, int $total): float
    {
        return $total > 0 ? round($part / $total * 100, 1) : 0.0;
    }
}
