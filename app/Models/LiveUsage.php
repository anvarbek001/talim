<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * O'qituvchining bir oyda (month: 2026-12) bepul limitdan sarflagan ishtirokchi-soniyalari.
 */
class LiveUsage extends Model
{
    protected $fillable = [
        'teacher_id',
        'month',
        'seconds',
    ];

    protected $attributes = [
        'seconds' => 0,
    ];

    protected function casts(): array
    {
        return [
            'seconds' => 'integer',
        ];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
