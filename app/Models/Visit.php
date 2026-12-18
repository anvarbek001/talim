<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;

/**
 * Mehmonning bitta tashrifi (sessiya) — qarang: TrackVisit, TrafficReportService.
 */
class Visit extends Model
{
    use MassPrunable;

    public const SOURCE_DIRECT = "To'g'ridan-to'g'ri";

    public const KEEP_DAYS = 180;

    protected $fillable = [
        'source',
        'referrer_host',
        'utm_campaign',
        'landing_path',
        'exit_path',
        'page_views',
        'is_mobile',
        'reached_register_at',
        'registered_at',
        'logged_in_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_mobile' => 'boolean',
            'page_views' => 'integer',
            'reached_register_at' => 'datetime',
            'registered_at' => 'datetime',
            'logged_in_at' => 'datetime',
        ];
    }

    /**
     * @return Builder<self>
     */
    public function prunable(): Builder
    {
        return static::query()->where('created_at', '<', now()->subDays(self::KEEP_DAYS));
    }
}
