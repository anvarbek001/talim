<?php

namespace App\Http\Controllers;

use App\Exceptions\AiException;
use App\Models\Setting;
use App\Services\Ai\AiTestGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Bosh sahifadagi "SI'ni sinab ko'ring": ro'yxatdan o'tmagan mehmon mavzu
 * yozadi va SI 3 ta test savolini tuzib beradi. Bir IP'dan kuniga
 * features.guest_ai_trial_per_ip marta, butun sayt bo'yicha kuniga
 * features.guest_ai_trial_daily_cap marta.
 */
class GuestAiTrialController extends Controller
{
    public const QUESTION_COUNT = 3;

    public function __invoke(Request $request, AiTestGenerator $generator): JsonResponse
    {
        abort_unless(config('features.guest_ai_trial_enabled') && Setting::aiEnabled(), 404);

        $validated = $request->validate([
            'topic' => ['required', 'string', 'min:3', 'max:200'],
        ], [
            'topic.required' => __('Mavzuni yozing.'),
            'topic.min' => __('Mavzuni kengroq yozing.'),
            'topic.max' => __('Mavzu 200 belgidan oshmasin.'),
        ]);

        $ipKey = 'guest-ai-trial:'.sha1((string) $request->ip());
        $globalKey = 'guest-ai-trial:total:'.now()->toDateString();

        if (RateLimiter::tooManyAttempts($ipKey, (int) config('features.guest_ai_trial_per_ip'))) {
            return response()->json([
                'message' => __("Bugungi bepul sinovlar tugadi. Ro'yxatdan o'ting — Premium obuna bilan SI har kuni ishlaydi."),
                'register' => route('register'),
            ], 429);
        }

        if ((int) Cache::get($globalKey, 0) >= (int) config('features.guest_ai_trial_daily_cap')) {
            return response()->json([
                'message' => __("Bugun mehmonlar uchun SI chegarasi tugadi. Ertaga qayta urinib ko'ring yoki ro'yxatdan o'ting."),
                'register' => route('register'),
            ], 429);
        }

        RateLimiter::hit($ipKey, 86400);
        Cache::add($globalKey, 0, now()->endOfDay());
        Cache::increment($globalKey);

        try {
            $questions = $generator->generate($validated['topic'], self::QUESTION_COUNT, 'medium');
        } catch (AiException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'questions' => array_slice($questions, 0, self::QUESTION_COUNT),
            'remaining' => RateLimiter::remaining($ipKey, (int) config('features.guest_ai_trial_per_ip')),
        ]);
    }
}
