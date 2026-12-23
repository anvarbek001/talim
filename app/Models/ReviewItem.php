<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * O'quvchi xato javob bergan savol — "Xatolar ustida ishlash" (Leitner qutilari) uchun.
 * Har to'g'ri javobda quti oshadi va keyingi takrorlash uzoqroqqa suriladi.
 */
class ReviewItem extends Model
{
    protected $fillable = [
        'user_id',
        'questionable_type',
        'questionable_id',
        'box',
        'due_at',
        'wrong_count',
        'last_reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'box' => 'integer',
            'wrong_count' => 'integer',
            'due_at' => 'datetime',
            'last_reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function questionable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @param  Builder<ReviewItem>  $query
     */
    public function scopeDue(Builder $query): void
    {
        $query->where('due_at', '<=', now());
    }
}
