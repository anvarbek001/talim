<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Har bir sotuvdan ushlab qolinadigan foizlar
    |--------------------------------------------------------------------------
    |
    | Click to'lov tizimi o'zi uchun 2%, soliqqa 1% ushlanadi. O'qituvchi
    | materiali yoki obunasi sotilganda qolgan qismi (97%) o'qituvchi hisobiga
    | tushadi; platforma tariflarida (Premium, guruhlar, o'yinlar) esa qolgan
    | qismi platforma foydasi bo'ladi.
    |
    */

    'click_fee_percent' => (float) env('CLICK_FEE_PERCENT', 2),

    'tax_percent' => (float) env('TAX_PERCENT', 1),

    /*
    | O'qituvchi sotuvlaridan platforma o'ziga oladigan qo'shimcha ulush.
    */

    'platform_commission_percent' => (float) env('PLATFORM_COMMISSION_PERCENT', 0),

];
