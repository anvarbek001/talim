<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Symfony\Component\HttpFoundation\Response;

/**
 * symfony/http-foundation (CVE-2026-149603) zaifligidan himoya: soxta multipart
 * so'rov FileBag'da serverdagi istalgan faylga ishora qiluvchi "yuklangan fayl"
 * yaratishi mumkin. Haqiqatan PHP orqali yuklanmagan (is_uploaded_file) fayl
 * bo'lsa, so'rov rad etiladi.
 */
class RejectForgedUploads
{
    public function handle(Request $request, Closure $next): Response
    {
        foreach (Arr::flatten($request->allFiles()) as $file) {
            if ($file instanceof UploadedFile && $file->getError() === UPLOAD_ERR_OK && ! $file->isValid()) {
                abort(400);
            }
        }

        return $next($request);
    }
}
