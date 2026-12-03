<?php

namespace App\Http\Middleware;

use App\Models\Merchant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tashqi loyihani `Authorization: Bearer <api_key>` (yoki `X-Api-Key`)
 * sarlavhasi orqali aniqlaydi va uni request atributiga joylaydi.
 */
class AuthenticateMerchant
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->bearerToken() ?: $request->header('X-Api-Key');

        $merchant = $apiKey ? Merchant::findActiveByApiKey($apiKey) : null;

        if (! $merchant) {
            return response()->json(['message' => "API kalit noto'g'ri yoki faol emas."], 401);
        }

        $request->attributes->set('merchant', $merchant);

        return $next($request);
    }
}
