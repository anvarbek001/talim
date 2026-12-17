<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Investorlar (venchur fondlar) uchun loyiha taqdimoti — darsqil.uz/taqdimot.
 * Havola bosilganda PDF yuklab olinmasdan, brauzerning o'zida darhol ochiladi.
 * Kirish talab qilinmaydi; qidiruv tizimlariga chiqarilmaydi.
 *
 * Taqdimotni yangilash uchun resources/presentation/darsqil-taqdimot.pdf
 * faylini almashtirish kifoya.
 */
class PresentationController extends Controller
{
    public const FILE = 'presentation/darsqil-taqdimot.pdf';

    public function __invoke(): BinaryFileResponse
    {
        $path = resource_path(self::FILE);

        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="DarsQil-taqdimot.pdf"',
            'Cache-Control' => 'public, max-age=3600',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }
}
