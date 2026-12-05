<?php

namespace App\Models;

use App\Enums\FeedbackStatus;
use Database\Factories\FeedbackFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Bosh sahifadagi fikr-mulohaza. Yangi yozuv Pending holatida saqlanadi va
 * admin tasdiqlagandan (Approved) keyingina saytda chiqadi.
 */
class Feedback extends Model
{
    /** @use HasFactory<FeedbackFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'role',
        'rating',
        'message',
        'status',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'status' => FeedbackStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @param  Builder<Feedback>  $query
     */
    public function scopeApproved(Builder $query): void
    {
        $query->where('status', FeedbackStatus::Approved);
    }

    public function initial(): string
    {
        return Str::upper(Str::substr(trim($this->name), 0, 1)) ?: '?';
    }
}
