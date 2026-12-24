<?php

namespace App\Http\Controllers;

use App\Models\AllAccessPlan;
use App\Models\GroupPlan;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GroupPlanController extends Controller
{
    public static function middleware(): array
    {
        return ['auth', 'live.enabled'];
    }

    public function index(): View|RedirectResponse
    {
        // Cheklov o'chiq paytda guruh tarifi hech narsa bermaydi — sotilmaydi.
        if (! Setting::groupLimitsEnabled()) {
            return redirect()->route('groups.index');
        }

        $plans = GroupPlan::orderBy('max_groups')->get();
        $activePlan = Auth::user()->activeGroupPlan();
        $slotsUsed = Auth::user()->groupSlotsUsed();
        $bundlePurchase = Auth::user()->activeAllAccessPurchase();
        $bundle = AllAccessPlan::current();

        return view('teacher.group-plans.index', compact('plans', 'activePlan', 'slotsUsed', 'bundlePurchase', 'bundle'));
    }
}
