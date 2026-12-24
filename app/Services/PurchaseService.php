<?php

namespace App\Services;

use App\Contracts\Purchasable;
use App\Contracts\Subscribable;
use App\Contracts\TeacherOwned;
use App\Models\Purchase;
use App\Models\TeacherEarning;
use App\Models\User;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PurchaseService
{
    public function __construct(protected SaleService $saleServ) {}

    /**
     * Buys $purchasable for $user using their platform balance — deducts the
     * price and creates (or renews) the Purchase row atomically. Throws if
     * the item is free (nothing to buy) or the balance can't cover the price.
     *
     * Subscribable items (Section, Book, a teacher's own subscription) grant
     * $months months of access for $months × the monthly price — an existing
     * but expired purchase gets re-charged at the *current* price.
     * A still-active purchase is returned as-is (idempotent, no double charge).
     */
    public function purchase(User $user, Purchasable $purchasable, int $months = 1): Purchase
    {
        $findExisting = fn (): ?Purchase => Purchase::where('user_id', $user->id)
            ->where('purchasable_type', $purchasable::class)
            ->where('purchasable_id', $purchasable->id)
            ->first();

        $existing = $findExisting();

        if ($existing?->isActive()) {
            return $existing;
        }

        if ($purchasable->isFree()) {
            throw new Exception('Bu material bepul — xarid qilish shart emas', 422);
        }

        $isSubscribable = $purchasable instanceof Subscribable;
        $months = $isSubscribable ? max(1, min(Purchase::MAX_MONTHS, $months)) : 1;
        $total = (int) $purchasable->price * $months;

        return DB::transaction(function () use ($user, $purchasable, $findExisting, $isSubscribable, $months, $total) {
            // Balansni tekshirish va yechish paytida poyga holatiga (race
            // condition) yo'l qo'ymaslik uchun qatorni qulflab olamiz.
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->first();

            // Tugma ikki marta bosilgan bo'lsa, birinchi so'rov shu orada xaridni
            // yozib ulgurgan — pul qayta yechilmaydi.
            $existing = $findExisting();

            if ($existing?->isActive()) {
                return $existing;
            }

            if ($lockedUser->balance < $total) {
                throw new Exception("Balansingizda mablag' yetarli emas. Avval hisobingizni to'ldiring.", 422);
            }

            $lockedUser->decrement('balance', $total);

            $attributes = [
                'price' => $total,
                'expires_at' => $isSubscribable ? Purchase::expiryAfter($existing, $months) : null,
            ];

            if ($existing) {
                $existing->update($attributes);
                $purchase = $existing->fresh();
            } else {
                $purchase = Purchase::create([
                    'user_id' => $user->id,
                    'purchasable_type' => $purchasable::class,
                    'purchasable_id' => $purchasable->id,
                    ...$attributes,
                ]);
            }

            // Sotuv qayd etiladi; o'qituvchi resursi bo'lsa — ulushi avtomatik hisobiga tushadi.
            $this->saleServ->record($purchase, $purchasable, $total, TeacherEarning::SOURCE_BALANCE);

            return $purchase;
        });
    }

    /**
     * True when $user can open $purchasable right now — either they bought
     * it directly (still-active purchase), it's free, or — for content that
     * belongs to a teacher (Section, Book) — they hold an active monthly
     * subscription to that teacher instead.
     */
    public function hasAccess(User $user, Purchasable $purchasable): bool
    {
        if ($purchasable->isFree() || $purchasable->isPurchasedBy($user)) {
            return true;
        }

        if ($purchasable instanceof TeacherOwned) {
            return $this->hasActiveTeacherSubscription($user, $purchasable->teacherId());
        }

        return false;
    }

    /**
     * O'quvchining hozir amal qilib turgan o'qituvchi obunalari, o'qituvchi id'si bo'yicha.
     *
     * @return Collection<int, Purchase>
     */
    public function activeTeacherSubscriptions(int $studentId): Collection
    {
        return Purchase::where('user_id', $studentId)
            ->where('purchasable_type', User::class)
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->get()
            ->keyBy('purchasable_id');
    }

    public function hasActiveTeacherSubscription(User $student, int $teacherId): bool
    {
        return Purchase::where('user_id', $student->id)
            ->where('purchasable_type', User::class)
            ->where('purchasable_id', $teacherId)
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->exists();
    }
}
