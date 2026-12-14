<?php

namespace App\Mcp\Tools\Concerns;

use App\Models\DtmTest;
use App\Models\LanguageExamTest;
use App\Models\SertifikatTest;
use App\Models\TestAttempt;
use App\Models\TestAttemptAnswer;
use App\Models\TopicTest;
use Illuminate\Support\Str;

/**
 * Test urinishlarini Claude uchun ixcham ko'rinishga keltiradi.
 */
trait DescribesAttempts
{
    /**
     * @return array<string, mixed>
     */
    protected function attemptSummary(TestAttempt $attempt): array
    {
        return [
            'attempt_id' => $attempt->id,
            'test' => $attempt->testable?->title,
            'type' => $this->attemptTypeLabel($attempt),
            'score' => $attempt->score,
            'max_score' => $attempt->max_score,
            'percent' => $attempt->max_score > 0 ? (int) round($attempt->score / $attempt->max_score * 100) : null,
            'pending_grading' => $attempt->hasPendingGrading(),
            'submitted_at' => $attempt->submitted_at?->format('Y-m-d H:i'),
        ];
    }

    /**
     * Test savollaridagi xato javoblar: savol, tanlangan va to'g'ri variant.
     *
     * @return list<array{question: string, selected: string, correct: string}>
     */
    protected function mistakes(TestAttempt $attempt, int $limit = 30): array
    {
        $attempt->loadMissing('answers.questionable.options');

        return $attempt->answers
            ->filter(fn (TestAttemptAnswer $answer) => $answer->questionable !== null
                && $answer->questionable->relationLoaded('options')
                && $answer->questionable->options->isNotEmpty()
                && (float) $answer->score <= 0)
            ->take($limit)
            ->map(function (TestAttemptAnswer $answer) {
                $options = $answer->questionable->options;

                return [
                    'question' => Str::limit((string) $answer->questionable->question, 500),
                    'selected' => $options->firstWhere('id', $answer->selected_option_id)?->option_text ?? 'javob berilmagan',
                    'correct' => $options->firstWhere('is_correct', true)?->option_text ?? '?',
                ];
            })
            ->values()
            ->all();
    }

    protected function attemptTypeLabel(TestAttempt $attempt): string
    {
        return [
            TopicTest::class => 'Mavzu testi',
            DtmTest::class => 'DTM testi',
            SertifikatTest::class => 'Sertifikat testi',
            LanguageExamTest::class => 'Til imtihoni',
        ][$attempt->testable_type] ?? 'Test';
    }
}
