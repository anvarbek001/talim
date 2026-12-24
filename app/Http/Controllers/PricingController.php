<?php

namespace App\Http\Controllers;

use App\Models\AllAccessPlan;
use App\Models\GamePlan;
use App\Models\GroupPlan;
use App\Models\Section;
use App\Models\Setting;
use App\Models\User;
use App\Services\Ai\AiUsageLimiter;
use App\Services\PublicCatalogService;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

/**
 * Ochiq "Narxlar" sahifasi: o'quvchi uchun nima bepul / nima pullik,
 * o'qituvchi tariflari (Premium, guruh, o'yinlar). Narxlar admin
 * panelidan o'zgaradi, shuning uchun bazadan olinadi (qisqa kesh bilan).
 */
class PricingController extends Controller
{
    public function index(PublicCatalogService $catalog): View
    {
        $data = Cache::remember('catalog:pricing', now()->addMinutes(PublicCatalogService::CACHE_MINUTES), function () use ($catalog): array {
            $teacherIds = $catalog->publicTeachers()->pluck('id');

            return [
                'premium' => AllAccessPlan::query()->oldest('id')->first(),
                'gamePlan' => GamePlan::query()->oldest('id')->first(),
                'groupPlans' => GroupPlan::query()->orderBy('price')->get(),
                'subscriptionRange' => [
                    'min' => (int) User::whereIn('id', $teacherIds)->where('subscription_price', '>', 0)->min('subscription_price'),
                    'max' => (int) User::whereIn('id', $teacherIds)->where('subscription_price', '>', 0)->max('subscription_price'),
                ],
                'sectionRange' => [
                    'min' => (int) Section::where('price', '>', 0)->min('price'),
                    'max' => (int) Section::where('price', '>', 0)->max('price'),
                ],
            ];
        });

        $groupLimitsEnabled = Setting::groupLimitsEnabled();

        if (! $groupLimitsEnabled) {
            $data['groupPlans'] = collect();
        }

        return view('pricing.index', $data + [
            'groupLimitsEnabled' => $groupLimitsEnabled,
            'freeGroupSlots' => User::FREE_GROUP_SLOTS,
            'freeLiveMinutes' => $groupLimitsEnabled ? (int) config('livekit.free_monthly_minutes') : 0,
            'aiDailyLimit' => AiUsageLimiter::DAILY_LIMIT,
        ]);
    }
}
