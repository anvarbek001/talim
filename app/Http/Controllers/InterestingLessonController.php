<?php

namespace App\Http\Controllers;

use App\Enums\GameType;
use App\Models\GamePlan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InterestingLessonController extends Controller
{
    /**
     * O'yinlar ro'yxati: Anagramma va Ha/Yo'q bepul, qolganlari
     * "Qiziqarli darslar" oylik obunasi bilan ochiladi.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('universities.interesting.index', [
            'premiumGames' => GameType::cases(),
            'plan' => GamePlan::current(),
            'subscription' => $user->activeGamesSubscription() ?? $user->activeAllAccessPurchase(),
            'canUsePremiumGames' => $user->canUsePremiumGames(),
            'showSubscription' => ! $user->isUniversityUser(),
            'balance' => (int) $user->balance,
        ]);
    }
}
