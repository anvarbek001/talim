<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAiEnabled
{
    /**
     * SI bo'limi admin SI'ni yoqqanda (Setting::aiEnabled), obunachiga yoki foydalanuvchi
     * o'z Claude kalitini ulaganda ochiladi.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->canUseAi() ?? Setting::aiEnabled(), 404);

        return $next($request);
    }
}
