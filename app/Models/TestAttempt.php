<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class TestAttempt extends Model
{
    protected $fillable = [
        'user_id',
        'testable_type',
        'testable_id',
        'status',
        'started_at',
        'submitted_at',
        'score',
        'max_score',
        'draft_answers',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'submitted_at' => 'datetime',
            'score' => 'float',
            'max_score' => 'float',
            'draft_answers' => 'array',
        ];
    }

    /**
     * Qoralamada saqlangan test javobi (variant ID) — sahifa qayta ochilganda belgilab qo'yish uchun.
     */
    public function draftOptionFor(int $questionId): ?int
    {
        $optionId = $this->draft_answers['answers'][$questionId] ?? null;

        return $optionId !== null ? (int) $optionId : null;
    }

    public function draftWrittenAnswerFor(int $writtenQuestionId): string
    {
        return (string) ($this->draft_answers['written_answers'][$writtenQuestionId] ?? '');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function testable(): MorphTo
    {
        return $this->morphTo();
    }

    public function answers(): HasMany
    {
        return $this->hasMany(TestAttemptAnswer::class);
    }

    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }

    /**
     * Test vaqti tugaydigan payt — o'quvchi boshqa sahifaga o'tib ketsa ham vaqt shu bo'yicha kamayaveradi.
     */
    public function deadline(): ?Carbon
    {
        $duration = $this->testable?->duration_minutes;

        return $duration ? $this->started_at->copy()->addMinutes($duration) : null;
    }

    /**
     * Test davomiyligini o'qishga qulay ko'rinishda qaytaradi: 45 → "45 daq", 90 → "1 soat 30 daq", 180 → "3 soat".
     */
    public static function formatDuration(int $minutes): string
    {
        $hours = intdiv($minutes, 60);
        $rest = $minutes % 60;

        return trim(($hours > 0 ? "{$hours} soat " : '').($rest > 0 || $hours === 0 ? "{$rest} daq" : ''));
    }

    public function remainingSeconds(): int
    {
        $deadline = $this->deadline();

        return $deadline ? max(0, (int) now()->diffInSeconds($deadline, false)) : 0;
    }

    public function isSubmitted(): bool
    {
        return $this->status === 'submitted';
    }

    /**
     * Ro'yxatlarda har urinish uchun alohida so'rov ketmasligi uchun avval
     * oldindan yuklangan qiymat (withExists → has_pending_grading) yoki
     * yuklangan javoblar ishlatiladi.
     */
    public function hasPendingGrading(): bool
    {
        if (array_key_exists('has_pending_grading', $this->attributes)) {
            return (bool) $this->attributes['has_pending_grading'];
        }

        if ($this->relationLoaded('answers')) {
            return $this->answers->contains(fn (TestAttemptAnswer $answer) => $answer->graded_at === null);
        }

        return $this->answers()->whereNull('graded_at')->exists();
    }
}
