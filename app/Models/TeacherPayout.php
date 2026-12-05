<?php

namespace App\Models;

use Database\Factories\TeacherPayoutFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Admin o'qituvchiga bergan pul (balansdan yechilgan) yozuvi.
 */
class TeacherPayout extends Model
{
    /** @use HasFactory<TeacherPayoutFactory> */
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'admin_id',
        'amount',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
        ];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
