<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAiEnabled
{
    /**
     * SI bo'limi admin SI'ni yoqqan bo'lsa faqat obunachiga (Premium o'qituvchi yoki
     * obunasi bor o'quvchi), shuningdek adminga va o'z Claude kalitini ulaganga ochiladi.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->canUseAi() ?? false, 404);

        return $next($request);
    }
}
