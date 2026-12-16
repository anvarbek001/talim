<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Claude konnektori qo'llanmasi: claude.ai'ga DarsQil'ni qanday ulash va kim ulay olishi.
 */
class ClaudeGuideController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('ai.claude-guide', [
            'isTeacher' => $user->hasRole('teacher'),
            'canConnect' => $user->canConnectClaude(),
            'connectorUrl' => url('/mcp'),
            'upgradeUrl' => $user->aiUpgradeUrl(),
        ]);
    }
}
