<?php

namespace App\Http\Controllers\Admin;

use App\Enums\FeedbackStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FeedbackRequest;
use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Admin → "Fikr-mulohazalar": bosh sahifadan kelgan fikrlarni tekshirish,
 * ko'rsatish/yashirish (status), tahrirlash, qo'shish va o'chirish.
 */
class FeedbackController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['auth', 'admin'];
    }

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = FeedbackStatus::tryFrom((string) $request->query('status'));

        $feedbacks = Feedback::query()
            ->when($q !== '', fn ($query) => $query->where(fn ($inner) => $inner
                ->where('name', 'like', "%{$q}%")
                ->orWhere('message', 'like', "%{$q}%")))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $counts = Feedback::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.feedback.index', [
            'feedbacks' => $feedbacks,
            'statuses' => FeedbackStatus::cases(),
            'counts' => $counts,
        ]);
    }

    public function store(FeedbackRequest $request): RedirectResponse
    {
        Feedback::create($request->validated());

        return redirect()->route('admin.feedback.index')->with('success', __("Fikr qo'shildi"));
    }

    public function update(FeedbackRequest $request, Feedback $feedback): RedirectResponse
    {
        $feedback->update($request->validated());

        return back()->with('success', __('Fikr yangilandi'));
    }

    public function updateStatus(Request $request, Feedback $feedback): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(FeedbackStatus::class)],
        ]);

        $feedback->update($validated);

        return back()->with('success', 'Holat o\'zgartirildi: '.$feedback->status->label());
    }

    public function destroy(Feedback $feedback): RedirectResponse
    {
        $feedback->delete();

        return back()->with('success', __("Fikr o'chirildi"));
    }
}
