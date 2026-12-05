<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pullik o'yinlar (App\Enums\GameType) faqat "Qiziqarli darslar" obunasi
 * faol bo'lsa ochiladi — aks holda o'yinlar sahifasidagi obuna bo'limiga qaytaradi.
 */
class EnsureGamesSubscription
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->canUsePremiumGames()) {
            return redirect()->to(route('interesting.index').'#obuna')
                ->with('error', "Bu o'yin obuna orqali ochiladi. Oylik obunani faollashtiring.");
        }

        return $next($request);
    }
}
