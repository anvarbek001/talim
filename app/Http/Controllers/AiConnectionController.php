<?php

namespace App\Http\Controllers;

use App\Exceptions\AiException;
use App\Services\Ai\ClaudeClientFactory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Foydalanuvchi o'z Claude API kalitini ulaydi yoki uzadi.
 */
class AiConnectionController extends Controller
{
    public function __construct(protected ClaudeClientFactory $claude) {}

    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('ai.connection', [
            'isConnected' => $user->hasOwnClaudeKey(),
            'connectedAt' => $user->claude_connected_at,
            'maskedKey' => $user->hasOwnClaudeKey() ? $this->mask($user->claude_api_key) : null,
            'model' => config('services.anthropic.model'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'claude_api_key' => ['required', 'string', 'starts_with:sk-ant-', 'max:255'],
        ], [
            'claude_api_key.required' => 'API kalitni kiriting.',
            'claude_api_key.starts_with' => 'Claude API kaliti "sk-ant-" bilan boshlanadi. Kalitni Claude Console\'dan nusxalang.',
        ]);

        $apiKey = trim($validated['claude_api_key']);

        try {
            $this->claude->make($apiKey)->verify();
        } catch (AiException $exception) {
            throw ValidationException::withMessages(['claude_api_key' => $exception->getMessage()]);
        }

        $request->user()->forceFill([
            'claude_api_key' => $apiKey,
            'claude_connected_at' => now(),
        ])->save();

        return redirect()->route('ai-connection.edit')->with('success', __('Claude ulandi! Endi SI funksiyalari sizning Claude kalitingiz orqali ishlaydi.'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->user()->forceFill([
            'claude_api_key' => null,
            'claude_connected_at' => null,
        ])->save();

        return redirect()->route('ai-connection.edit')->with('success', __("Claude kaliti o'chirildi."));
    }

    protected function mask(string $apiKey): string
    {
        return mb_substr($apiKey, 0, 10).'…'.mb_substr($apiKey, -4);
    }
}
