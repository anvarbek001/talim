<?php

namespace App\Models;

use App\Contracts\Searchable;
use App\Models\Concerns\IsSearchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model implements Searchable
{
    use IsSearchable;

    /**
     * How many of the earliest lessons per science stay watchable without
     * being purchased.
     */
    public const FREE_PREVIEW_COUNT = 3;

    protected $fillable = [
        'user_id',
        'science_id',
        'grade_id',
        'section_id',
        'topic_id',
        'title',
        'description',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function science(): BelongsTo
    {
        return $this->belongsTo(Science::class);
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function lessonfiles(): HasMany
    {
        return $this->hasMany(LessonFile::class);
    }

    public function savedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saved_lessons')->withTimestamps();
    }

    /**
     * Berilgan nom (mavzu yoki video nomi) dars nomini takrorlaydimi — shunda
     * kartochkada u ikkinchi marta yozilmaydi. Boshidagi "1-dars", "2-mavzu"
     * kabi raqam, katta-kichik harf va tinish belgilari hisobga olinmaydi.
     */
    public function isNamedLike(?string $name): bool
    {
        $normalize = fn (?string $value): string => (string) preg_replace(
            ['/^\s*\d+\s*[-–—.]?\s*(dars|mavzu)\b/u', '/[^\p{L}\p{N}]+/u'],
            '',
            mb_strtolower((string) $value),
        );

        return $normalize($name) === $normalize($this->title);
    }

    /**
     * Darsning ochiq sahifasi manzili uchun: "45-html-teglari".
     */
    public function publicSlug(): string
    {
        return $this->id.'-'.Science::slugify((string) $this->title);
    }

    /**
     * True for the earliest lessons of each science — always watchable,
     * even if priced and not purchased.
     */
    public function isFreePreview(): bool
    {
        $earlierCount = static::where('science_id', $this->science_id)
            ->where(function ($query) {
                $query->where('created_at', '<', $this->created_at)
                    ->orWhere(function ($query) {
                        $query->where('created_at', $this->created_at)->where('id', '<', $this->id);
                    });
            })
            ->count();

        return $earlierCount < self::FREE_PREVIEW_COUNT;
    }

    /**
     * isFreePreview() ning ro'yxatlar uchun varianti: har bir fan bo'yicha
     * bitta so'rov bilan bepul ko'rinadigan darslar id'larini qaytaradi —
     * har bir dars uchun alohida COUNT so'rovi yuborilmasligi uchun.
     *
     * @param  iterable<int>  $scienceIds
     * @return array<int, int>
     */
    public static function freePreviewIds(iterable $scienceIds): array
    {
        return collect($scienceIds)
            ->filter()
            ->unique()
            ->flatMap(fn (int $scienceId) => static::query()
                ->where('science_id', $scienceId)
                ->orderBy('created_at')
                ->orderBy('id')
                ->limit(self::FREE_PREVIEW_COUNT)
                ->pluck('id'))
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }
}
