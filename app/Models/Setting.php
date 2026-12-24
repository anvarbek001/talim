<?php

namespace App\Models;

use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Admin paneldan boshqariladigan platforma sozlamalari. Har sahifada
 * bazaga murojaat qilmaslik uchun qiymatlar keshda saqlanadi va
 * o'zgartirilganda kesh tozalanadi.
 */
class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    /**
     * Platforma SI'si hamma uchun yoqilganmi (admin boshqaradi).
     */
    public const AI_ENABLED = 'ai_enabled';

    /**
     * Obunasiz o'qituvchiga guruh soni va jonli dars daqiqalari cheklovi (admin boshqaradi).
     */
    public const GROUP_LIMITS_ENABLED = 'group_limits_enabled';

    protected const CACHE_KEY = 'settings:all';

    protected $fillable = [
        'key',
        'value',
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = Cache::rememberForever(self::CACHE_KEY, fn () => static::query()->pluck('value', 'key')->all());

        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    public static function set(string $key, mixed $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);

        Cache::forget(self::CACHE_KEY);
    }

    /**
     * SI hamma uchun ochiqmi. Admin hali tanlamagan bo'lsa,
     * config/features.php dagi ai_enabled qiymati ishlatiladi.
     */
    public static function aiEnabled(): bool
    {
        return (bool) static::get(self::AI_ENABLED, config('features.ai_enabled'));
    }

    public static function setAiEnabled(bool $enabled): void
    {
        static::set(self::AI_ENABLED, $enabled ? '1' : '0');
    }

    /**
     * Guruh va jonli dars cheklovi yoqilganmi. Admin hali tanlamagan bo'lsa,
     * config/features.php dagi group_limits_enabled qiymati ishlatiladi.
     */
    public static function groupLimitsEnabled(): bool
    {
        return (bool) static::get(self::GROUP_LIMITS_ENABLED, config('features.group_limits_enabled'));
    }

    public static function setGroupLimitsEnabled(bool $enabled): void
    {
        static::set(self::GROUP_LIMITS_ENABLED, $enabled ? '1' : '0');
    }
}
