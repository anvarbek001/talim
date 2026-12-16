<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Video darslar (lessons)
    |--------------------------------------------------------------------------
    |
    | To'liq ishga tushirilgan. Kerak bo'lsa .env'da
    | FEATURE_LESSONS_ENABLED=false qilib vaqtincha yopib qo'yish ham mumkin —
    | kodning o'zi shu bayroq orqali butunlay saqlanib qoladi.
    |
    */
    'lessons_enabled' => env('FEATURE_LESSONS_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Guruhlar va jonli darslar (live lessons)
    |--------------------------------------------------------------------------
    |
    | LiveKit orqali ishlaydigan jonli video-dars bo'limi. LIVEKIT_API_KEY /
    | LIVEKIT_API_SECRET / LIVEKIT_URL to'ldirilmagan bo'lsa ham bo'lim
    | ko'rinadi, lekin xonaga kirishda tushunarli xatolik ko'rsatiladi —
    | shuning uchun standart holatda yoqilgan.
    |
    */
    'live_lessons_enabled' => env('FEATURE_LIVE_LESSONS_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Sun'iy intellekt (SI) — sinov rejimi
    |--------------------------------------------------------------------------
    |
    | Hozircha faqat lokal sinov uchun: yoqilganda o'qituvchi panelida
    | "SI bilan test tuzish" sinov sahifasi ochiladi. Kalit va model
    | config/services.php → gemini bo'limida. Standart holatda o'chiq.
    |
    */
    'ai_enabled' => env('FEATURE_AI_ENABLED', false),

    /*
    | Sinov rejimi: pullik o'yinlar (GameType) obunasiz hammaga ochiq bo'ladi.
    | Faqat lokal sinov uchun — productionda false bo'lishi shart.
    */
    'games_free_for_testing' => env('FEATURE_GAMES_FREE_FOR_TESTING', false),

    /*
    | "Claude ulash": foydalanuvchi o'z Claude API kalitini ulab, SI'dan o'z
    | hisobidan foydalanadi. O'chiq bo'lsa sahifa havola orqali ham ochilmaydi
    | (404) va saqlangan kalitlar ishlatilmaydi.
    */
    'claude_connect_enabled' => env('FEATURE_CLAUDE_CONNECT_ENABLED', false),

    /*
    | "Parolni unutdingizmi?": kirish sahifasidagi havola va parolni tiklash
    | xati. Ishlashi uchun serverda pochta (MAIL_*) to'g'ri sozlangan bo'lishi kerak.
    */
    'password_reset_enabled' => env('FEATURE_PASSWORD_RESET_ENABLED', true),

];
