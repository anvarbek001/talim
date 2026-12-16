@extends('legal.layout')

@section('title', 'Ommaviy oferta')
@section('description', "DarsQil ta'lim platformasi xizmatlaridan pullik foydalanish bo'yicha ommaviy oferta shartnomasi.")

@section('content')
    @php($company = filled(config('legal.company_name')) ? e(config('legal.company_name')) : "DarsQil platformasi egasi")

    <p>
        Ushbu hujjat {!! $company !!} (keyingi o'rinlarda — «Ijrochi») tomonidan darsqil.uz veb-sayti
        (keyingi o'rinlarda — «Platforma») orqali ko'rsatiladigan pullik xizmatlarni har qanday shaxsga
        (keyingi o'rinlarda — «Foydalanuvchi») taklif qiluvchi ommaviy oferta hisoblanadi. Oferta
        O'zbekiston Respublikasi Fuqarolik kodeksining ommaviy oferta to'g'risidagi qoidalariga muvofiq tuzilgan.
    </p>

    <h2>1. Ofertani qabul qilish (aksept)</h2>
    <p>
        Foydalanuvchi Platformada ro'yxatdan o'tib, balansni to'ldirgan yoki biror pullik xizmatni
        sotib olgan paytdan boshlab ushbu oferta shartlarini to'liq va so'zsiz qabul qilgan hisoblanadi.
        Aksept qog'oz shaklidagi shartnoma imzolashga tenglashtiriladi.
    </p>

    <h2>2. Shartnoma predmeti</h2>
    <p>Ijrochi Foydalanuvchiga Platforma orqali quyidagi raqamli xizmatlardan foydalanish huquqini beradi:</p>
    <ul>
        <li>o'qituvchilar joylagan bo'limlar, video darslar, kitoblar va testlarga kirish;</li>
        <li>o'qituvchi obunasi — shu o'qituvchining yopiq materiallariga 1 (bir) oy davomida kirish;</li>
        <li>o'qituvchilar uchun Premium paket, guruh va o'yin tariflari — 1 (bir) oy muddatga;</li>
        <li>sun'iy intellekt (SI) yordamchisi — amaldagi obuna yoki Premium paketga bonus sifatida, sinov rejimida.</li>
    </ul>

    <h2>3. Narxlar va to'lov tartibi</h2>
    <ul>
        <li>Xizmatlar narxi Platformada so'mda ko'rsatiladi va sotib olish paytida amalda bo'lgan narx qo'llaniladi.</li>
        <li>To'lov Foydalanuvchi balansini to'lov tizimlari (Click va boshqalar) orqali to'ldirish va balansdan xizmat uchun yechib olish yo'li bilan amalga oshiriladi.</li>
        <li>Bank kartasi ma'lumotlari Platformada saqlanmaydi — ularni faqat to'lov tizimi qayta ishlaydi.</li>
        <li>Obunalar avtomatik uzaytirilmaydi: muddat tugagach, xizmat Foydalanuvchining roziligisiz qayta yechilmaydi.</li>
        <li>Bir martalik xaridlar (bo'lim, kitob, test) muddatsiz amal qiladi, Platforma faoliyat yuritayotgan davr mobaynida.</li>
    </ul>

    <h2>4. Xizmat ko'rsatilgan hisoblanishi</h2>
    <p>
        Xizmat Foydalanuvchiga tegishli materiallar yoki funksiyalarga kirish ochilgan paytdan boshlab
        to'liq ko'rsatilgan hisoblanadi.
    </p>

    <h2>5. Pulni qaytarish</h2>
    <ul>
        <li>Balansga to'langan mablag', shu jumladan ishlatilmagan qoldiq, naqd pulga yoki kartaga qaytarilmaydi. U faqat Platformadagi xizmatlar uchun ishlatiladi. Balansni to'ldirishdan oldin summani diqqat bilan tanlang.</li>
        <li>Kirish ochilgan raqamli xizmatlar uchun to'langan summa qaytarilmaydi.</li>
        <li>Texnik nosozlik tufayli to'langan xizmat ko'rsatilmagan hollarda summa Foydalanuvchi balansiga qaytariladi.</li>
        <li>Texnik nosozlik bo'yicha murojaatlar quyidagi rekvizitlardagi email yoki telefon orqali qabul qilinadi.</li>
    </ul>

    <h2>6. Tomonlarning huquq va majburiyatlari</h2>
    <p><b>Ijrochi:</b></p>
    <ul>
        <li>Platformaning ishlashini ta'minlaydi va texnik ishlar haqida imkon qadar oldindan xabar beradi;</li>
        <li>Foydalanuvchining shaxsiy ma'lumotlarini <a href="{{ route('legal.privacy') }}">Maxfiylik siyosati</a>ga muvofiq himoya qiladi;</li>
        <li>qoidabuzarlik aniqlangan hisobni bloklash huquqiga ega.</li>
    </ul>
    <p><b>Foydalanuvchi:</b></p>
    <ul>
        <li>ro'yxatdan o'tishda to'g'ri ma'lumot beradi va hisobi xavfsizligi uchun javob beradi;</li>
        <li>sotib olingan materiallarni uchinchi shaxslarga tarqatmaydi, nusxa ko'chirmaydi va sotmaydi;</li>
        <li><a href="{{ route('legal.terms') }}">Foydalanish shartlari</a>ga rioya qiladi.</li>
    </ul>

    <h2>7. O'qituvchilar bilan hisob-kitob</h2>
    <p>
        O'quvchilar o'qituvchi materiallari va obunasi uchun to'lagan summaning belgilangan ulushi
        o'qituvchi hisobiga o'tkaziladi. Ulush miqdori va to'lab berish tartibi o'qituvchi kabinetida
        ko'rsatiladi. O'qituvchi o'zi joylagan materiallarning mazmuni va mualliflik huquqi uchun javobgardir.
    </p>

    <h2>8. Javobgarlik</h2>
    <ul>
        <li>Ijrochi Foydalanuvchining internet aloqasi, qurilmasi yoki uchinchi tomon xizmatlari (to'lov tizimlari, YouTube, Google) nosozliklari uchun javob bermaydi.</li>
        <li>SI yordamchisi javoblari ma'lumot uchun beriladi va xato bo'lishi mumkin — ularni tekshirib ishlatish Foydalanuvchi zimmasida.</li>
        <li>Nizolar muzokara yo'li bilan, kelishilmasa — O'zbekiston Respublikasi qonunchiligiga muvofiq sudda hal qilinadi.</li>
    </ul>

    <h2>9. Ofertaning amal qilishi va o'zgartirilishi</h2>
    <p>
        Oferta Platformada e'lon qilingan paytdan boshlab amal qiladi. Ijrochi oferta shartlarini
        o'zgartirishi mumkin; yangi tahrir Platformada e'lon qilingan kundan kuchga kiradi va
        undan keyingi xaridlarga qo'llaniladi.
    </p>
@endsection
