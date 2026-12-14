<?php

namespace App\Http\Controllers;

use App\Enums\GameType;
use App\Exceptions\AiException;
use App\Models\AnagrammaGroup;
use App\Models\GameItem;
use App\Models\GameSet;
use App\Models\YesNoGroup;
use App\Services\Ai\AiGameGenerator;
use App\Services\Ai\AiUsageLimiter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * "SI bilan to'ldirish": o'yin to'plamiga (pullik o'yinlar, anagramma, ha/yo'q)
 * mavzu bo'yicha elementlarni SI tuzib qo'shadi. Qo'shilganlarni o'qituvchi
 * odatdagidek tahrirlashi yoki o'chirishi mumkin.
 */
class AiGameController extends Controller
{
    public const HOURLY_LIMIT = 20;

    public function __construct(protected AiGameGenerator $generator, protected AiUsageLimiter $limiter) {}

    public function fillGameSet(Request $request, GameSet $gameSet): RedirectResponse
    {
        abort_unless($gameSet->user_id === $request->user()->id, 403);

        $existingCategories = $gameSet->game === GameType::Sort
            ? $gameSet->items()->get()->map(fn (GameItem $item) => (string) ($item->data['category'] ?? ''))->filter()->unique()->values()->all()
            : [];

        return $this->fill($request, $gameSet->game->value, function (array $items) use ($gameSet) {
            $gameSet->items()->createMany(array_map(fn (array $data) => ['data' => $data], $items));
        }, $gameSet->game->itemLabel(), $existingCategories);
    }

    public function fillAnagramma(Request $request, AnagrammaGroup $group): RedirectResponse
    {
        abort_unless($group->user_id === $request->user()->id, 403);

        return $this->fill($request, AiGameGenerator::ANAGRAMMA, function (array $items) use ($group, $request) {
            $group->anagrams()->createMany(array_map(fn (array $data) => $data + ['user_id' => $request->user()->id], $items));
        }, "So'z");
    }

    public function fillYesNo(Request $request, YesNoGroup $group): RedirectResponse
    {
        abort_unless($group->user_id === $request->user()->id, 403);

        return $this->fill($request, AiGameGenerator::YES_NO, function (array $items) use ($group, $request) {
            $group->questions()->createMany(array_map(fn (array $data) => $data + ['user_id' => $request->user()->id], $items));
        }, 'Tasdiq');
    }

    /**
     * @param  callable(list<array<string, mixed>>): void  $store
     * @param  list<string>  $existingCategories
     */
    protected function fill(Request $request, string $kind, callable $store, string $itemLabel, array $existingCategories = []): RedirectResponse
    {
        $validated = $request->validateWithBag('ai', [
            'ai_topic' => ['required', 'string', 'min:3', 'max:2000'],
            'ai_count' => ['required', 'integer', 'between:3,20'],
        ], [
            'ai_topic.required' => 'Mavzuni yozing.',
            'ai_topic.min' => 'Mavzuni kengroq yozing.',
            'ai_count.between' => "Soni 3 dan 20 gacha bo'lishi kerak.",
        ]);

        try {
            $this->limiter->hit('games', $request->user()->id, self::HOURLY_LIMIT);
            $items = $this->generator->generate($kind, $validated['ai_topic'], (int) $validated['ai_count'], $existingCategories);
        } catch (AiException $e) {
            return back()->withInput()->with('ai_error', $e->getMessage());
        }

        $store($items);

        return back()->with('ai_success', count($items)." ta {$itemLabel} SI tomonidan qo'shildi. Tekshirib chiqing — kerak bo'lsa tahrirlang yoki o'chiring.");
    }
}
