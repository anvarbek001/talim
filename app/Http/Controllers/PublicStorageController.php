<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use League\Flysystem\PathTraversalDetected;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * "public" diskdagi rasmlarni (savol rasmlari, avatarlar) beradi.
 *
 * Odatda ularni veb-server `public/storage` havolasi orqali o'zi beradi va so'rov
 * bu yergacha kelmaydi. Serverda veb-ildiz `public_html` bo'lgani uchun havola
 * yo'qolsa ham rasmlar shu controller orqali ko'rinaveradi.
 */
class PublicStorageController extends Controller
{
    public function __invoke(string $path): BinaryFileResponse
    {
        $disk = Storage::disk('public');

        try {
            abort_unless($disk->exists($path), 404);
        } catch (PathTraversalDetected) {
            abort(404);
        }

        $mimeType = (string) $disk->mimeType($path);
        abort_unless(str_starts_with($mimeType, 'image/'), 404);

        return response()->file($disk->path($path), [
            'Content-Type' => $mimeType,
            'Cache-Control' => 'public, max-age=604800',
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; sandbox",
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
