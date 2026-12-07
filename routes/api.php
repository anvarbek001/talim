<?php

use App\Http\Controllers\Api\V1\MerchantPaymentController;
use App\Http\Controllers\TelegramWebhookController;
use App\Http\Middleware\AuthenticateMerchant;
use Illuminate\Support\Facades\Route;

/*
| Tashqi loyihalar (merchant) uchun to'lov API'si — /api/v1/...
*/
Route::prefix('v1')
    ->name('api.v1.')
    ->middleware([AuthenticateMerchant::class, 'throttle:60,1'])
    ->group(function () {
        Route::post('/payments', [MerchantPaymentController::class, 'store'])->name('payments.store');
        Route::get('/payments/{payment}', [MerchantPaymentController::class, 'show'])->name('payments.show');
    });

// Admin Telegram boti webhook'i — /api/telegram/webhook (qarang: telegram:set-webhook).
Route::post('/telegram/webhook', TelegramWebhookController::class)
    ->middleware('throttle:120,1')
    ->name('telegram.webhook');
