<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Science extends Model
{
    protected $fillable = ['title', 'icon', 'color'];

    /**
     * Ochiq sahifa manzili uchun: "O'zbek tili" → "ozbek-tili".
     */
    public function slug(): string
    {
        return self::slugify((string) $this->title);
    }

    public static function slugify(string $text): string
    {
        return Str::slug(str_replace(["'", 'ʻ', 'ʼ', '‘', '’', '`'], '', $text)) ?: 'fan';
    }

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class);
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }
}
