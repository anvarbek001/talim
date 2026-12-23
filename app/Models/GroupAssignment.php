<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * O'qituvchi guruhiga muddat bilan bergan test (uyga vazifa).
 */
class GroupAssignment extends Model
{
    protected $fillable = [
        'group_id',
        'testable_type',
        'testable_id',
        'assigned_by',
        'due_at',
        'reminder_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function testable(): MorphTo
    {
        return $this->morphTo();
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function isOverdue(): bool
    {
        return $this->due_at->isPast();
    }
}
