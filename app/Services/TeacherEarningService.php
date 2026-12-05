<?php

namespace App\Services;

use App\Contracts\Purchasable;
use App\Contracts\TeacherOwned;
use App\Models\DtmTest;
use App\Models\LanguageExamTest;
use App\Models\Purchase;
use App\Models\SertifikatTest;
use App\Models\TeacherEarning;
use App\Models\TeacherPayout;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;

/**
 * O'qituvchi daromadlari: resursi sotilganda balansiga avtomatik qo'shish
 * va admin pul berganda (payout) balansdan yechish.
 */
class TeacherEarningService
{
    /**
     * Xarid qilingan material egasi bo'lgan o'qituvchi. Platforma tariflari
     * (GroupPlan, GamePlan) va o'qituvchi bo'lmagan egalar uchun null.
     */
    public function ownerOf(Purchasable $purchasable): ?User
    {
        $ownerId = match (true) {
            $purchasable instanceof TeacherOwned => $purchasable->teacherId(),
            $purchasable instanceof User => $purchasable->id,
            $purchasable instanceof DtmTest,
            $purchasable instanceof SertifikatTest,
            $purchasable instanceof LanguageExamTest => $purchasable->user_id,
            default => null,
        };

        if ($ownerId === null) {
            return null;
        }

        $owner = $purchasable instanceof User ? $purchasable : User::find($ownerId);

        return $owner?->hasRole('teacher') ? $owner : null;
    }

    public function teacherShare(int $price): int
    {
        $percent = max(0, min(100, (int) config('payments.teacher_share_percent', 100)));

        return intdiv($price * $percent, 100);
    }

    /**
     * Xarid uchun o'qituvchi hisobiga ulushini qo'shadi. Chaqiruvchi
     * tranzaksiya ichida ishlatishi kerak (balans va yozuv birga saqlansin).
     */
    public function creditForPurchase(Purchase $purchase, Purchasable $purchasable, int $price, string $source): ?TeacherEarning
    {
        $teacher = $this->ownerOf($purchasable);

        if ($teacher === null || $teacher->id === $purchase->user_id || $price <= 0) {
            return null;
        }

        $amount = $this->teacherShare($price);

        if ($amount <= 0) {
            return null;
        }

        User::whereKey($teacher->id)->increment('balance', $amount);

        return TeacherEarning::create([
            'teacher_id' => $teacher->id,
            'buyer_id' => $purchase->user_id,
            'purchase_id' => $purchase->id,
            'purchasable_type' => $purchasable::class,
            'purchasable_id' => $purchasable->getKey(),
            'price' => $price,
            'amount' => $amount,
            'source' => $source,
        ]);
    }

    public function totalEarned(int $teacherId): int
    {
        return (int) TeacherEarning::where('teacher_id', $teacherId)->sum('amount');
    }

    public function totalPaidOut(int $teacherId): int
    {
        return (int) TeacherPayout::where('teacher_id', $teacherId)->sum('amount');
    }

    /**
     * Admin berishi mumkin bo'lgan summa: hali berilmagan daromad, lekin
     * joriy balansdan oshmaydi (o'qituvchi uning bir qismini sarflagan bo'lishi mumkin).
     */
    public function withdrawable(User $teacher): int
    {
        $unpaid = $this->totalEarned($teacher->id) - $this->totalPaidOut($teacher->id);

        return max(0, min($unpaid, (int) $teacher->balance));
    }

    /**
     * Admin o'qituvchiga pul berganini qayd etadi va balansdan yechadi.
     *
     * @throws Exception
     */
    public function recordPayout(User $teacher, User $admin, int $amount, ?string $note = null): TeacherPayout
    {
        return DB::transaction(function () use ($teacher, $admin, $amount, $note) {
            $lockedTeacher = User::whereKey($teacher->id)->lockForUpdate()->firstOrFail();

            if ($amount <= 0 || $amount > $this->withdrawable($lockedTeacher)) {
                throw new Exception("Bu summani berib bo'lmaydi — o'qituvchining berilmagan daromadi yetarli emas.", 422);
            }

            $lockedTeacher->decrement('balance', $amount);

            return TeacherPayout::create([
                'teacher_id' => $lockedTeacher->id,
                'admin_id' => $admin->id,
                'amount' => $amount,
                'note' => $note,
            ]);
        });
    }
}
