<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureClaudeConnectEnabled
{
    /**
     * "Claude ulash" bo'limi vaqtincha yopiq bo'lsa, unga havola orqali
     * kirishni ham 404 bilan to'xtatadi — config('features.claude_connect_enabled')
     * true bo'lganda qayta ochiladi.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(config('features.claude_connect_enabled'), 404);

        return $next($request);
    }
}
