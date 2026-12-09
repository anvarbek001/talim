<?php

namespace App\Http\Controllers;

use App\Enums\SuggestionStatus;
use App\Http\Requests\StoreSuggestionRequest;
use App\Jobs\NotifyTelegramAdmins;
use App\Models\Suggestion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

/**
 * Panel navbaridagi "Taklif / kamchilik" tugmasidan kelgan xabarni saqlaydi
 * va Telegram botdagi adminlarga darhol yuboradi.
 */
class SuggestionController extends Controller
{
    public function store(StoreSuggestionRequest $request): JsonResponse|RedirectResponse
    {
        $suggestion = Suggestion::create([
            ...$request->safe()->only(['type', 'message', 'page_url']),
            'user_id' => $request->user()->id,
            'status' => SuggestionStatus::New,
        ]);

        NotifyTelegramAdmins::dispatchAfterResponse(NotifyTelegramAdmins::NEW_SUGGESTION, $suggestion->id);

        $message = 'Rahmat! Xabaringiz administratorga yuborildi.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 201);
        }

        return back()->with('suggestion_success', $message);
    }
}
