<?php

namespace App\Http\Controllers;

use App\Enums\GameType;
use App\Models\GameItem;
use App\Models\GameSet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * O'qituvchi paneli → Qiziqarli darslar → pullik o'yinlar: to'plamlar,
 * ularning elementlari (savol, juftlik, so'z...) va QR havolasi.
 * Barcha 10 ta o'yin uchun umumiy — farqi faqat GameType::fields().
 */
class GameSetController extends Controller
{
    public function index(Request $request, GameType $game): View
    {
        $sets = GameSet::where('user_id', $request->user()->id)
            ->where('game', $game)
            ->withCount(['items', 'results'])
            ->latest()
            ->get();

        return view('games.index', compact('game', 'sets'));
    }

    public function store(Request $request, GameType $game): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100']], [
            'name.required' => "To'plam nomini kiriting.",
        ]);

        $set = GameSet::create([
            'user_id' => $request->user()->id,
            'game' => $game,
            'name' => $data['name'],
            'token' => Str::random(32),
        ]);

        return redirect()->route('games.sets.show', $set)->with('success', __("To'plam yaratildi. Endi elementlarni qo'shing."));
    }

    public function show(Request $request, GameSet $gameSet): View
    {
        $this->authorizeOwner($request, $gameSet);

        $items = $gameSet->items()->latest()->paginate(20, ['*'], 'items_page')->withQueryString();
        $results = $gameSet->results()->orderByDesc('score')->latest()
            ->paginate(20, ['*'], 'results_page')->withQueryString();

        return view('games.show', [
            'set' => $gameSet,
            'game' => $gameSet->game,
            'items' => $items,
            'results' => $results,
            'playUrl' => route('games.play', $gameSet->token),
        ]);
    }

    public function destroy(Request $request, GameSet $gameSet): RedirectResponse
    {
        $this->authorizeOwner($request, $gameSet);
        $game = $gameSet->game;
        $gameSet->delete();

        return redirect()->route('games.index', $game)->with('success', __("To'plam o'chirildi."));
    }

    public function regenerate(Request $request, GameSet $gameSet): RedirectResponse
    {
        $this->authorizeOwner($request, $gameSet);
        $gameSet->update(['token' => Str::random(32)]);

        return back()->with('success', __('Yangi havola yaratildi. Eski QR kod endi ishlamaydi.'));
    }

    public function storeItem(Request $request, GameSet $gameSet): RedirectResponse
    {
        $this->authorizeOwner($request, $gameSet);
        $data = $this->validatedItem($request, $gameSet);

        $gameSet->items()->create(['data' => $data]);

        return back()->with('success', __(":item qo'shildi.", ['item' => __($gameSet->game->itemLabel())]));
    }

    public function updateItem(Request $request, GameItem $gameItem): RedirectResponse
    {
        $this->authorizeOwner($request, $gameItem->gameSet);
        $data = $this->validatedItem($request, $gameItem->gameSet, $gameItem);

        $gameItem->update(['data' => $data]);

        return back()->with('success', __(':item yangilandi.', ['item' => __($gameItem->gameSet->game->itemLabel())]));
    }

    public function destroyItem(Request $request, GameItem $gameItem): RedirectResponse
    {
        $this->authorizeOwner($request, $gameItem->gameSet);
        $gameItem->delete();

        return back()->with('success', __(":item o'chirildi.", ['item' => __($gameItem->gameSet->game->itemLabel())]));
    }

    protected function authorizeOwner(Request $request, GameSet $gameSet): void
    {
        abort_unless($gameSet->user_id === $request->user()->id, 403);
    }

    /**
     * @return array<string, string>
     */
    protected function validatedItem(Request $request, GameSet $gameSet, ?GameItem $editing = null): array
    {
        $game = $gameSet->game;
        $data = $game->normalize(
            $request->validate($game->rules(), $game->messages(), $game->attributeNames())
        );

        // "Guruhlarga ajrating" o'yinida ekranga 4 tadan ortiq guruh sig'maydi.
        if ($game === GameType::Sort) {
            $categories = $gameSet->items()
                ->when($editing, fn ($query) => $query->whereKeyNot($editing->id))
                ->get()
                ->toBase()
                ->map(fn (GameItem $item) => mb_strtolower($item->data['category'] ?? ''))
                ->push(mb_strtolower($data['category']))
                ->unique();

            if ($categories->count() > 4) {
                throw ValidationException::withMessages(['category' => "Ko'pi bilan 4 ta turli guruh bo'lishi mumkin."]);
            }
        }

        return $data;
    }
}
