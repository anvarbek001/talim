<?php

namespace App\Http\Controllers;

use App\Enums\FeedbackStatus;
use App\Http\Requests\StoreFeedbackRequest;
use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;

/**
 * Bosh sahifadan fikr-mulohaza qabul qilish. Yozuv admin tekshiruviga tushadi.
 */
class FeedbackController extends Controller
{
    public function store(StoreFeedbackRequest $request): RedirectResponse
    {
        Feedback::create([
            ...$request->safe()->only(['name', 'role', 'rating', 'message']),
            'user_id' => $request->user()?->id,
            'status' => FeedbackStatus::Pending,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->to(route('welcome').'#fikr-qoldirish')
            ->with('feedback_success', "Rahmat! Fikringiz qabul qilindi va admin tekshiruvidan so'ng saytda ko'rinadi.");
    }
}
