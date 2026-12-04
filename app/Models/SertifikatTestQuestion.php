<?php

namespace App\Models;

use App\Models\Concerns\HasQuestionImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SertifikatTestQuestion extends Model
{
    use HasQuestionImage;

    protected $fillable = [
        'sertifikat_test_id',
        'question',
        'image',
        'order',
    ];

    public function sertifikatTest(): BelongsTo
    {
        return $this->belongsTo(SertifikatTest::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(SertifikatTestOption::class)->orderBy('order');
    }
}
