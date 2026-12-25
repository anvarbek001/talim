<?php

return [

    // Tashrif statistikasi: Google Analytics 4 (G-XXXXXXX) va Yandex Metrika
    // (hisoblagich raqami). Bo'sh bo'lsa skriptlar umuman yuklanmaydi.
    'analytics' => [
        'google_id' => env('GOOGLE_ANALYTICS_ID'),
        'yandex_id' => env('YANDEX_METRIKA_ID'),
    ],
    /*
     * |--------------------------------------------------------------------------
     * | Third Party Services
     * |--------------------------------------------------------------------------
     * |
     * | This file is for storing the credentials for third party services such
     * | as Mailgun, Postmark, AWS and more. This file provides the de facto
     * | location for this type of information, allowing packages to have
     * | a conventional file to locate the various service credentials.
     * |
     */
    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],
    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],
    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    'youtube' => [
        'client_id' => env('YOUTUBE_CLIENT_ID'),
        'client_secret' => env('YOUTUBE_CLIENT_SECRET'),
        'redirect_uri' => env('YOUTUBE_REDIRECT_URI'),
        'refresh_token' => env('YOUTUBE_REFRESH_TOKEN'),
    ],

    // "Google orqali kirish" (Socialite) — youtube kalitidan butunlay
    // mustaqil, foydalanuvchi login/ro'yxatdan o'tishi uchun. Google Cloud
    // Console'da OAuth 2.0 Client ID yaratib olinadi (bir xil loyihada
    // YouTube kaliti bilan bir qatorda bo'lishi ham mumkin, faqat
    // "Authorized redirect URIs"ga GOOGLE_REDIRECT_URI qo'shilishi kerak).
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],

    // Click.uz Merchant Shop-API — https://docs.click.uz/en/click-request/
    // Merchant kabinetdan (https://merchant.click.uz) olinadi.
    'click' => [
        'merchant_id' => env('CLICK_MERCHANT_ID'),
        'service_id' => env('CLICK_SERVICE_ID'),
        'merchant_user_id' => env('CLICK_MERCHANT_USER_ID'),
        'secret_key' => env('CLICK_SECRET_KEY'),
        'checkout_url' => env('CLICK_CHECKOUT_URL', 'https://my.click.uz/services/pay'),
        'return_url' => env('CLICK_RETURN_URL'),
    ],

    // Admin Telegram bot — statistika va yangi ro'yxatdan o'tish/to'lov
    // xabarlari. Token @BotFather'dan olinadi; webhook_secret ixtiyoriy
    // (Telegram uni X-Telegram-Bot-Api-Secret-Token sarlavhasida qaytaradi).
    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'webhook_secret' => env('TELEGRAM_WEBHOOK_SECRET'),
        // Bot @username'i (masalan darsqil_bot) — o'quvchilar hisobini botga
        // ulash havolasi (t.me/<bot>?start=...) uchun. Bo'sh bo'lsa ulash yashiriladi.
        'bot_username' => env('TELEGRAM_BOT_USERNAME'),
    ],

    // Google Gemini (Interactions API). Kalit: https://aistudio.google.com
    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
        // Qo'shimcha kalitlar (vergul bilan): biri limitga yetsa navbatdagisi ishlatiladi.
        'extra_api_keys' => array_filter(array_map('trim', explode(',', (string) env('GEMINI_EXTRA_API_KEYS', '')))),
        'key_cooldown_minutes' => (int) env('GEMINI_KEY_COOLDOWN_MINUTES', 10),
        'model' => env('GEMINI_MODEL', 'gemini-4-hydrogen'),
        'fallback_models' => array_filter(explode(',', (string) env('GEMINI_FALLBACK_MODELS', 'gemini-3.5-flash-lite,gemini-3.8-flash'))),
        'base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),
        'api_revision' => env('GEMINI_API_REVISION', '2026-05-20'),
        // Bitta urinish va barcha urinishlar uchun jami vaqt (soniya). Jami vaqt PHP'ning
        // max_execution_time (120) qiymatidan kichik bo'lishi kerak.
        'timeout' => (int) env('GEMINI_TIMEOUT', 50),
        'total_timeout' => (int) env('GEMINI_TOTAL_TIMEOUT', 100),
    ],

    // Anthropic Claude — foydalanuvchilar o'z API kalitini profilida ulaydi (platform.claude.com).
    'anthropic' => [
        'model' => env('ANTHROPIC_MODEL', 'claude-opus-5-5'),
        'timeout' => (int) env('ANTHROPIC_TIMEOUT', 120),
    ],
];
