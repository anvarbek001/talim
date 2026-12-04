<?php

namespace App\Models;

use App\Models\Concerns\HasQuestionImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LanguageExamTestQuestion extends Model
{
    use HasQuestionImage;

    protected $fillable = [
        'language_exam_test_id',
        'question',
        'image',
        'order',
    ];

    public function languageExamTest(): BelongsTo
    {
        return $this->belongsTo(LanguageExamTest::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(LanguageExamTestOption::class)->orderBy('order');
    }
}
