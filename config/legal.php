<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Huquqiy hujjatlar (oferta, maxfiylik siyosati, foydalanish shartlari)
    |--------------------------------------------------------------------------
    |
    | Platforma egasining rekvizitlari. To'ldirilmagan maydonlar hujjatlarda
    | "[to'ldirilmagan]" bo'lib ko'rinadi — Payme/Click ulashdan oldin
    | serverdagi .env faylida to'ldiring.
    |
    */

    'company_name' => env('LEGAL_COMPANY_NAME'),
    'tin' => env('LEGAL_TIN'),
    'address' => env('LEGAL_ADDRESS'),
    'bank_details' => env('LEGAL_BANK_DETAILS'),
    'email' => env('LEGAL_EMAIL', 'support@darsqil.uz'),
    'phone' => env('LEGAL_PHONE', '+998 93 873 18 09'),
    'telegram' => env('LEGAL_TELEGRAM', 'https://t.me/Anvarbek_Ergashev'),

    /** Hujjatlarning amalga kirgan sanasi (o'zgartirilganda yangilang). */
    'effective_date' => env('LEGAL_EFFECTIVE_DATE', '2026-12-16'),

];
