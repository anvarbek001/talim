<?php

namespace App\Contracts;

use App\Exceptions\AiException;

/**
 * Sun'iy intellekt provayderi (hozircha Gemini). Boshqa provayderga o'tish
 * uchun shu interfeysning yangi implementatsiyasini AppServiceProvider'da
 * bog'lash kifoya — qolgan kod o'zgarmaydi.
 */
interface AiClient
{
    public function isConfigured(): bool;

    /**
     * Modeldan JSON Schema'ga mos javob so'raydi va uni massiv qilib qaytaradi.
     *
     * @param  array<string, mixed>  $schema
     * @return array<string, mixed>
     *
     * @throws AiException
     */
    public function generateJson(string $systemInstruction, string $prompt, array $schema): array;
}
