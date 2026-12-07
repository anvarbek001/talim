<?php

namespace App\Http\Controllers;

use App\Services\TelegramUpdateHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class TelegramWebhookController extends Controller
{
    /**
     * Telegram update'larini qabul qiladi. TELEGRAM_WEBHOOK_SECRET sozlangan
     * bo'lsa, faqat to'g'ri X-Telegram-Bot-Api-Secret-Token bilan kelgan
     * so'rovlar qabul qilinadi.
     */
    public function __invoke(Request $request, TelegramUpdateHandler $handler): JsonResponse
    {
        $secret = config('services.telegram.webhook_secret');

        abort_if(
            filled($secret) && ! hash_equals((string) $secret, (string) $request->header('X-Telegram-Bot-Api-Secret-Token')),
            403
        );

        try {
            $handler->handle($request->all());
        } catch (Throwable $e) {
            // Telegram 200 olmasa update'ni qayta-qayta yuboradi — xatoni
            // logga yozib, baribir 200 qaytaramiz.
            report($e);
        }

        return response()->json(['ok' => true]);
    }
}
