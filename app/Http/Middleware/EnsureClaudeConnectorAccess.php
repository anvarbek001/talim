<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureClaudeConnectorAccess
{
    /**
     * Claude konnektori (/mcp) faqat Premium o'qituvchi, obunasi faol o'quvchi va
     * admin uchun. Obuna tugasa ulangan Claude ham ishlashdan to'xtaydi.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user instanceof User && $user->canConnectClaude()) {
            return $next($request);
        }

        return response()->json([
            'jsonrpc' => '2.0',
            'id' => $request->input('id'),
            'error' => [
                'code' => -32001,
                'message' => __("Claude konnektori faqat Premium o'qituvchilar va obunasi faol o'quvchilar uchun. Obunani darsqil.uz saytida faollashtiring."),
            ],
        ], 403);
    }
}
