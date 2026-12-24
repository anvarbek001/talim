<?php

namespace App\Http\Controllers;

use App\Models\AllAccessPlan;
use App\Models\Book;
use App\Models\DtmTest;
use App\Models\GamePlan;
use App\Models\GroupPlan;
use App\Models\LanguageExamTest;
use App\Models\Purchase;
use App\Models\Section;
use App\Models\SertifikatTest;
use App\Models\User;
use App\Services\PurchaseService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Auth;

class StudentPurchaseController extends Controller implements HasMiddleware
{
    protected const TYPE_MAP = [
        'section' => Section::class,
        'dtm' => DtmTest::class,
        'sertifikat' => SertifikatTest::class,
        'language_exam' => LanguageExamTest::class,
        'book' => Book::class,
        // O'qituvchining o'ziga obuna bo'lish — barcha bo'lim/kitoblarini ochadi.
        'teacher' => User::class,
        // O'qituvchi uchun guruh (jonli darslar) tarifi — nomiga qaramay
        // xaridor har qanday rolda bo'lishi mumkin (PurchaseService rolga
        // bog'liq emas), shuning uchun shu umumiy controller qayta ishlatiladi.
        'group_plan' => GroupPlan::class,
        // "Qiziqarli darslar" oylik obunasi (o'qituvchilar uchun).
        'game_plan' => GamePlan::class,
        // "Premium paket" — o'qituvchining barcha pullik xizmatlari bitta obunada.
        'all_access' => AllAccessPlan::class,
    ];

    public function __construct(protected PurchaseService $purchaseServ) {}

    public static function middleware(): array
    {
        return ['auth'];
    }

    public function store(Request $request, string $type, int $id)
    {
        $request->validate(['months' => Purchase::monthsRules()]);
        $months = $request->integer('months', 1);

        $class = self::TYPE_MAP[$type] ?? null;

        abort_if($class === null, 404);

        $purchasable = $class::findOrFail($id);

        if ($type === 'teacher') {
            abort_unless($purchasable->hasRole('teacher'), 404);
        }

        try {
            $this->purchaseServ->purchase(Auth::user(), $purchasable, $months);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', match ($type) {
            'teacher' => "O'qituvchiga obuna {$months} oyga muvaffaqiyatli amalga oshirildi",
            'game_plan' => "Obuna faollashtirildi — barcha o'yinlar {$months} oyga ochildi",
            'all_access' => "Premium paket faollashtirildi — barcha pullik xizmatlar {$months} oyga ochildi",
            default => 'Xarid muvaffaqiyatli amalga oshirildi',
        });
    }
}
