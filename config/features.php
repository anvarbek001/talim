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
    | Obunasiz o'qituvchiga guruh soni va oylik jonli dars daqiqalari cheklovi.
    | Foydalanuvchilar kam bo'lgani uchun hozircha o'chiq: hammaga cheklovsiz,
    | guruh tariflari sotuvda ko'rinmaydi. true qilinsa avvalgi tartib qaytadi.
    | Bu faqat boshlang'ich qiymat: admin panelda tanlangani ustun turadi.
    */
    'group_limits_enabled' => env('FEATURE_GROUP_LIMITS_ENABLED', false),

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

    /*
    | Mehmonlar uchun SI sinovi (bosh sahifa): ro'yxatdan o'tmagan foydalanuvchi
    | bir IP'dan kuniga guest_ai_trial_per_ip marta mavzu bo'yicha 3 ta test
    | savoli oladi. guest_ai_trial_daily_cap — butun sayt bo'yicha kunlik
    | chegara (Gemini limitini mehmonlar tugatib qo'ymasligi uchun).
    | Admin SI'ni o'chirsa (Setting::aiEnabled) sinov ham yopiladi.
    */
    'guest_ai_trial_enabled' => env('FEATURE_GUEST_AI_TRIAL_ENABLED', true),
    'guest_ai_trial_per_ip' => (int) env('GUEST_AI_TRIAL_PER_IP', 2),
    'guest_ai_trial_daily_cap' => (int) env('GUEST_AI_TRIAL_DAILY_CAP', 100),

];
