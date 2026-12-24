<?php

namespace App\Http\Controllers;

use App\Enums\GameType;
use App\Models\AllAccessPlan;
use App\Models\GamePlan;
use App\Models\GroupPlan;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * O'qituvchi paneli → "Tariflar": barcha pullik xizmatlar (Premium paket,
 * guruh tariflari, qiziqarli darslar obunasi) va ularning narxlari bitta
 * sahifada. Premium paket hammasini bitta oylik to'lov bilan ochadi.
 */
class TeacherPlanController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = $request->user();
        abort_unless($teacher->hasRole('teacher'), 403);

        $bundle = AllAccessPlan::current();
        $gamePlan = GamePlan::current();
        $liveEnabled = (bool) config('features.live_lessons_enabled');
        $groupLimitsEnabled = Setting::groupLimitsEnabled();
        $groupPlans = $liveEnabled && $groupLimitsEnabled ? GroupPlan::orderBy('max_groups')->get() : collect();

        // Paket ichidagi xizmatlarni alohida sotib olganda qancha bo'lardi.
        $matchingGroupPlan = $groupPlans->firstWhere('max_groups', '>=', $bundle->max_groups) ?? $groupPlans->last();
        $separateTotal = (int) $gamePlan->price + (int) ($matchingGroupPlan?->price ?? 0);

        return view('teacher.plans.index', [
            'bundle' => $bundle,
            'bundlePurchase' => $teacher->activeAllAccessPurchase(),
            'gamePlan' => $gamePlan,
            'gamesSubscription' => $teacher->activeGamesSubscription(),
            'premiumGamesCount' => count(GameType::cases()),
            'groupPlans' => $groupPlans,
            'activeGroupPlan' => $liveEnabled ? $teacher->activeGroupPlan() : null,
            'liveEnabled' => $liveEnabled,
            'groupLimitsEnabled' => $groupLimitsEnabled,
            'separateTotal' => $separateTotal,
            'savings' => max(0, $separateTotal - (int) $bundle->price),
            'balance' => (int) $teacher->balance,
        ]);
    }
}
