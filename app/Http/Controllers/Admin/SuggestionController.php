<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SuggestionStatus;
use App\Enums\SuggestionType;
use App\Http\Controllers\Controller;
use App\Models\Suggestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Admin → "Taklif va kamchiliklar": foydalanuvchilar panelidan kelgan
 * xabarlarni ko'rish, holatini o'zgartirish va o'chirish.
 */
class SuggestionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['auth', 'admin'];
    }

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = SuggestionStatus::tryFrom((string) $request->query('status'));
        $type = SuggestionType::tryFrom((string) $request->query('type'));

        $suggestions = Suggestion::query()
            ->with('user.roles')
            ->when($q !== '', fn ($query) => $query->where(fn ($inner) => $inner
                ->where('message', 'like', "%{$q}%")
                ->orWhereHas('user', fn ($user) => $user
                    ->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%"))))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($type, fn ($query) => $query->where('type', $type))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $counts = Suggestion::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.suggestions.index', [
            'suggestions' => $suggestions,
            'statuses' => SuggestionStatus::cases(),
            'types' => SuggestionType::cases(),
            'counts' => $counts,
        ]);
    }

    public function updateStatus(Request $request, Suggestion $suggestion): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(SuggestionStatus::class)],
        ]);

        $suggestion->update($validated);

        return back()->with('success', "Holat o'zgartirildi: ".$suggestion->status->label());
    }

    public function destroy(Suggestion $suggestion): RedirectResponse
    {
        $suggestion->delete();

        return back()->with('success', __("Xabar o'chirildi"));
    }
}
