<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/**
 * Ochiq sahifalarning ikki tilli manzillari: o'zbekcha prefiksiz
 * (/fan/matematika), ruscha /ru prefiksi bilan (/ru/fan/matematika,
 * route nomi "ru." bilan boshlanadi).
 */
class Localized
{
    public const LOCALES = ['uz', 'ru'];

    public const DEFAULT_LOCALE = 'uz';

    /**
     * Joriy tilga mos manzil: rus tilidagi sahifada "ru." nusxasi qaytariladi.
     *
     * @param  mixed  $parameters
     */
    public static function route(string $name, $parameters = [], ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        if ($locale === 'ru' && Route::has('ru.'.$name)) {
            return route('ru.'.$name, $parameters);
        }

        return route($name, $parameters);
    }

    /**
     * Joriy sahifaning har bir tildagi manzili (hreflang uchun). Sahifaning
     * ikkinchi tildagi nusxasi bo'lmasa — bo'sh massiv.
     *
     * @return array<string, string>
     */
    public static function alternates(): array
    {
        $route = request()->route();
        $name = $route?->getName();

        if (! $name) {
            return [];
        }

        $baseName = str_starts_with($name, 'ru.') ? substr($name, 3) : $name;

        if (! Route::has($baseName) || ! Route::has('ru.'.$baseName)) {
            return [];
        }

        $parameters = $route->parameters();

        return [
            'uz' => route($baseName, $parameters),
            'ru' => route('ru.'.$baseName, $parameters),
        ];
    }
}
