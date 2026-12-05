<?php

namespace App\Http\Controllers;

use App\Models\GameItem;
use App\Models\GameResult;
use App\Models\GameSet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * O'quvchilar QR kod/havola orqali (ro'yxatdan o'tmasdan) o'ynaydigan sahifa.
 * O'qituvchining obunasi tugasa, havola vaqtincha ishlamaydi.
 */
class GamePlayController extends Controller
{
    public function show(string $token): View
    {
        $set = GameSet::with('user')->where('token', $token)->firstOrFail();

        return view('games.play', [
            'set' => $set,
            'game' => $set->game,
            'token' => $token,
            'teacher' => $set->user,
            'isAvailable' => $set->user->canUsePremiumGames(),
            'items' => $set->items()->get()->map(fn (GameItem $item) => $item->data)->shuffle()->values(),
        ]);
    }

    public function finish(Request $request, string $token): JsonResponse
    {
        $set = GameSet::with('user')->where('token', $token)->firstOrFail();
        abort_unless($set->user->canUsePremiumGames(), 403);

        $data = $request->validate([
            'player_name' => ['required', 'string', 'min:2', 'max:60'],
            'score' => ['required', 'integer', 'min:0', 'max:100000'],
            'total' => ['required', 'integer', 'min:1', 'max:500'],
            'correct' => ['required', 'integer', 'min:0', 'lte:total'],
            'wrong_answers' => ['nullable', 'array', 'max:200'],
            'wrong_answers.*.prompt' => ['required', 'string', 'max:300'],
            'wrong_answers.*.answer' => ['nullable', 'string', 'max:200'],
            'wrong_answers.*.correct' => ['required', 'string', 'max:200'],
        ]);

        GameResult::create([
            ...$data,
            'wrong_answers' => $data['wrong_answers'] ?? [],
            'game_set_id' => $set->id,
        ]);

        return response()->json(['ok' => true]);
    }
}
