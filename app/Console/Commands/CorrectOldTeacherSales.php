<?php

namespace App\Console\Commands;

use App\Models\Sale;
use App\Models\TeacherEarning;
use App\Models\User;
use App\Services\TeacherEarningService;
use App\Support\SaleFees;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * 3% qoidasidan oldin o'qituvchiga 100% o'tkazilgan sotuvlarni to'g'rilaydi:
 * Click va soliq ulushi o'qituvchi balansidan qaytariladi. Standart holatda
 * faqat ro'yxatni ko'rsatadi. Qayta ishga tushirish xavfsiz: to'g'rilangan
 * sotuv ikkinchi marta olinmaydi.
 */
class CorrectOldTeacherSales extends Command
{
    protected $signature = 'sales:correct-old
        {--apply : Balans va yozuvlarni haqiqatda o\'zgartirish}
        {--debt : Puli allaqachon berilgan yoki sarflangan sotuvlarni ham to\'g\'rilash (balans manfiyga tushadi, keyingi daromaddan ushlanadi)}';

    protected $description = "Eski o'qituvchi sotuvlaridan Click va soliq ulushini (3%) ayiradi";

    public function handle(TeacherEarningService $earningServ): int
    {
        $apply = (bool) $this->option('apply');
        $debt = (bool) $this->option('debt');
        $rows = [];
        $total = 0;

        foreach (TeacherEarning::with('teacher')->oldest('id')->lazy() as $earning) {
            if ($this->excess($earning) <= 0) {
                continue;
            }

            $excess = $this->excess($earning);
            $corrected = $apply
                ? DB::transaction(fn (): bool => $this->correct($earning, $earningServ, $debt))
                : $debt || $earningServ->withdrawable($earning->teacher) >= $excess;

            $total += $corrected ? $excess : 0;
            $rows[] = [
                $earning->created_at?->format('d.m.Y'),
                $earning->teacher->name,
                $earning->price,
                $earning->price - $this->fees($earning->price),
                $excess,
                $corrected ? ($apply ? "To'g'rilandi" : "To'g'rilanadi") : 'Qoldirildi: balans yetarli emas yoki pul berilgan',
            ];
        }

        if ($rows === []) {
            $this->info("To'g'rilanadigan eski sotuv yo'q.");

            return self::SUCCESS;
        }

        $this->table(['Sana', "O'qituvchi", 'Narxi', "O'qituvchiga", 'Ayriladi', 'Holat'], $rows);

        if ($apply) {
            $this->clearStatistics();
            $this->info('Balanslardan jami '.number_format($total, 0, '.', ' ')." so'm ayrildi.");
        } else {
            $this->warn("Hech narsa o'zgarmadi. Jami ".number_format($total, 0, '.', ' ')." so'm ayirish uchun: php artisan sales:correct-old --apply".($debt ? ' --debt' : ''));
        }

        return self::SUCCESS;
    }

    /**
     * O'qituvchi o'zi to'ldirgan puldan olinmasligi uchun faqat hali berilmagan daromaddan ayriladi.
     * `$debt` bo'lsa, yetmagan qismi manfiy balans (qarz) bo'lib qoladi.
     */
    protected function correct(TeacherEarning $earning, TeacherEarningService $earningServ, bool $debt): bool
    {
        $teacher = User::whereKey($earning->teacher_id)->lockForUpdate()->firstOrFail();
        $earning = TeacherEarning::whereKey($earning->id)->lockForUpdate()->firstOrFail();
        $excess = $this->excess($earning);

        if ($excess <= 0 || (! $debt && $earningServ->withdrawable($teacher) < $excess)) {
            return false;
        }

        $sale = Sale::where($earning->only(['teacher_id', 'buyer_id', 'purchasable_type', 'purchasable_id', 'price', 'source']))
            ->where('teacher_amount', $earning->amount)
            ->where('created_at', $earning->created_at)
            ->first();

        $teacher->decrement('balance', $excess);
        $earning->decrement('amount', $excess);
        $sale?->update([
            'teacher_amount' => $sale->teacher_amount - $excess,
            'platform_amount' => $sale->platform_amount + $excess,
        ]);

        return true;
    }

    protected function excess(TeacherEarning $earning): int
    {
        return $earning->amount - ($earning->price - $this->fees($earning->price));
    }

    protected function fees(int $price): int
    {
        return SaleFees::clickFee($price) + SaleFees::tax($price);
    }

    protected function clearStatistics(): void
    {
        Cache::forget('admin.stats.overview.v2');

        foreach (range(1, 12) as $months) {
            Cache::forget("admin.stats.monthly_revenue.v2.{$months}");
        }
    }
}
