<?php

namespace App\Services;

use App\Contracts\Purchasable;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Pullik materiallar (kitob, dars, test) himoyasi — qaysi foydalanuvchi
 * uchun himoya yoqilishi va fayl baytlari faqat sayt ichidagi himoyalangan
 * ko'ruvchi (viewer) orqali olinishi shu yerda hal qilinadi.
 *
 * Muallif (o'qituvchi) va admin o'z materialini cheklovsiz ko'radi; bepul
 * material himoyalanmaydi (u ochiq katalogda ham bor).
 */
class ContentProtection
{
    /**
     * Himoyalangan ko'ruvchi (pdf.js) fayl so'raganda yuboradigan sarlavha.
     * Brauzer manzil satriga havolani yozib ochganda (yoki "Saqlash" orqali)
     * bu sarlavha yuborilmaydi — shu bilan to'g'ridan-to'g'ri yuklab olish yopiladi.
     */
    public const VIEWER_HEADER = 'X-DarsQil-Viewer';

    public function isProtectedFor(?User $viewer, Purchasable $purchasable, ?int $ownerId): bool
    {
        if ($purchasable->isFree()) {
            return false;
        }

        return ! $this->isOwnerOrAdmin($viewer, $ownerId);
    }

    public function isLessonProtectedFor(?User $viewer, Lesson $lesson): bool
    {
        if ($lesson->isFreePreview() || ! $lesson->section) {
            return false;
        }

        return $this->isProtectedFor($viewer, $lesson->section, (int) $lesson->user_id);
    }

    public function isOwnerOrAdmin(?User $viewer, ?int $ownerId): bool
    {
        return $viewer !== null
            && ($viewer->hasRole('admin') || ($ownerId !== null && (int) $viewer->id === $ownerId));
    }

    /**
     * Fayl baytlari himoyalangan ko'ruvchidan so'ralganmi: maxsus sarlavha bor
     * va so'rov sahifa sifatida ochilmayapti (manzil satri, yangi tab, yuklab olish).
     */
    public function isViewerRequest(Request $request): bool
    {
        $destination = strtolower((string) $request->header('Sec-Fetch-Dest', ''));

        if (in_array($destination, ['document', 'iframe', 'frame', 'embed', 'object'], true)) {
            return false;
        }

        return $request->header(self::VIEWER_HEADER) === '1';
    }

    /**
     * Rasm/sahifa ustiga chiqadigan suv belgisi matni — skrinshot yoki ekran
     * yozuvi tarqalsa, kimning hisobidan olinganini aniqlash uchun.
     */
    public function watermarkFor(User $viewer): string
    {
        return trim($viewer->name).' · ID '.$viewer->id.' · darsqil.uz';
    }

    /**
     * Himoyalangan sahifa javobiga qo'shiladigan sarlavhalar: keshlanmaydi,
     * boshqa saytlarga iframe qilib qo'yilmaydi, havola manbasi oshkor bo'lmaydi.
     *
     * @return array<string, string>
     */
    public function responseHeaders(): array
    {
        return [
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Content-Security-Policy' => "frame-ancestors 'self'",
            'Referrer-Policy' => 'same-origin',
            'X-Robots-Tag' => 'noindex, nofollow',
        ];
    }
}
