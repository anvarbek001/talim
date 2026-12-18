@extends('legal.layout')

@section('title', 'Maxfiylik siyosati')
@section('description', "DarsQil platformasida shaxsga doir ma'lumotlar qanday to'planishi, ishlatilishi va himoya qilinishi.")

@section('content')
    <p>
        Ushbu siyosat darsqil.uz platformasi (keyingi o'rinlarda — «Platforma») foydalanuvchilarining
        shaxsga doir ma'lumotlari qanday to'planishi, ishlatilishi, saqlanishi va himoya qilinishini
        belgilaydi. Siyosat O'zbekiston Respublikasining «Shaxsga doir ma'lumotlar to'g'risida»gi
        Qonuniga muvofiq tuzilgan. Platformada ro'yxatdan o'tish orqali siz ushbu siyosatga rozilik bildirasiz.
    </p>

    <h2>1. Qanday ma'lumotlar to'planadi</h2>
    <ul>
        <li><b>Hisob ma'lumotlari:</b> ism-familiya, email, parol (shifrlangan holda), rol (o'quvchi yoki o'qituvchi), profil rasmi.</li>
        <li><b>Google orqali kirishda:</b> Google hisobingizdagi ism, email va profil rasmi. Google parolingiz bizga berilmaydi.</li>
        <li><b>O'quv faoliyati:</b> test natijalari, javoblar, o'yin natijalari, guruh a'zoligi, xaridlar va obunalar tarixi.</li>
        <li><b>To'lov ma'lumotlari:</b> to'lov summasi, sanasi va tranzaksiya raqami. Bank kartasi ma'lumotlari Platformada saqlanmaydi — ularni faqat to'lov tizimi (Click va boshqalar) qayta ishlaydi.</li>
        <li><b>O'qituvchi joylagan materiallar:</b> darslar, kitoblar, testlar va boshqa fayllar.</li>
        <li><b>Texnik ma'lumotlar:</b> IP manzil, brauzer turi, sessiya cookie fayllari — tizimga kirgan holatni saqlash va xavfsizlik uchun.</li>
    </ul>

    <h2>2. Ma'lumotlar nima uchun ishlatiladi</h2>
    <ul>
        <li>hisobingizni yaratish va tizimga kirishni ta'minlash;</li>
        <li>sotib olingan materiallar va obunalarga kirish berish;</li>
        <li>o'qituvchiga o'z testlarini ishlagan o'quvchilar natijalarini ko'rsatish;</li>
        <li>reyting, statistika va tavsiyalarni shakllantirish;</li>
        <li>to'lovlarni hisobga olish va o'qituvchilar bilan hisob-kitob qilish;</li>
        <li>parolni tiklash va muhim xabarlarni yuborish;</li>
        <li>firibgarlik va qoidabuzarliklarning oldini olish.</li>
    </ul>

    <h2>3. Ma'lumotlar kimga beriladi</h2>
    <p>Shaxsiy ma'lumotlaringiz sotilmaydi. Ular faqat xizmat ko'rsatish uchun zarur hollarda quyidagilarga beriladi:</p>
    <ul>
        <li><b>O'qituvchilar:</b> siz ishlagan testlarning muallifi bo'lgan o'qituvchi ismingiz va natijangizni ko'radi; reytingda ismingiz ko'rinadi.</li>
        <li><b>To'lov tizimlari:</b> to'lovni amalga oshirish uchun zarur ma'lumotlar.</li>
        <li><b>Google (Gemini):</b> SI yordamchisidan foydalanganingizda yuborilgan matn (mavzu, savol, test natijalari) javob tayyorlash uchun Google'ning SI xizmatiga uzatiladi. SI'ga ism-familiya va boshqa shaxsiy ma'lumotlarni yozmang.</li>
        <li><b>YouTube:</b> video darslar YouTube orqali ko'rsatiladi va YouTube o'z qoidalari asosida texnik ma'lumotlarni olishi mumkin.</li>
        <li><b>Davlat organlari:</b> faqat O'zbekiston Respublikasi qonunchiligida nazarda tutilgan hollarda.</li>
    </ul>

    <h2>4. Saqlash muddati va himoya</h2>
    <ul>
        <li>Ma'lumotlar hisobingiz faol bo'lgan davr mobaynida saqlanadi. Hisob o'chirilganda shaxsiy ma'lumotlar o'chiriladi, qonun bo'yicha saqlanishi shart bo'lgan to'lov yozuvlari bundan mustasno.</li>
        <li>Parollar qayta tiklab bo'lmaydigan shifrlangan ko'rinishda saqlanadi; sayt HTTPS orqali ishlaydi; ma'lumotlarga kirish faqat vakolatli xodimlar bilan cheklangan.</li>
    </ul>

    <h2>5. Voyaga yetmaganlar</h2>
    <p>
        Platformadan maktab o'quvchilari ham foydalanadi. 16 yoshga to'lmagan foydalanuvchi ro'yxatdan
        o'tishi va to'lov qilishi ota-onasi yoki qonuniy vakilining roziligi bilan amalga oshirilishi kerak.
    </p>

    <h2>6. Sizning huquqlaringiz</h2>
    <ul>
        <li>o'zingiz haqingizdagi ma'lumotlarni ko'rish va profil sozlamalarida o'zgartirish;</li>
        <li>hisobingizni profil sozlamalaridagi «Hisobni o'chirish» orqali o'chirish;</li>
        <li>ma'lumotlarni qayta ishlashga rozilikni qaytarib olish (bu holda xizmatlardan foydalanish to'xtatiladi);</li>
        <li>savol va shikoyatlar bilan quyidagi rekvizitlar orqali murojaat qilish.</li>
    </ul>

    <h2>7. Cookie fayllar</h2>
    @php
        $analyticsServices = collect([
            'Google Analytics' => config('services.analytics.google_id'),
            'Yandex Metrika' => config('services.analytics.yandex_id'),
        ])->filter()->keys()->join(' va ');
    @endphp
    <p>
        Platforma ishlashi uchun zarur cookie fayllardan (sessiya, xavfsizlik tokeni, tanlangan
        ko'rinish rejimi) foydalanadi. Reklama kuzatuvi uchun cookie ishlatilmaydi.
        @if ($analyticsServices)
            Tashriflar statistikasi uchun {{ $analyticsServices }} xizmati ishlatiladi va u o'z cookie fayllarini o'rnatadi.
        @endif
    </p>
    <p>
        Saytni yaxshilash uchun mehmonlar tashrifining umumiy statistikasi yuritiladi: qaysi saytdan kelingani,
        birinchi va oxirgi ochilgan sahifa, qurilma turi. Ijtimoiy tarmoqdagi havolamiz orqali kirganda brauzerga
        bir yillik tasodifiy raqam (cookie) yoziladi, u bir odamni ikki marta sanamaslik uchun kerak. Bu statistikada IP manzil saqlanmaydi.
    </p>

    <h2>8. Siyosatning o'zgarishi</h2>
    <p>
        Siyosat yangilanganda yangi tahrir shu sahifada e'lon qilinadi va amalga kirgan sana
        yangilanadi. Muhim o'zgarishlar haqida Platforma orqali xabar beriladi.
    </p>
@endsection
