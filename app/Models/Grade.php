<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grade extends Model
{
    /** Sinfga bog'liq bo'lmagan fanlar (masalan, dasturlash) uchun sinf. */
    public const GENERAL_TITLE = 'Umumiy';

    protected $fillable = ['title'];

    public function isGeneral(): bool
    {
        return in_array(mb_strtolower($this->title), [mb_strtolower(self::GENERAL_TITLE), 'boshqa'], true);
    }

    /**
     * Darslar va bo'limlardagi sinf belgisi. "Umumiy" sinfda belgi ko'rsatilmaydi (null).
     */
    public function badgeTitle(): ?string
    {
        return $this->isGeneral() ? null : $this->title;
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
