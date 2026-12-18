<?php

namespace App\Models;

use Database\Factories\PlatformClickFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Ijtimoiy tarmoqqa qo'yilgan havola (masalan /instagram) orqali bitta kirish.
 * `visitor_id` — brauzerdagi tasodifiy raqam: bir odam qayta kirsa ham bitta sanaladi.
 */
class PlatformClick extends Model
{
    /** @use HasFactory<PlatformClickFactory> */
    use HasFactory;

    public const SESSION_KEY = 'platform_click_id';

    /** Havola manzili => admin panelda ko'rinadigan nomi. */
    public const PLATFORMS = [
        'instagram' => 'Instagram',
        'telegram' => 'Telegram',
        'youtube' => 'YouTube',
        'boshqa' => 'Boshqa platformalar',
    ];

    protected $fillable = [
        'platform',
        'visitor_id',
        'is_mobile',
        'registered_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_mobile' => 'boolean',
            'registered_at' => 'datetime',
        ];
    }
}
