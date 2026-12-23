<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * O'quvchining bir kunda yechgan savollari soni — kunlik maqsad va streak uchun.
 */
class DailyActivity extends Model
{
    protected $fillable = [
        'user_id',
        'activity_date',
        'questions_count',
    ];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
            'questions_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
