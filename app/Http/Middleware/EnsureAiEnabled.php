<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAiEnabled
{
    /**
     * SI bo'limi platforma SI'si yoqilganda (features.ai_enabled) yoki foydalanuvchi
     * o'z Claude kalitini ulaganda ochiladi.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->canUseAi() ?? (bool) config('features.ai_enabled'), 404);

        return $next($request);
    }
}
